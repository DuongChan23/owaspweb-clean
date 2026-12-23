<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    secure_verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '' || strlen($username) > 80 || strlen($password) > 200) {
        $error = 'Enter a valid username and password.';
    } else {
        $conn = lab_db();
        $statement = $conn->prepare(
            'SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1'
        );
        $statement->bind_param('s', $username);
        $statement->execute();
        $statement->bind_result($id, $dbUsername, $passwordHash, $role);

        if ($statement->fetch() && password_verify($password, $passwordHash)) {
            session_regenerate_id(true);
            $_SESSION['secure_user_id'] = (int)$id;
            $_SESSION['secure_username'] = (string)$dbUsername;
            $_SESSION['secure_role'] = (string)$role;
            $_SESSION['secure_csrf'] = bin2hex(random_bytes(32));
            $statement->close();
            header('Location: dashboard.php');
            exit;
        }

        $statement->close();
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Login</title>
    <style>
        body { font-family:Arial,sans-serif; background:#f2f4f7; display:grid; place-items:center; min-height:100vh; margin:0; }
        main { width:min(380px, calc(100% - 3rem)); background:#fff; padding:2rem; border-radius:12px; box-shadow:0 4px 18px #0001; }
        label { display:block; margin-top:1rem; }
        input { box-sizing:border-box; width:100%; padding:.7rem; margin-top:.4rem; }
        button { width:100%; margin-top:1.2rem; padding:.8rem; background:#176b45; color:white; border:0; border-radius:6px; }
        .error { color:#a40000; }
    </style>
</head>
<body>
<main>
    <h1>Secure comparison</h1>
    <p>This page uses a prepared statement, password_verify(), session ID rotation and a CSRF token.</p>
    <form method="POST" action="index.php">
        <input type="hidden" name="csrf_token" value="<?php echo secure_escape(secure_csrf_token()); ?>">
        <label for="username">Username</label>
        <input id="username" name="username" maxlength="80" required autocomplete="username">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" maxlength="200" required autocomplete="current-password">
        <button type="submit">Sign in securely</button>
    </form>
    <?php if ($error !== ''): ?><p class="error"><?php echo secure_escape($error); ?></p><?php endif; ?>
    <p>Demo admin: admin / admin123</p>
    <p>Demo user: demo / user123</p>
    <p><a href="../index.php">Return to vulnerable login lab</a></p>
</main>
</body>
</html>
