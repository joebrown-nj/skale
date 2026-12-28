#!/usr/bin/env python3
import argparse
import csv
import json
import threading
import time
from collections import deque
from concurrent.futures import ThreadPoolExecutor, as_completed
from pathlib import Path
from urllib.parse import urljoin, urlparse

import requests
from bs4 import BeautifulSoup

from crawler_common import normalize_url, safe_get_with_details, same_site

thread_state = threading.local()
REPORT_FIELDS = (
    "url", "status", "status_text", "type", "issue_category", "severity",
    "confidence", "explanation", "recommended_action", "found_on",
    "occurrences", "final_url", "redirect_count", "response_time_ms",
    "content_type", "error",
)


def issue_guidance(resource_type, status, error):
    error_lower = error.lower()
    if status == 0:
        if "redirected too many times" in error_lower and resource_type in ("PAGE", "HREF"):
            return ("Broken page link", "high", "Confirmed",
                    "This page is trapped in a redirect loop and visitors may be unable to reach it.",
                    "Correct the redirect rules so the URL leads to one working destination.")
        if "timeout" in error_lower or "timed out" in error_lower:
            return ("Request timed out", "review", "Unconfirmed",
                    "The resource did not respond in time; it may be slow or temporarily unavailable.",
                    "Retry the request, then review hosting performance if the timeout continues.")
        return ("Other failed request", "review", "Unconfirmed",
                "The resource could not be checked successfully.",
                "Retry the request and investigate the technical detail if it continues.")
    if status in (401, 403):
        return ("Access restricted", "review", "Needs review",
                "Access was denied. This may be intentional or caused by bot protection.",
                "Review permissions, crawler restrictions, and security rules before changing anything.")
    if status == 429:
        return ("Crawler rate limited", "review", "Needs review",
                "The website limited automated requests, so this may not be a broken resource.",
                "Retry later or allow the crawler through the website's security controls.")
    if status >= 500:
        return ("Server error", "high", "Confirmed",
                "The website server could not serve this resource successfully.",
                "Investigate application errors, server logs, hosting capacity, and maintenance status.")
    if resource_type in ("PAGE", "HREF"):
        return ("Broken page link", "high", "Confirmed",
                "Visitors may be unable to reach this page.",
                "Update the link, restore the page, or redirect it to the most relevant working page.")
    if resource_type == "IMG":
        return ("Missing image", "medium", "Confirmed",
                "Part of the website's visual content may not display correctly.",
                "Restore or replace the image and update its reference if the filename changed.")
    if resource_type == "CSS":
        return ("Missing CSS", "medium", "Confirmed",
                "Website styling may be affected.",
                "Restore the stylesheet or update the page to use the correct stylesheet URL.")
    if resource_type == "JS":
        return ("Missing JavaScript", "medium", "Confirmed",
                "Website functionality may be affected.",
                "Restore the script or update the page to use the correct script URL.")
    return ("Other failed request", "review", "Confirmed",
            "A website resource returned an unsuccessful response.",
            "Review the resource and either restore it, replace it, or remove its reference.")


def publish_progress(path, event):
    print(json.dumps(event), flush=True)
    if path is None:
        return
    temporary = path.with_suffix(path.suffix + ".tmp")
    temporary.write_text(json.dumps(event), encoding="utf-8")
    temporary.replace(path)


def resource_session():
    if not hasattr(thread_state, "session"):
        thread_state.session = requests.Session()
    return thread_state.session


def finding(resource_type, target, page_url, response=None, final_url="", redirects=None,
            elapsed_ms=0, error=""):
    status = response.status_code if response is not None else 0
    category, severity, confidence, explanation, action = issue_guidance(resource_type, status, error)
    return {
        "url": target,
        "status": status,
        "status_text": (response.reason or "") if response is not None else "Request failed",
        "type": resource_type,
        "issue_category": category,
        "severity": severity,
        "confidence": confidence,
        "explanation": explanation,
        "recommended_action": action,
        "found_on": page_url,
        "occurrences": 1,
        "final_url": final_url or target,
        "redirect_count": len(redirects or []),
        "response_time_ms": elapsed_ms,
        "content_type": response.headers.get("Content-Type", "") if response is not None else "",
        "error": error,
    }


def check_resource(resource):
    resource_type, target, page_url = resource
    started = time.perf_counter()
    try:
        response, final_url, redirects = safe_get_with_details(resource_session(), target, stream=True)
        elapsed_ms = round((time.perf_counter() - started) * 1000)
        status = response.status_code
        if status >= 300:
            result = finding(resource_type, target, page_url, response, final_url, redirects, elapsed_ms)
            response.close()
            return result
        response.close()
        return successful_result(resource_type, target, page_url, response, final_url, redirects, elapsed_ms)
    except (requests.RequestException, ValueError) as exc:
        return finding(resource_type, target, page_url,
                       elapsed_ms=round((time.perf_counter() - started) * 1000),
                       error=f"{type(exc).__name__}: {exc}")
    return None


def successful_result(resource_type, target, page_url, response, final_url="", redirects=None, elapsed_ms=0):
    status = response.status_code
    severity = "success"
    if 300 <= status < 400:
        severity = "warning"
    return {
        "url": target,
        "status": status,
        "status_text": response.reason or "",
        "type": resource_type,
        "issue_category": "Successfully checked" if severity == "success" else "Redirect / warning",
        "severity": severity,
        "confidence": "Confirmed",
        "explanation": "The resource responded successfully." if severity == "success" else "The resource redirected or returned a warning response.",
        "recommended_action": "No action required." if severity == "success" else "Verify the redirect target or warning response.",
        "found_on": page_url,
        "occurrences": 1,
        "final_url": final_url or target,
        "redirect_count": len(redirects or []),
        "response_time_ms": elapsed_ms,
        "content_type": response.headers.get("Content-Type", "") if response is not None else "",
        "error": "",
    }


def coalesce_findings(rows):
    """Return one report row per target URL while retaining all useful context."""
    severity_rank = {"high": 3, "medium": 2, "review": 1}
    grouped = {}
    for row in rows:
        grouped.setdefault(row["url"], []).append(row)

    results = []
    for url, matches in grouped.items():
        primary = max(matches, key=lambda row: (severity_rank[row["severity"]], row["status"]))
        merged = primary.copy()
        types = {item["type"] for item in matches}
        sources = {
            source
            for item in matches
            for source in item["found_on"].split(" | ")
            if source
        }
        errors = list(dict.fromkeys(item["error"] for item in matches if item["error"]))
        # A failed link is more useful to a customer than a second PAGE row for the same URL.
        preferred_type = "HREF" if "HREF" in types else primary["type"]
        merged["error"] = " | ".join(errors)
        category, severity, confidence, explanation, action = issue_guidance(
            preferred_type, merged["status"], merged["error"]
        )
        merged.update({
            "type": preferred_type, "issue_category": category, "severity": severity,
            "confidence": confidence, "explanation": explanation,
            "recommended_action": action,
        })
        merged["found_on"] = " | ".join(sorted(sources))
        merged["occurrences"] = len(sources)
        merged["response_time_ms"] = max(item["response_time_ms"] for item in matches)
        merged["redirect_count"] = max(item["redirect_count"] for item in matches)
        results.append(merged)
    return results


def crawl(start_url, max_pages, workers, progress_file=None):
    start_url = normalize_url(start_url)
    hostname = urlparse(start_url).hostname
    queue, queued, visited, errors, successes = deque([start_url]), {start_url}, set(), [], []
    session = requests.Session()
    checked_resources = set()
    resource_sources = {}
    finding_by_resource = {}
    failed_resource_checks = 0
    resources_checked = 0
    pages_inspected = 0
    started = time.perf_counter()
    with ThreadPoolExecutor(max_workers=workers) as executor:
        while queue and len(visited) < max_pages:
            page_url = queue.popleft()
            if page_url in visited:
                continue
            visited.add(page_url)
            publish_progress(progress_file, {
                "type": "progress", "phase": "crawling", "pages_crawled": len(visited),
                "max_pages": max_pages, "pages_queued": len(queue), "resources_checked": resources_checked,
                "resources_discovered": len(checked_resources),
                "errors_found": len({row["url"] for row in errors}),
                "current_url": page_url, "elapsed_seconds": round(time.perf_counter() - started, 1),
            })
            try:
                page_started = time.perf_counter()
                response, final_url, redirects = safe_get_with_details(session, page_url)
                status = response.status_code
                if status >= 300:
                    errors.append(finding("PAGE", page_url, page_url, response, final_url, redirects,
                                          round((time.perf_counter() - page_started) * 1000)))
                    response.close()
                    continue
                pages_inspected += 1
                successes.append(successful_result("PAGE", page_url, page_url, response, final_url, redirects,
                                                   round((time.perf_counter() - page_started) * 1000)))
                if "text/html" not in response.headers.get("Content-Type", ""):
                    response.close()
                    continue
                soup = BeautifulSoup(response.text, "html.parser")
                response.close()
                page_links = [tag.get("href") for tag in soup.find_all("a")]
                resources = [("IMG", tag.get("src")) for tag in soup.find_all("img")]
                resources += [("JS", tag.get("src")) for tag in soup.find_all("script")]
                resources += [
                    ("CSS", tag.get("href"))
                    for tag in soup.find_all("link", href=True)
                    if "stylesheet" in {value.lower() for value in tag.get("rel", [])}
                ]
                for raw in page_links:
                    if not raw or raw.startswith(("#", "mailto:", "tel:", "javascript:", "data:")):
                        continue
                    try:
                        target = normalize_url(urljoin(page_url, raw))
                    except ValueError:
                        continue
                    # Internal links are crawled as pages and must not also consume a
                    # resource request or create a duplicate HREF/PAGE finding.
                    if same_site(target, hostname) and target not in queued:
                        queued.add(target)
                        queue.append(target)
                pending = []
                for resource_type, raw in resources:
                    if not raw or raw.startswith(("#", "mailto:", "tel:", "javascript:", "data:")):
                        continue
                    try:
                        target = normalize_url(urljoin(page_url, raw))
                    except ValueError:
                        continue
                    key = target
                    resource_sources.setdefault(key, set()).add(page_url)
                    if key in finding_by_resource:
                        row = finding_by_resource[key]
                        row["occurrences"] = len(resource_sources[key])
                        row["found_on"] = " | ".join(sorted(resource_sources[key]))
                    if key in checked_resources:
                        continue
                    checked_resources.add(key)
                    pending.append((resource_type, target, page_url))
                futures = [executor.submit(check_resource, resource) for resource in pending]
                for future in as_completed(futures):
                    result = future.result()
                    resources_checked += 1
                    if result is not None and result["issue_category"] in (
                        "Successfully checked", "Redirect / warning"
                    ):
                        key = result["url"]
                        result["occurrences"] = len(resource_sources[key])
                        result["found_on"] = " | ".join(sorted(resource_sources[key]))
                        successes.append(result)
                    elif result is not None:
                        key = result["url"]
                        result["occurrences"] = len(resource_sources[key])
                        result["found_on"] = " | ".join(sorted(resource_sources[key]))
                        errors.append(result)
                        failed_resource_checks += 1
                        finding_by_resource[key] = result
            except (requests.RequestException, ValueError) as exc:
                errors.append(finding("PAGE", page_url, page_url,
                                      elapsed_ms=round((time.perf_counter() - page_started) * 1000),
                                      error=f"{type(exc).__name__}: {exc}"))
    errors = coalesce_findings(errors)
    severity_rank = {"high": 3, "medium": 2, "review": 1}
    errors.sort(key=lambda row: (-severity_rank[row["severity"]], -row["status"], row["url"]))
    success_by_url = {}
    for row in successes:
        existing = success_by_url.get(row["url"])
        if existing is None:
            success_by_url[row["url"]] = row
        else:
            existing["occurrences"] += row["occurrences"]
            sources = set(existing["found_on"].split(" | ")) | set(row["found_on"].split(" | "))
            existing["found_on"] = " | ".join(sorted(source for source in sources if source))
    successes = sorted(success_by_url.values(), key=lambda row: (row["status"], row["url"]))
    publish_progress(progress_file, {
        "type": "progress", "phase": "complete", "pages_crawled": len(visited),
        "max_pages": max_pages, "pages_queued": len(queue), "resources_checked": resources_checked,
        "resources_discovered": len(checked_resources), "errors_found": len(errors),
        "current_url": "", "elapsed_seconds": round(time.perf_counter() - started, 1),
    })
    stats = {
        "pages_attempted": len(visited),
        "pages_inspected": pages_inspected,
        "resources_checked": resources_checked,
        "working_resources": max(0, resources_checked - failed_resource_checks),
        "confirmed_issues": sum(row["confidence"] == "Confirmed" for row in errors),
        "unverified_requests": sum(row["confidence"] != "Confirmed" for row in errors),
        "successful_rows": successes,
        "all_rows": errors + successes,
    }
    return visited, errors, len(queue), stats


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("url")
    parser.add_argument("--max-pages", type=int, required=True)
    parser.add_argument("--output", type=Path, required=True)
    parser.add_argument("--workers", type=int, default=8)
    parser.add_argument("--progress-file", type=Path)
    args = parser.parse_args()
    visited, errors, remaining, stats = crawl(args.url, args.max_pages, max(1, min(args.workers, 20)), args.progress_file)
    args.output.parent.mkdir(parents=True, exist_ok=True)
    with args.output.open("w", newline="", encoding="utf-8") as handle:
        writer = csv.DictWriter(handle, fieldnames=REPORT_FIELDS)
        writer.writeheader()
        writer.writerows(errors)
    print(json.dumps({"type": "result", "pages_crawled": len(visited), "errors_found": len(errors),
                      "has_more": remaining > 0, **stats, "rows": stats["all_rows"]}), flush=True)


if __name__ == "__main__":
    main()

