<?php
session_start();
require_once __DIR__ . "/config.php";
if (!isset($_SESSION['username'])) {
    die("⛔ Access denied. Please login. <a href='login.php'>Login</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($APP_NAME); ?> | Admin Communication Area</title>
    <style>
        body {
            background-color: #1a0d10;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 2rem;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background-color: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2, h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        p {
            text-align: center;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .section {
            background: #f9f9f9;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 5px solid #7a1722;
        }

        ul {
            list-style: none;
            padding-left: 0;
        }

        li {
            background: #eef2f7;
            margin-bottom: 0.75rem;
            padding: 0.6rem;
            border-radius: 6px;
        }

        .chat-box {
            background-color: #e9ecef;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .chat-msg {
            margin-bottom: 0.8rem;
            padding: 0.7rem;
            background-color: #fff;
            border-radius: 8px;
            border-left: 4px solid #7a1722;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .chat-msg .sender {
            font-weight: bold;
            color: #7a1722;
        }

        .chat-msg .time {
            float: right;
            font-size: 0.85rem;
            color: #777;
        }

        .logout {
            display: block;
            text-align: center;
            margin-top: 2.5rem;
        }

        .logout a {
            text-decoration: none;
            background-color: #7a1722;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: bold;
        }

        .logout a:hover {
            background-color: #5c1019;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🛡️ <?php echo htmlspecialchars($APP_NAME); ?> Admin Area</h2>
        <p>Welcome to the admin communication center, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
        <p style="color:#666;">Owner: <?php echo htmlspecialchars($APP_OWNER); ?> | <?php echo htmlspecialchars($APP_CONTACT); ?></p>

        <!-- Internal Admin Messages -->
        <div class="section">
            <h3>📢 Internal Admin Messages</h3>
            <ul>
                <li><strong>admin:</strong> Remember to rotate the database credentials every 30 days.</li>
                <li><strong>admin:</strong> Patch the XSS vulnerability in the comment system.</li>
                <li><strong>admin:</strong> Scheduled downtime for maintenance on Friday 2 AM.</li>
            </ul>
        </div>

        <!-- Secret Admin Event Schedule -->
        <div class="section">
            <h3>🗓️ Secret Admin Event Schedule</h3>
            <ul>
                <li>🔒 Security Audit - Red Team Simulation <span class="date-label">2025-07-15 @ 22:00</span></li>
                <li>⚙️ Deploy Internal Toolset v2 <span class="date-label">2025-07-20 @ 01:30</span></li>
                <li>☁️ Migrate to Cloud Zone-B <span class="date-label">2025-07-22 @ 03:00</span></li>
            </ul>
        </div>

        <!-- Fake Admin Chat Log -->
        <div class="section">
            <h3>💬 Internal Admin Chat</h3>
            <div class="chat-box">
                <div class="chat-msg">
                    <span class="sender">admin1</span>: Ran a full DB backup. Upload complete.  
                    <span class="time">10:03 AM</span>
                </div>
                <div class="chat-msg">
                    <span class="sender">admin2</span>: Did you review the XSS report from test?  
                    <span class="time">10:05 AM</span>
                </div>
                <div class="chat-msg">
                    <span class="sender">admin1</span>: Yep. Logged it under test's account. No patch yet.  
                    <span class="time">10:06 AM</span>
                </div>
                <div class="chat-msg">
                    <span class="sender">admin3</span>: Reminder: credentials expire in 5 days.  
                    <span class="time">10:10 AM</span>
                </div>
                <div class="chat-msg">
                    <span class="sender">admin2</span>: We should run SQLi simulation before Friday.  
                    <span class="time">10:12 AM</span>
                </div>
            </div>
        </div>

        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
