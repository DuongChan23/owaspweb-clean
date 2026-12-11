<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

function secure_escape(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function secure_csrf_token(): string
{
    if (empty($_SESSION['secure_csrf'])) {
        $_SESSION['secure_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['secure_csrf'];
}

function secure_verify_csrf(): void
{
    $provided = (string)($_POST['csrf_token'] ?? '');
    $expected = (string)($_SESSION['secure_csrf'] ?? '');
    if ($provided === '' || $expected === '' || !hash_equals($expected, $provided)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}

function secure_require_login(): void
{
    if (empty($_SESSION['secure_user_id'])) {
        header('Location: index.php');
        exit;
    }
}

function secure_require_admin(): void
{
    secure_require_login();
    if (($_SESSION['secure_role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
}
