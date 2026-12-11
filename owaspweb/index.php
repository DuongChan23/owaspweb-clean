<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

$error = '';
$conn = lab_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if ($user !== '' && $pass !== '') {
        // INTENTIONALLY VULNERABLE: direct interpolation is the SQL injection exercise.
        $sql = "SELECT id, username, role FROM users WHERE username = '$user' AND password = '$pass'";

        try {
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                session_regenerate_id(true);
                $_SESSION['username'] = $row['username'];
                $_SESSION['userid'] = (int)$row['id'];
                $_SESSION['role'] = $row['role'];

                if (strtolower($row['username']) === 'admin') {
                    header('Location: admindash.php');
                } else {
                    header('Location: userdash.php');
                }
                exit;
            }

            $error = 'Login failed.';
            if (getenv('LAB_DEBUG') === '1') {
                $error .= ' Query: ' . htmlspecialchars($sql, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
        } catch (mysqli_sql_exception $exception) {
            error_log('[vulnerable-login] ' . $exception->getMessage());
            $error = 'Login failed because the database rejected the query.';
            if (getenv('LAB_DEBUG') === '1') {
                $error .= ' ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($APP_NAME, ENT_QUOTES, 'UTF-8'); ?> | Vulnerable Login</title>
    <style>
        body { background:#f2f2f2; font-family:Arial,sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .login-container { background:#fff; padding:2rem 2.5rem; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,.1); width:min(360px, calc(100% - 3rem)); }
        h2 { text-align:center; color:#333; }
        label { display:block; margin-top:1rem; }
        input { box-sizing:border-box; width:100%; padding:.75rem; margin-top:.4rem; border:1px solid #ccc; border-radius:8px; }
        button { width:100%; padding:.75rem; margin-top:1.2rem; background:#6d0f18; color:#fff; border:0; border-radius:8px; cursor:pointer; }
        .warning { color:#9b1c1c; background:#fff0f0; padding:.75rem; border-radius:6px; }
        .error { color:#b00020; }
    </style>
</head>
<body>
<div class="login-container">
    <p class="warning">Intentionally vulnerable training login — local lab only.</p>
    <h2><?php echo htmlspecialchars($APP_NAME, ENT_QUOTES, 'UTF-8'); ?></h2>
    <p><?php echo htmlspecialchars($APP_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></p>
    <form method="POST" action="index.php">
        <label for="username">Username</label>
        <input id="username" name="username" maxlength="80" required autocomplete="off">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" maxlength="200" required autocomplete="off">
        <button type="submit">Login to vulnerable lab</button>
    </form>
    <?php if ($error !== ''): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <p><a href="secure/index.php">Open secure comparison implementation</a></p>
    <p><small>Demo admin: admin / admin123 · Demo user: demo / user123</small></p>
</div>
</body>
</html>
