import unittest
from unittest.mock import patch

import requests

import http_error_crawler


class FakeResponse:
    def __init__(self, status_code, reason="", headers=None, text=""):
        self.status_code = status_code
        self.reason = reason
        self.headers = headers or {}
        self.text = text
        self.closed = False

    def close(self):
        self.closed = True


class HttpErrorCrawlerTest(unittest.TestCase):
    def test_check_resource_reports_diagnostic_details(self):
        response = FakeResponse(503, "Service Unavailable", {"Content-Type": "text/html"})
        redirects = [{"status": 301, "url": "https://example.com/old", "location": "/broken"}]
        with patch.object(http_error_crawler, "safe_get_with_details", return_value=(response, "https://example.com/broken", redirects)):
            result = http_error_crawler.check_resource(("HREF", "https://example.com/old", "https://example.com/"))

        self.assertEqual(503, result["status"])
        self.assertEqual("Service Unavailable", result["status_text"])
        self.assertEqual("https://example.com/broken", result["final_url"])
        self.assertEqual(1, result["redirect_count"])
        self.assertEqual("text/html", result["content_type"])
        self.assertEqual("high", result["severity"])
        self.assertTrue(response.closed)

    def test_check_resource_preserves_request_failure_reason(self):
        with patch.object(http_error_crawler, "safe_get_with_details", side_effect=requests.Timeout("read timed out")):
            result = http_error_crawler.check_resource(("IMG", "https://example.com/image.png", "https://example.com/"))

        self.assertEqual(0, result["status"])
        self.assertEqual("Request failed", result["status_text"])
        self.assertIn("Timeout: read timed out", result["error"])
        self.assertEqual("review", result["severity"])

    def test_coalesce_findings_returns_one_row_per_error_url(self):
        href = http_error_crawler.finding(
            "HREF",
            "https://www.brooklyncannoli.com/about-us",
            "https://brooklyncannoli.com | https://www.brooklyncannoli.com",
            elapsed_ms=10661,
            error="ValueError: The website redirected too many times.",
        )
        href["occurrences"] = 2
        page = http_error_crawler.finding(
            "PAGE",
            "https://www.brooklyncannoli.com/about-us",
            "https://www.brooklyncannoli.com/about-us",
            elapsed_ms=1658,
            error="ValueError: The website redirected too many times.",
        )

        results = http_error_crawler.coalesce_findings([href, page])

        self.assertEqual(1, len(results))
        self.assertEqual("HREF", results[0]["type"])
        self.assertEqual("Broken page link", results[0]["issue_category"])
        self.assertEqual(3, results[0]["occurrences"])
        self.assertEqual(10661, results[0]["response_time_ms"])
        self.assertEqual(
            "ValueError: The website redirected too many times.",
            results[0]["error"],
        )

    def test_access_restrictions_are_marked_for_review(self):
        response = FakeResponse(403, "Forbidden")
        result = http_error_crawler.finding(
            "HREF", "https://example.com/private", "https://example.com", response
        )

        self.assertEqual("Access restricted", result["issue_category"])
        self.assertEqual("review", result["severity"])
        self.assertEqual("Needs review", result["confidence"])

    def test_crawl_counts_pages_separately_and_checks_repeated_resource_once(self):
        pages = {
            "https://example.com/": '<a href="/two">Two</a><a href="/two">Two again</a><a href="/three">Three</a><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="/shared.css">',
            "https://example.com/two": '<link rel="stylesheet" href="/shared.css">',
            "https://example.com/three": '<link rel="stylesheet" href="/shared.css">',
        }
        calls = []

        def request(_session, url, **_kwargs):
            calls.append(url)
            if url == "https://example.com/shared.css":
                response = FakeResponse(404, "Not Found", {"Content-Type": "text/css"})
            else:
                response = FakeResponse(200, "OK", {"Content-Type": "text/html"}, pages[url])
            return response, url, []

        with patch.object(http_error_crawler, "safe_get_with_details", side_effect=request):
            visited, errors, remaining, stats = http_error_crawler.crawl("https://example.com", 3, 2)

        self.assertEqual(3, len(visited))
        self.assertEqual(0, remaining)
        self.assertEqual(1, calls.count("https://example.com/shared.css"))
        self.assertEqual(1, calls.count("https://example.com/two"))
        self.assertNotIn("https://fonts.googleapis.com", calls)
        self.assertEqual(1, stats["resources_checked"])
        self.assertEqual(3, stats["pages_attempted"])
        self.assertEqual(3, stats["pages_inspected"])
        self.assertEqual(1, stats["confirmed_issues"])
        self.assertEqual(0, stats["unverified_requests"])
        self.assertEqual(1, len(errors))
        self.assertEqual(3, errors[0]["occurrences"])

    def test_timed_out_page_is_attempted_but_not_inspected(self):
        with patch.object(
            http_error_crawler,
            "safe_get_with_details",
            side_effect=requests.Timeout("read timed out"),
        ):
            visited, errors, remaining, stats = http_error_crawler.crawl(
                "https://example.com", 3, 1
            )

        self.assertEqual(1, len(visited))
        self.assertEqual(0, remaining)
        self.assertEqual(1, stats["pages_attempted"])
        self.assertEqual(0, stats["pages_inspected"])
        self.assertEqual(0, stats["confirmed_issues"])
        self.assertEqual(1, stats["unverified_requests"])
        self.assertEqual("Unconfirmed", errors[0]["confidence"])


if __name__ == "__main__":
    unittest.main()
