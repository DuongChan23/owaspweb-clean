#!/usr/bin/env python3
"""HTTP security smoke tests for the intentionally local OWASP training lab.

Run after: docker compose up -d --build
Only targets the local Docker-published application at 127.0.0.1.
"""
from http.cookiejar import CookieJar
from urllib.error import HTTPError, URLError
from urllib.parse import urlencode, quote
from urllib.request import HTTPCookieProcessor, Request, build_opener
import os
import re
import sys

BASE_URL = os.environ.get("LAB_BASE_URL", "http://127.0.0.1:8080").rstrip("/")


def client():
    return build_opener(HTTPCookieProcessor(CookieJar()))


def request(opener, path, form=None, method=None):
    data = urlencode(form).encode("utf-8") if form is not None else None
    headers = {}
    if data is not None:
        headers["Content-Type"] = "application/x-www-form-urlencoded"
    req = Request(BASE_URL + path, data=data, headers=headers, method=method)
    try:
        with opener.open(req, timeout=8) as response:
            return response.status, response.geturl(), response.read().decode("utf-8", "replace")
    except HTTPError as error:
        return error.code, error.geturl(), error.read().decode("utf-8", "replace")
    except URLError as error:
        raise AssertionError(f"Cannot reach {BASE_URL}: {error}") from error


def secure_login(username, password):
    opener = client()
    status, _, page = request(opener, "/secure/index.php")
    assert status == 200, f"Secure login page returned HTTP {status}"
    match = re.search(r'name="csrf_token" value="([^"]+)"', page)
    assert match, "Secure login form did not render a CSRF token"
    token = match.group(1)
    status, final_url, body = request(
        opener,
        "/secure/index.php",
        {"username": username, "password": password, "csrf_token": token},
        "POST",
    )
    return opener, status, final_url, body


def check(condition, message):
    if not condition:
        raise AssertionError(message)
    print(f"PASS: {message}")


def main():
    # Vulnerable SQL injection: the deliberately vulnerable login accepts a tautology payload.
    attacker = client()
    status, final_url, _ = request(
        attacker,
        "/index.php",
        {"username": "admin' OR '1'='1", "password": "incorrect-password"},
        "POST",
    )
    check(status == 200 and final_url.endswith("/admindash.php"),
          "VULN demo: SQL injection bypasses the vulnerable login")

    # The same input is treated as literal data by the prepared-statement implementation.
    secure_attacker, status, _, body = secure_login("admin' OR '1'='1", "incorrect-password")
    check(status == 200 and "Invalid username or password." in body,
          "SECURE demo: parameterized login rejects the SQL injection payload")

    # Secure administrator access is role-checked on the server.
    secure_user, status, final_url, _ = secure_login("demo", "user123")
    check(status == 200 and final_url.endswith("/secure/dashboard.php"),
          "SECURE demo: standard user can authenticate")
    status, _, _ = request(secure_user, "/secure/admin.php")
    check(status == 403, "SECURE demo: standard user is denied the administrator page")
    status, _, _ = request(secure_user, "/secure/adminarea.php")
    check(status == 403, "SECURE demo: standard user is denied the protected communication area")

    # The secure user page renders query data as text rather than HTML.
    xss_payload = '<img src=x onerror=alert(1)>'
    status, _, body = request(secure_user, "/secure/user.php?name=" + quote(xss_payload))
    check(status == 200 and "&lt;img" in body and "<img src=x" not in body,
          "SECURE demo: user-controlled HTML is output-encoded")

    # CSRF is required for state-changing secure routes.
    status, _, _ = request(secure_user, "/secure/logout.php", {}, "POST")
    check(status == 403, "SECURE demo: logout rejects a request without a CSRF token")

    # Admin-only secure tools: fixed SSRF destination and strict plugin allowlist.
    secure_admin, status, final_url, _ = secure_login("admin", "admin123")
    check(status == 200 and final_url.endswith("/secure/dashboard.php"),
          "SECURE demo: administrator can authenticate")
    status, _, body = request(secure_admin, "/secure/ssrf.php?target=http%3A%2F%2Fexample.com")
    check(status == 200 and "mock-internal-metadata" in body,
          "SECURE demo: internal fetch uses the fixed allowlisted destination")
    status, _, body = request(secure_admin, "/secure/plugin.php?name=status")
    check(status == 200 and "Sample status plugin loaded" in body,
          "SECURE demo: allowlisted plugin loads")
    status, _, _ = request(secure_admin, "/secure/plugin.php?name=../../config")
    check(status == 404, "SECURE demo: arbitrary plugin paths are rejected")

    # Vulnerable examples are intentionally retained for training and should still be observable.
    normal_user = client()
    status, final_url, _ = request(
        normal_user, "/index.php",
        {"username": "demo", "password": "user123"}, "POST"
    )
    check(status == 200 and final_url.endswith("/userdash.php"),
          "VULN demo: standard demo account can sign in")

    status, _, body = request(normal_user, "/adminarea.php")
    check(status == 200 and "Secret Admin Event Schedule" in body,
          "VULN demo: authenticated standard user can access the admin communication area")

    unauthenticated = client()
    status, _, body = request(unauthenticated, "/admin.php")
    check(status == 200 and "Admin Panel" in body,
          "VULN demo: legacy admin panel is accessible without authentication")

    status, _, body = request(normal_user, "/userdash.php?name=" + quote(xss_payload))
    check(status == 200 and 'jquery-1.6.4.min.js' in body and
          '$("#output").html("Hello " + name);' in body,
          "VULN demo: DOM XSS sink and outdated jQuery are present for browser testing")

    status, _, body = request(
        attacker,
        "/admindash.php?" + urlencode({
            "ssrf": "1",
            "target": "http://internal-mock/metadata.json"
        })
    )
    check(status == 200 and "mock-internal-metadata" in body,
          "VULN demo: SSRF can reach the isolated mock internal service")

    status, _, body = request(attacker, "/admindash.php?plugin=status")
    check(status == 200 and "Sample status plugin loaded" in body,
          "VULN demo: intentionally unsafe dynamic plugin include remains available")

    print("\nAll OWASP lab smoke checks passed.")


if __name__ == "__main__":
    try:
        main()
    except Exception as exc:
        print(f"FAIL: {exc}", file=sys.stderr)
        sys.exit(1)
