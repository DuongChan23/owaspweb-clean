# OWASP Web Security Practice Lab

A deliberately vulnerable PHP/MariaDB application for practicing web security testing in an isolated local Docker environment. It includes secure comparison pages that demonstrate practical remediation patterns.

> WARNING: The vulnerable routes are intentionally unsafe. Run this project only on a computer or VM you control. The web port is bound to 127.0.0.1 by default. Never deploy this lab to a public server.

## Implemented exercises

| Topic | Vulnerable lab location | Secure comparison |
|---|---|---|
| SQL Injection | /index.php | /secure/index.php |
| Broken Access Control | /admin.php, /adminarea.php, /admindash.php | /secure/admin.php, /secure/adminarea.php |
| DOM-based XSS | /userdash.php?name=... | /secure/user.php?name=... |
| SSRF | /admindash.php?ssrf=1&target=... | /secure/ssrf.php uses one fixed destination |
| Unsafe dynamic include | /admindash.php?plugin=... | /secure/plugin.php uses an allowlist |
| Outdated client dependency | /userdash.php loads jQuery 1.6.4 | Secure page uses no jQuery |
| Plaintext demo credentials | Vulnerable login/database seed | Secure login verifies bcrypt hashes |

The lab does not claim complete coverage of every OWASP Top 10 category.

## Requirements

- Docker Desktop or Docker Engine
- Docker Compose v2
- Python 3.10+ (only for the optional HTTP smoke-test script)

## Start the lab

    git clone https://github.com/DuongChan23/owaspweb-clean.git
    cd owaspweb-clean
    cp .env.example .env
    docker compose up -d --build

Open the vulnerable application at http://127.0.0.1:8080 (or the WEB_PORT configured in .env).

Default synthetic accounts:

| Account | Username | Password | Role |
|---|---|---|---|
| Administrator | admin | admin123 | admin |
| Standard user | demo | user123 | user |

These credentials are deliberately weak and are for local training only.

## Secure comparison

Open http://127.0.0.1:8080/secure/index.php and sign in with either demo account.

The secure area demonstrates:
- Prepared statements and bcrypt password verification.
- Session ID rotation and HttpOnly/SameSite session cookies.
- CSRF tokens on state-changing logout.
- Server-side authentication and administrator role checks.
- Context-aware HTML output encoding without an HTML injection sink.
- Fixed-destination SSRF prevention and allowlisted plugin loading.

## Automated security smoke tests

After starting the stack, run:

    python3 tests/security_smoke.py

The script checks both the intentionally vulnerable demonstrations and their secure comparisons. It uses only Python's standard library and targets localhost. It does not scan or contact public hosts.

For browser-only DOM XSS confirmation, follow [tests/MANUAL_BROWSER_TESTS.md](tests/MANUAL_BROWSER_TESTS.md).

## SSRF exercise

The Docker network contains a mock internal-only HTTP service. The vulnerable SSRF feature can fetch:

    http://internal-mock/metadata.json

The internal service has no published host port and contains synthetic data only. The secure comparison page does not accept a user-supplied URL.

## Reset the database

To delete the lab database and recreate it from database/init.sql:

    docker compose down -v
    docker compose up -d --build

WARNING: docker compose down -v permanently deletes the lab database volume.

## Useful commands

    docker compose ps
    docker compose logs -f web
    docker compose logs -f db
    docker compose down

Enable verbose lab diagnostics only when needed by setting LAB_DEBUG=1 in .env, then recreate the web container.

## Repository layout

- database/init.sql — schema and synthetic demo accounts.
- docker-compose.yml — local-only web, database and mock internal service.
- dockerfile — PHP/Apache image.
- owaspweb/ — intentionally vulnerable application.
- owaspweb/secure/ — secure comparison implementation.
- lab/internal/ — synthetic internal service for SSRF practice.
- tests/security_smoke.py — automated local HTTP security checks.
- tests/MANUAL_BROWSER_TESTS.md — browser-only XSS and manual verification.
- PENTEST_REPORT.md — findings, risk and retest scope.

## Secure verification evidence

The [retest matrix](RETEST_MATRIX.md) connects each finding to its control and recorded verification. To run the 11 Secure-only PHP fixtures, use `php tests/secure_portfolio.php` with PHP CLI and mysqli. See the [local results](evidence/secure-php-verification.txt).

## Responsible use

Only test systems you own or have explicit permission to assess. Do not expose this vulnerable application to the Internet or use real credentials/data. See SECURITY.md for additional guidance.
