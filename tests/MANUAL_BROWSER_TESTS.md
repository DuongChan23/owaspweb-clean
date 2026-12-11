# Manual browser checks

Run these checks only against the local Docker lab at `http://127.0.0.1:8080`.

## DOM-based XSS (intentionally vulnerable page)

1. Sign in to the vulnerable application as `demo / user123`.
2. Open:

   `http://127.0.0.1:8080/userdash.php?name=%3Cimg%20src%3Dx%20onerror%3Dalert(1)%3E`

3. Confirm the browser executes the proof-of-concept alert. This is an intentionally vulnerable local test page.
4. Open the secure comparison page after signing in at `/secure/index.php`, then visit:

   `/secure/user.php?name=%3Cimg%20src%3Dx%20onerror%3Dalert(1)%3E`

5. Confirm the value is displayed as text and no alert executes.

## SQL injection

- Vulnerable login: submit username `admin' OR '1'='1` and any incorrect password to `/index.php`.
- Secure login: submit the same username and incorrect password to `/secure/index.php`; it must reject the credentials.

## Broken access control

- Sign in as the standard account `demo / user123`.
- The vulnerable `/adminarea.php` is intentionally accessible to any authenticated user.
- In the secure comparison area, `/secure/adminarea.php` must return HTTP 403 for the standard account.

## SSRF and dynamic include

- The vulnerable admin dashboard can fetch the local-only mock service using `/admindash.php?ssrf=1&target=http://internal-mock/metadata.json`.
- The secure SSRF comparison page accepts no destination parameter and fetches only the fixed mock URL.
- The vulnerable plugin loader accepts a user-controlled include name; the secure loader permits only the `status` allowlist entry.
