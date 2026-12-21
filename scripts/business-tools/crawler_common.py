"""Shared, SSRF-safe helpers for the public business-tool crawlers."""

import ipaddress
import socket
from urllib.parse import urldefrag, urljoin, urlparse

import requests

HEADERS = {"User-Agent": "SkaleupBusinessTools/1.0 (+https://skaleup.it.com/)"}


def normalize_url(value):
    value = value.strip()
    if "://" not in value:
        value = "https://" + value
    parsed = urlparse(value)
    if parsed.scheme not in ("http", "https") or not parsed.hostname or parsed.username:
        raise ValueError("Enter a valid public HTTP or HTTPS website URL.")
    normalized = urldefrag(value)[0]
    parsed = urlparse(normalized)
    # Preserve meaningful trailing slashes. Removing them from WordPress-style
    # canonical URLs turns a one-hop redirect into a redirect loop.
    if parsed.path == "":
        return parsed._replace(path="/").geturl()
    return normalized


def assert_public_url(url):
    parsed = urlparse(url)
    if parsed.scheme not in ("http", "https") or not parsed.hostname:
        raise ValueError("Only public HTTP and HTTPS URLs can be crawled.")
    try:
        addresses = socket.getaddrinfo(parsed.hostname, parsed.port or 443, type=socket.SOCK_STREAM)
    except socket.gaierror as exc:
        raise ValueError("The website hostname could not be resolved.") from exc
    for address in addresses:
        ip = ipaddress.ip_address(address[4][0])
        if not ip.is_global:
            raise ValueError("Private, local, and reserved network addresses are not allowed.")


def safe_get_with_details(session, url, timeout=12, stream=False):
    redirects = []
    for _ in range(6):
        assert_public_url(url)
        response = session.get(url, headers=HEADERS, timeout=timeout, allow_redirects=False, stream=stream)
        if response.status_code not in (301, 302, 303, 307, 308):
            return response, url, redirects
        location = response.headers.get("Location")
        redirects.append({"status": response.status_code, "url": url, "location": location or ""})
        response.close()
        if not location:
            return response, url, redirects
        url = normalize_url(urljoin(url, location))
    raise ValueError("The website redirected too many times.")


def safe_get(session, url, timeout=12, stream=False):
    response, _, _ = safe_get_with_details(session, url, timeout=timeout, stream=stream)
    return response


def same_site(url, hostname):
    candidate = (urlparse(url).hostname or "").lower().removeprefix("www.")
    return candidate == hostname.lower().removeprefix("www.")

