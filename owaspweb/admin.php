<?php
session_start();
require_once __DIR__ . '/config.php';

$username = htmlspecialchars((string)($_SESSION['username'] ?? 'guest'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$role = htmlspecialchars((string)($_SESSION['role'] ?? 'none'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

echo '<h2>' . htmlspecialchars($APP_NAME, ENT_QUOTES, 'UTF-8') . ' - Admin Panel</h2>';
echo '<p>Welcome, ' . $username . '</p>';
echo '<p>Your role: ' . $role . '</p>';
echo '<p>Owner: ' . htmlspecialchars($APP_OWNER, ENT_QUOTES, 'UTF-8') . ' (' .
    htmlspecialchars($APP_CONTACT, ENT_QUOTES, 'UTF-8') . ')</p>';

// INTENTIONALLY VULNERABLE: no authentication or role check (Broken Access Control lab).
echo '<p>Only admins can see this... but this route has no protection.</p>';
