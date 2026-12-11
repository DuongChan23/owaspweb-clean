# Security policy and safe use

This repository intentionally contains vulnerable PHP endpoints for local security training. It is not a production application.

- Keep the Compose-published web port bound to 127.0.0.1.
- Do not deploy the vulnerable application to a public host or expose its Docker network.
- Use only synthetic data and the demo credentials documented in README.md.
- The plaintext password field and vulnerable routes exist only for the SQL injection exercise.
- Use the /secure/ application as the remediation reference; it is still an educational example and not a production security certification.
- Do not use this lab to test third-party systems without explicit authorization.
