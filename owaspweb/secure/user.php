<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_login();

$name = (string)($_GET['name'] ?? ($_SESSION['secure_username'] ?? 'user'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure User Page</title>
</head>
<body>
    <main>
        <h1>Secure user page</h1>
        <p>Hello, <?php echo secure_escape($name); ?></p>
        <p>User-controlled text is encoded as text; it is never passed to an HTML injection sink.</p>
        <a href="dashboard.php">Back to dashboard</a>
    </main>
</body>
</html>
