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
        <h1>Protected administrator area</h1>
        <p>Authenticated administrator: <?php echo secure_escape($_SESSION['secure_username'] ?? ''); ?></p>
        <p>Access is checked on the server using the role stored in the authenticated session.</p>
        <a href="dashboard.php">Back to dashboard</a>
    </main>
</body>
</html>
