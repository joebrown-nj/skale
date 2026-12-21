#!/usr/bin/env python3
import argparse
import email.utils
import json
from collections import deque
from pathlib import Path
from urllib.parse import urljoin, urlparse
from xml.etree import ElementTree

import requests
from bs4 import BeautifulSoup

from crawler_common import normalize_url, safe_get_with_details, same_site

NON_PAGE_EXTENSIONS = {
    ".7z", ".avi", ".css", ".csv", ".doc", ".docx", ".gif", ".gz",
    ".ico", ".jpeg", ".jpg", ".js", ".json", ".mov", ".mp3", ".mp4",
    ".pdf", ".png", ".ppt", ".pptx", ".rar", ".svg", ".tar", ".txt",
    ".webm", ".webp", ".xls", ".xlsx", ".xml", ".zip",
}


def format_last_modified(value):
    if not value:
        return ""
    try:
        return email.utils.parsedate_to_datetime(value).date().isoformat()
    except (TypeError, ValueError, OverflowError):
        return ""


def publish_progress(path, event):
    print(json.dumps(event), flush=True)
    if path is None:
        return
    temporary = path.with_suffix(path.suffix + ".tmp")
    temporary.write_text(json.dumps(event), encoding="utf-8")
    temporary.replace(path)


def is_probable_page(url):
    path = urlparse(url).path.lower()
    if path.startswith(("/wp-admin", "/wp-json", "/wp-login.php")):
        return False
    return Path(path).suffix.lower() not in NON_PAGE_EXTENSIONS


def canonical_site_url(url, canonical_base):
    candidate = urlparse(url)
    canonical = urlparse(canonical_base)
    return normalize_url(candidate._replace(scheme=canonical.scheme, netloc=canonical.netloc).geturl())


def discover_sitemap_urls(session, start_url, hostname):
    """Find page URLs advertised by common sitemap locations and sitemap indexes."""
    origin = f"{urlparse(start_url).scheme}://{urlparse(start_url).netloc}/"
    sitemap_queue = deque(urljoin(origin, path) for path in ("sitemap.xml", "sitemap_index.xml", "page-sitemap.xml"))
    queued_sitemaps = set(sitemap_queue)
    discovered = []
    discovered_set = set()

    try:
        robots, _final_url, _redirects = safe_get_with_details(session, urljoin(origin, "robots.txt"))
        if robots.status_code == 200:
            for line in robots.text.splitlines():
                if line.lower().startswith("sitemap:"):
                    candidate = normalize_url(line.split(":", 1)[1].strip())
                    if same_site(candidate, hostname) and candidate not in queued_sitemaps:
                        queued_sitemaps.add(candidate)
                        sitemap_queue.append(candidate)
        robots.close()
    except (requests.RequestException, ValueError):
        pass

    checked_sitemaps = set()
    while sitemap_queue and len(checked_sitemaps) < 20:
        sitemap_url = sitemap_queue.popleft()
        if sitemap_url in checked_sitemaps:
            continue
        checked_sitemaps.add(sitemap_url)
        try:
            response, _final_url, _redirects = safe_get_with_details(session, sitemap_url)
            if response.status_code != 200:
                response.close()
                continue
            root = ElementTree.fromstring(response.content)
            response.close()
        except (requests.RequestException, ValueError, ElementTree.ParseError):
            continue
        root_name = root.tag.rsplit("}", 1)[-1].lower()
        for child in root:
            child_name = child.tag.rsplit("}", 1)[-1].lower()
            if child_name not in ("url", "sitemap"):
                continue
            location = next((item.text for item in child if item.tag.rsplit("}", 1)[-1].lower() == "loc"), None)
            if not location:
                continue
            candidate = normalize_url(location)
            if not same_site(candidate, hostname):
                continue
            if root_name == "sitemapindex" or child_name == "sitemap":
                if candidate not in queued_sitemaps:
                    queued_sitemaps.add(candidate)
                    sitemap_queue.append(candidate)
            elif is_probable_page(candidate) and candidate not in discovered_set:
                discovered_set.add(candidate)
                discovered.append(candidate)
    return discovered


def crawl(start_url, max_pages, progress_file=None):
    start_url = normalize_url(start_url)
    hostname = urlparse(start_url).hostname
    queue, queued, visited, pages = deque([start_url]), {start_url}, set(), []
    page_urls = set()
    session = requests.Session()
    first_error = None
    for sitemap_url in discover_sitemap_urls(session, start_url, hostname):
        if sitemap_url not in queued:
            queued.add(sitemap_url)
            queue.append(sitemap_url)
    while queue and len(visited) < max_pages:
        url = queue.popleft()
        if url in visited:
            continue
        visited.add(url)
        publish_progress(progress_file, {"type": "progress", "phase": "crawling", "pages_crawled": len(visited), "max_pages": max_pages, "pages_found": len(pages), "current_url": url})
        try:
            response, final_url, _redirects = safe_get_with_details(session, url)
        except (requests.RequestException, ValueError) as exc:
            if url == start_url:
                first_error = str(exc)
            continue
        if response.status_code != 200 or "text/html" not in response.headers.get("Content-Type", ""):
            response.close()
            continue
        canonical_url = normalize_url(final_url or response.url)
        if canonical_url not in page_urls:
            pages.append({"url": canonical_url, "last_modified": format_last_modified(response.headers.get("Last-Modified", ""))})
            page_urls.add(canonical_url)
        soup = BeautifulSoup(response.text, "html.parser")
        response.close()
        for tag in soup.find_all("a", href=True):
            href = tag["href"].strip()
            if href.lower().startswith(("#", "mailto:", "tel:", "sms:", "javascript:", "data:")):
                continue
            target = normalize_url(urljoin(canonical_url, href))
            if same_site(target, hostname):
                target = canonical_site_url(target, canonical_url)
            if same_site(target, hostname) and is_probable_page(target) and target not in queued:
                queued.add(target)
                queue.append(target)
    if not pages and first_error:
        raise RuntimeError(first_error)
    return pages, len(queue), len(visited)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("url")
    parser.add_argument("--max-pages", type=int, required=True)
    parser.add_argument("--output", type=Path, required=True)
    parser.add_argument("--progress-file", type=Path)
    args = parser.parse_args()
    pages, remaining, urls_crawled = crawl(args.url, args.max_pages, args.progress_file)
    root = ElementTree.Element("urlset", xmlns="http://www.sitemaps.org/schemas/sitemap/0.9")
    for page in pages:
        item = ElementTree.SubElement(root, "url")
        ElementTree.SubElement(item, "loc").text = page["url"]
        if page["last_modified"]:
            ElementTree.SubElement(item, "lastmod").text = page["last_modified"]
    args.output.parent.mkdir(parents=True, exist_ok=True)
    ElementTree.ElementTree(root).write(args.output, encoding="utf-8", xml_declaration=True)
    print(json.dumps({"type": "result", "pages_crawled": urls_crawled,
                      "pages_in_sitemap": len(pages), "has_more": remaining > 0,
                      "rows": pages}), flush=True)


if __name__ == "__main__":
    main()
