# Secure retest matrix

The source review compares the controls in the Secure PHP pages with the findings in the [pentest report](PENTEST_REPORT.md). The [PHP fixture log](evidence/secure-php-verification.txt) is from a local run with synthetic sessions. The fixture runner invokes only the Secure pages and does not start an HTTP server, Docker, or MariaDB.

| Finding | Secure control | Recorded verification | Remaining scope |
| --- | --- | --- | --- |
| OWASP-01 · SQL injection in authentication | [Parameterized username lookup](owaspweb/secure/index.php) and password verification before session creation | Source reviewed. The login form renders with no database connection. Missing CSRF and empty credentials are handled before database access. | Credential lookup and sign-in against MariaDB were not run. |
| OWASP-02 · Broken access control | Server-side role checks on the [admin dashboard](owaspweb/secure/admin.php) and [admin area](owaspweb/secure/adminarea.php) | The anonymous fixture received 302. A signed-in member received 403 on both admin pages. The administrator fixture received 200. | The PHP fixtures set synthetic session state directly. They do not verify the full authentication flow. |
| OWASP-03 · DOM-based XSS | [User page](owaspweb/secure/user.php) encodes user-provided text in HTML | Rendered ordinary text containing angle brackets and an ampersand. The characters were encoded, and the output contained no script element. | Browser execution was not tested in this run. |
| OWASP-04 · Server-side request forgery | [Internal demo](owaspweb/secure/ssrf.php) selects a fixed training destination in code and disables redirects | Source reviewed. The outgoing destination is not derived from a request parameter. | Service reachability and outbound networking were not exercised. |
| OWASP-05 · User-controlled include | [Plugin loader](owaspweb/secure/plugin.php) maps a supported name to a fixed file | The known plugin rendered. An unknown identifier returned 404. | The fixture covers the supported plugin and its ordinary rejection path. |
| OWASP-06 · Outdated client-side dependency | Secure user page renders without jQuery | The PHP-rendered page contained no script element or jQuery reference. | No application-wide dependency audit was performed. |
| OWASP-07 · Plaintext demo passwords | [Secure login](owaspweb/secure/index.php) retrieves the hash field and uses `password_verify()` | Source reviewed. | Database values and a live credential check were not exercised in this run. |

The login form originally opened the database before handling the request. The Secure route now opens it only when a valid login submission needs a lookup. The fixtures cover rendering and early validation. An additional fixture checks that logout without a CSRF token is rejected.

Run `php tests/secure_portfolio.php` from the repository root with PHP CLI and the mysqli extension.
