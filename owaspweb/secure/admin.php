<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Secure Admin</title></head>
<body>
    <main>
        <h1>Protected administrator dashboard</h1>
        <p>Authenticated administrator: <?php echo secure_escape($_SESSION['secure_username'] ?? ''); ?></p>
        <p>Access is checked on the server using the role stored in the authenticated session.</p>
        <ul>
            <li><a href="adminarea.php">Protected communication area</a></li>
            <li><a href="ssrf.php">Fixed-destination internal metadata demo</a></li>
            <li><a href="plugin.php?name=status">Allowlisted plugin loader</a></li>
        </ul>
        <a href="dashboard.php">Back to dashboard</a>
    </main>
</body>
</html>
