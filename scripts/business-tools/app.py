import csv
import json
import os
import secrets
import threading
import time
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
from xml.etree import ElementTree

from flask import Flask, abort, jsonify, request, send_file

from http_error_crawler import REPORT_FIELDS, crawl as crawl_http_errors
from sitemap_crawler import crawl as crawl_sitemap

app = Flask(__name__)
ROOT = Path(__file__).resolve().parent
DATA = Path(os.environ.get("BUSINESS_TOOLS_DATA_DIR", ROOT / "data"))
JOBS = DATA / "jobs"
REPORTS = DATA / "reports"
API_KEY = os.environ.get("BUSINESS_TOOLS_API_KEY", "")
EXECUTOR = ThreadPoolExecutor(max_workers=max(1, min(int(os.environ.get("BUSINESS_TOOLS_JOB_WORKERS", "2")), 4)))
FUTURES = {}
FUTURES_LOCK = threading.Lock()


def authorize():
    supplied = request.headers.get("Authorization", "")
    if not API_KEY or not secrets.compare_digest(supplied, f"Bearer {API_KEY}"):
        abort(401)


def atomic_json(path, value):
    path.parent.mkdir(parents=True, exist_ok=True)
    temporary = path.with_suffix(path.suffix + ".tmp")
    temporary.write_text(json.dumps(value), encoding="utf-8")
    temporary.replace(path)


def read_job(token):
    path = JOBS / token / "job.json"
    if not path.is_file():
        return None
    return json.loads(path.read_text(encoding="utf-8"))


def run_job(token):
    job_path = JOBS / token / "job.json"
    progress_path = JOBS / token / "progress.json"
    lock_path = JOBS / token / "worker.lock"
    try:
        lock_path.parent.mkdir(parents=True, exist_ok=True)
        lock_path.touch(exist_ok=False)
    except FileExistsError:
        if time.time() - lock_path.stat().st_mtime < 300:
            return
        lock_path.unlink(missing_ok=True)
        lock_path.touch(exist_ok=False)
    job = read_job(token)
    if not job:
        lock_path.unlink(missing_ok=True)
        return
    job["status"] = "running"
    job["message"] = "Starting the crawler…"
    atomic_json(job_path, job)
    try:
        report_token = secrets.token_hex(24)
        report_dir = REPORTS / report_token
        report_dir.mkdir(parents=True, exist_ok=True)
        if job["tool"] == "http-errors":
            visited, rows, remaining, stats = crawl_http_errors(job["url"], job["limit"], job["workers"], progress_path)
            all_rows = stats.pop("all_rows", rows)
            successful_rows = stats.pop("successful_rows", [])
            output = report_dir / "report.csv"
            with output.open("w", newline="", encoding="utf-8") as handle:
                writer = csv.DictWriter(handle, fieldnames=REPORT_FIELDS)
                writer.writeheader()
                writer.writerows(all_rows)
            result = {
                "pages_crawled": len(visited), "errors_found": len(rows), "has_more": remaining > 0,
                "server_errors": sum(row["status"] == 0 or row["status"] >= 500 for row in rows),
                "client_errors": sum(400 <= row["status"] < 500 for row in rows),
                "redirect_errors": sum(300 <= row["status"] < 400 for row in rows),
                "request_failures": sum(row["status"] == 0 for row in rows),
                "affected_references": sum(row["occurrences"] for row in rows),
                "issue_summary": {
                    "server_errors": sum(row["issue_category"] == "Server error" for row in rows),
                    "broken_page_links": sum(row["issue_category"] == "Broken page link" for row in rows),
                    "missing_images": sum(row["issue_category"] == "Missing image" for row in rows),
                    "other_failed_requests": sum(row["issue_category"] not in ("Server error", "Broken page link", "Missing image") for row in rows),
                },
                **stats, "rows": all_rows,
            }
            result["success_rate"] = round((result["working_resources"] / result["resources_checked"] * 100), 1) if result["resources_checked"] else 100.0
        else:
            rows, remaining, urls_crawled = crawl_sitemap(job["url"], job["limit"], progress_path)
            output = report_dir / "report.xml"
            root = ElementTree.Element("urlset", xmlns="http://www.sitemaps.org/schemas/sitemap/0.9")
            for row in rows:
                item = ElementTree.SubElement(root, "url")
                ElementTree.SubElement(item, "loc").text = row["url"]
                if row["last_modified"]:
                    ElementTree.SubElement(item, "lastmod").text = row["last_modified"]
            ElementTree.ElementTree(root).write(output, encoding="utf-8", xml_declaration=True)
            result = {"pages_crawled": urls_crawled, "pages_in_sitemap": len(rows), "has_more": remaining > 0, "rows": rows}
        result.update({"token": report_token, "tool": job["tool"], "url": job["url"], "limit": job["limit"]})
        (report_dir / "metadata.json").write_text(json.dumps(result), encoding="utf-8")
        job.update({"status": "complete", "message": "Your preview is ready.", "result": result})
    except Exception as error:
        app.logger.exception("Crawler job %s failed", token)
        job.update({"status": "failed", "message": "The website could not be crawled.", "error": str(error)})
    atomic_json(job_path, job)
    lock_path.unlink(missing_ok=True)


def ensure_worker(token, job):
    if job.get("status") not in ("queued", "running"):
        return
    with FUTURES_LOCK:
        future = FUTURES.get(token)
        if future is None or future.done():
            FUTURES[token] = EXECUTOR.submit(run_job, token)


@app.get("/health")
def health():
    return jsonify({"ok": True})


@app.post("/jobs")
def create_job():
    authorize()
    payload = request.get_json(silent=True) or {}
    tool = payload.get("tool")
    if tool not in ("http-errors", "xml-sitemap"):
        return jsonify({"error": "Unknown tool."}), 422
    url = str(payload.get("url", "")).strip()
    if not url.startswith(("http://", "https://")):
        return jsonify({"error": "Enter a valid HTTP or HTTPS URL."}), 422
    token = secrets.token_hex(24)
    job = {"status": "queued", "message": "Your crawl is queued.", "tool": tool, "url": url,
           "limit": max(1, min(int(payload.get("limit", 50)), 250)),
           "workers": max(1, min(int(payload.get("workers", 8)), 20))}
    atomic_json(JOBS / token / "job.json", job)
    ensure_worker(token, job)
    return jsonify({"job_token": token, "status": "queued"}), 202


@app.get("/jobs/<token>")
def job_status(token):
    authorize()
    job = read_job(token)
    if job is None:
        abort(404)
    ensure_worker(token, job)
    progress_path = JOBS / token / "progress.json"
    if job.get("status") == "running" and progress_path.is_file():
        progress = json.loads(progress_path.read_text(encoding="utf-8"))
        job["progress"] = progress
        if job.get("tool") == "xml-sitemap":
            job["message"] = (
                f"Crawled {progress.get('pages_crawled', 0)} of up to {progress.get('max_pages', 0)} pages"
                f" · {progress.get('pages_found', 0)} pages added to the sitemap"
                f" · Now crawling: {progress.get('current_url', '')}"
            )
        else:
            job["message"] = (
                f"Crawled {progress.get('pages_crawled', 0)} of up to {progress.get('max_pages', 0)} pages"
                f" · {progress.get('resources_checked', 0)} resources checked"
                f" · {progress.get('errors_found', 0)} issues found"
                f" · Now crawling: {progress.get('current_url', '')}"
            )
    return jsonify(job)


@app.get("/reports/<token>")
def download_report(token):
    authorize()
    report_dir = REPORTS / token
    csv_path = report_dir / "report.csv"
    xml_path = report_dir / "report.xml"
    if csv_path.is_file():
        return send_file(csv_path, as_attachment=True, download_name="http-errors-preview.csv")
    if xml_path.is_file():
        return send_file(xml_path, as_attachment=True, download_name="sitemap.xml")
    abort(404)


if __name__ == "__main__":
    app.run(
        host=os.environ.get("BUSINESS_TOOLS_HOST", "127.0.0.1"),
        port=int(os.environ.get("BUSINESS_TOOLS_PORT", "5055")),
        debug=os.environ.get("BUSINESS_TOOLS_DEBUG", "0") == "1",
        threaded=True,
        use_reloader=False,
    )

