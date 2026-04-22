<?php
session_start();
require_once __DIR__ . "/config.php";
echo "<h2>" . htmlspecialchars($APP_NAME) . " - Admin Panel</h2>";
echo "<p>Welcome, " . ($_SESSION['username'] ?? 'guest') . "</p>";
echo "<p>Your role: " . ($_SESSION['role'] ?? 'none') . "</p>";
echo "<p>Owner: " . htmlspecialchars($APP_OWNER) . " (" . htmlspecialchars($APP_CONTACT) . ")</p>";

// ❌ No check to block non-admins!
echo "<p>Only admins can see this... but there's no protection!</p>";
?>
