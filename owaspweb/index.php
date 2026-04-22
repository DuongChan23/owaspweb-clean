<?php
ob_start();
session_start();
require_once __DIR__ . "/config.php";

// DB Connection
$conn = new mysqli("db", "vulnuser", "vulnpass", "vuln_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if (!empty($user) && !empty($pass)) {
        // ⚠️ Intentionally vulnerable to SQL injection
        $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";

        try {
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();

                $_SESSION['username'] = $row['username'];
                $_SESSION['userid'] = $row['id'];

                $loggedInUser = strtolower($row['username']);

                if ($loggedInUser === 'admin') {
                    header("Location: admindash.php");
                } else {
                    header("Location: userdash.php");
                }
                exit;
            } else {
                $error = "❌ Login failed for <code>" . htmlspecialchars($user) . "</code>";
                echo "<p style='color:gray; font-family:monospace'>DEBUG SQL: <code>$sql</code></p>";
            }
        } catch (mysqli_sql_exception $e) {
            $error = "❌ SQL Error: " . htmlspecialchars($e->getMessage());
        }
    } else {
        $error = "❌ Please enter both username and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($APP_NAME); ?> | Login</title>
    <style>
        body {
            background: #f2f2f2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            background: white;
            padding: 2rem 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
        }

        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            margin: 0.5rem 0 1rem 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        input[type="submit"] {
            width: 100%;
            padding: 0.75rem;
            background-color: #6d0f18;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #520b12;
        }

        .error {
            color: red;
            text-align: center;
            margin-top: 1rem;
        }

        code {
            background: #eee;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2><?php echo htmlspecialchars($APP_NAME); ?></h2>
        <p style="text-align:center;color:#666;margin-top:-8px;"><?php echo htmlspecialchars($APP_TAGLINE); ?></p>
        <form method="POST">
            <label>Username:</label>
            <input type="text" name="username">
            <label>Password:</label>
            <input type="password" name="password">
            <input type="submit" value="Login">
        </form>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <p style="text-align:center;color:#888;font-size:0.85rem;margin-top:12px;">
            Owned by <?php echo htmlspecialchars($APP_OWNER); ?>
        </p>
    </div>
    <?php ob_end_flush(); ?>
</body>
</html>
