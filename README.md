# OWASP Web Security Practice Lab

A deliberately vulnerable PHP/MariaDB application for practicing web security testing in an isolated local Docker environment. It also includes a separate secure comparison area so you can study remediation.

> WARNING: The vulnerable routes are intentionally unsafe. Run this project only on a computer or VM you control. The web port is bound to 127.0.0.1 by default. Never deploy this lab to a public server.

## Implemented exercises

| Topic | Lab location | What to investigate |
|---|---|---|
| SQL Injection | /index.php | Login query concatenates username and password |
| Broken Access Control | /admin.php, /admindash.php, /adminarea.php | Missing authentication or role checks |
| DOM-based XSS | /userdash.php?name=... | URL value is inserted using jQuery .html() |
| SSRF | /admindash.php?ssrf=1&target=... | Server fetches a URL supplied by the user |
| Unsafe dynamic include | /admindash.php?plugin=status | User-controlled plugin path is included |
| Outdated client dependency | /userdash.php | Old jQuery is intentionally retained for dependency review |
| Plaintext credential exposure | vulnerable login/database seed | Plaintext is used only to make the SQLi lab reproducible |

This repository does not claim complete coverage of every OWASP Top 10 category. Logging/monitoring, cryptographic design, and other categories need separate labs before they can be described as implemented.

## Requirements

- Docker Desktop or Docker Engine
- Docker Compose v2

## Start the lab

Clone this repository and enter its directory:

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

## Secure comparison implementation

Open http://127.0.0.1:8080/secure/index.php.

The secure area demonstrates:
- Prepared statements for database access.
- password_hash/password_verify-compatible bcrypt hashes.
- Session ID rotation after login.
- HttpOnly, SameSite session cookies.
- CSRF tokens on state-changing logout.
- Server-side authentication and administrator role checks.
- Context-aware HTML output encoding.

The same synthetic accounts are available in the secure comparison area.

## SSRF exercise

The Docker network contains a mock internal-only HTTP service. From the vulnerable SSRF feature, use:

    http://internal-mock/metadata.json

The internal service has no published host port and contains synthetic data only.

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

## Responsible use

Only test systems you own or have explicit permission to assess. Do not expose this vulnerable application to the Internet or use real credentials/data. See SECURITY.md for additional guidance.
