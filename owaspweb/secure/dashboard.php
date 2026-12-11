<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Secure Dashboard</title></head>
<body>
    <main>
        <h1>Secure dashboard</h1>
        <p>Welcome, <?php echo secure_escape($_SESSION['secure_username'] ?? ''); ?>.</p>
        <p>Role: <?php echo secure_escape($_SESSION['secure_role'] ?? 'user'); ?></p>
        <p><a href="user.php">Open safely rendered user page</a></p>
        <?php if (($_SESSION['secure_role'] ?? '') === 'admin'): ?>
            <p><a href="admin.php">Open administrator page</a></p>
        <?php endif; ?>
        <form method="POST" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo secure_escape(secure_csrf_token()); ?>">
            <button type="submit">Sign out</button>
        </form>
        <p><a href="../index.php">Return to vulnerable lab</a></p>
    </main>
</body>
</html>
