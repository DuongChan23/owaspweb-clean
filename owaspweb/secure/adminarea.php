<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Admin Area</title>
</head>
<body>
    <main>
        <h1>Protected administrator communication area</h1>
        <p>Only an authenticated account with the administrator role can access this page.</p>
        <a href="admin.php">Back to admin dashboard</a>
    </main>
</body>
</html>
