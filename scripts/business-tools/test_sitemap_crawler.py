import unittest
from unittest.mock import patch

import sitemap_crawler


class FakeResponse:
    def __init__(self, url, html, last_modified=""):
        self.url = url
        self.status_code = 200
        self.text = html
        self.headers = {"Content-Type": "text/html", "Last-Modified": last_modified}

    def close(self):
        pass


class SitemapCrawlerTest(unittest.TestCase):
    def test_crawl_discovers_unique_pages_and_reports_limit(self):
        responses = {
            "https://example.com/": FakeResponse(
                "https://example.com/",
                '<a href="/two">Two</a><a href="/two">Two again</a><a href="/three">Three</a>',
                "Wed, 21 Oct 2015 07:28:00 GMT",
            ),
            "https://example.com/two": FakeResponse(
                "https://example.com/two", '<a href="/four">Four</a>'
            ),
        }

        with patch.object(sitemap_crawler, "discover_sitemap_urls", return_value=[]), patch.object(
            sitemap_crawler, "safe_get_with_details", side_effect=lambda _session, url: (responses[url], url, [])
        ):
            pages, remaining, crawled = sitemap_crawler.crawl("https://example.com", 2)

        self.assertEqual(2, crawled)
        self.assertGreater(remaining, 0)
        self.assertEqual(2, len(pages))
        self.assertEqual("2015-10-21", pages[0]["last_modified"])
        self.assertEqual(1, sum(page["url"] == "https://example.com/two" for page in pages))

    def test_relative_links_use_final_url_after_redirect(self):
        root = FakeResponse("https://www.example.com/", '<a href="/about">About</a>')
        about = FakeResponse("https://www.example.com/about", "")
        requested = []

        def request(_session, url):
            requested.append(url)
            if url == "https://example.com/":
                return root, "https://www.example.com/", [{"status": 301}]
            return about, url, []

        with patch.object(sitemap_crawler, "discover_sitemap_urls", return_value=[]), patch.object(
            sitemap_crawler, "safe_get_with_details", side_effect=request
        ):
            pages, remaining, crawled = sitemap_crawler.crawl("https://example.com", 10)

        self.assertEqual(2, crawled)
        self.assertEqual(0, remaining)
        self.assertIn("https://www.example.com/about", requested)
        self.assertEqual(
            ["https://www.example.com/", "https://www.example.com/about"],
            [page["url"] for page in pages],
        )


if __name__ == "__main__":
    unittest.main()
