# owaspweb
A deliberately vulnerable PHP web application with Docker support for testing OWASP Top 10 vulnerabilities.
# 🔥 owaspweb – Deliberately Vulnerable Web Application

**owaspweb** is a purposely vulnerable PHP-based web application built with Docker, designed for security researchers, students, and penetration testers to **practice exploiting OWASP Top 10 vulnerabilities** in a safe local environment.

> ⚠️ **DISCLAIMER:** This project is for educational and testing purposes only. Do not deploy it in production.

---

## 📦 Technologies Used

- PHP + MySQL (MariaDB)
- Docker + Docker Compose
- HTML/CSS (with vulnerable jQuery)

---

## 🚨 Vulnerabilities Covered (OWASP Top 10)

This application includes examples of the following security issues:

### 🛑 1. Broken Access Control
- No rate limiting
- Unauthenticated users can directly access admin/user dashboards by URL

### 🧩 2. Insecure Design
- No separation of user roles or secure design principles
- Business logic flaws

### 💉 3. Injection (SQL)
- Direct SQL queries using user input with no sanitization
- Login form vulnerable to SQL Injection

### ⚙️ 4. Security Misconfiguration
- PHP errors display full internal error messages
- Missing access control checks
- Exposed server version details

### 🔐 5. Identification & Authentication Failures
- Passwords stored in plain text
- No password complexity or MFA
- Sessions are not managed securely

### 📉 6. Security Logging & Monitoring Failures
- No logging for successful or failed logins
- No detection or alerts for brute-force attacks

### 🧬 7. Software & Data Integrity Failures
- Vulnerable plugins/extensions can lead to **Remote Code Execution (RCE)**

### 🌐 8. Server-Side Request Forgery (SSRF)
- Application allows input-based HTTP requests
- Can be used to probe localhost or internal resources

### 🧨 9. Cross-Site Scripting (XSS)
- User inputs are echoed back without sanitization

### 🧱 10. Vulnerable & Outdated Components
- Outdated jQuery version with known vulnerabilities

### 🧊 11. Cryptographic Failures
- Passwords stored in plain text (no hashing or encryption)
- No HTTPS enforced (if hosted externally)

---

## 🚀 Getting Started

### Prerequisites

- Docker
- Docker Compose

### Run It Locally

```bash
git clone https://github.com/DuongChan23/owaspweb.git
cd owaspweb
docker-compose up --build
```

## 🎨 Personalize This Project

You can make this lab your own by editing:

- `owaspweb/config.php`

Default keys:

- `$APP_NAME`
- `$APP_TAGLINE`
- `$APP_OWNER`
- `$APP_CONTACT`

These values are automatically displayed across login and dashboard pages.

## Contributors

- [@DuongChan23](https://github.com/DuongChan23)

