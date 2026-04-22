<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . "/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($APP_NAME); ?> | Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a0d10;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4a0f16;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            padding: 40px;
        }

        .info-center {
            background-color: #fff9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 40px auto;
            text-align: center;
        }

        .info-center a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #7a1722;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .info-center a:hover {
            background-color: #5c1019;
        }

        .feedback {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .feedback h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #4a0f16;
        }

        .feedback-entry {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        .feedback-entry:last-child {
            border-bottom: none;
        }

        .feedback-entry .name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .feedback-entry .date {
            font-size: 0.85em;
            color: #777;
            margin-bottom: 5px;
        }

        .feedback-entry p {
            margin: 0;
        }

        .warning {
            color: red;
            font-weight: bold;
        }

        .hidden-section {
            display: none;
        }

        pre {
            text-align: left;
            background: #f8f8f8;
            padding: 10px;
            border-radius: 5px;
            font-size: 0.9em;
            overflow-x: auto;
        }

        ul {
            text-align: left;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1><?php echo htmlspecialchars($APP_NAME); ?> - Admin Dashboard</h1>
        <p><?php echo htmlspecialchars($APP_TAGLINE); ?> | Owner: <?php echo htmlspecialchars($APP_OWNER); ?></p>
    </div>

    <div class="content">

        <div class="info-center">
            <h2>ADMINS INFORMATION CENTER</h2>
            <p>Click below to access the admin area.</p>
            <a href="adminarea.php">Go to Admin Area</a>
        </div>

        <!-- User Feedback Section -->
        <div class="feedback">
            <h3>User Feedback</h3>
            <div class="feedback-entry">
                <p class="name">Alice Smith</p>
                <p class="date">2025-07-07</p>
                <p>"The dashboard layout is clean and easy to navigate."</p>
            </div>
            <div class="feedback-entry">
                <p class="name">Bob Jones</p>
                <p class="date">2025-07-05</p>
                <p>"Would love to see dark mode support in future updates!"</p>
            </div>
            <div class="feedback-entry">
                <p class="name">Charlie B.</p>
                <p class="date">2025-07-02</p>
                <p>"Sometimes it logs me out too quickly. Can that be adjusted?"</p>
            </div>
        </div>

        <!-- Admin Stats -->
        <div class="info-center">
            <h2>🔍 Admin Quick Stats</h2>
            <p>Total Users: <strong>187</strong></p>
            <p>Users Logged In Today: <strong>23</strong></p>
            <p>Pending Reports: <strong>5</strong></p>
        </div>

        <!-- Pending User Requests -->
        <div class="info-center">
            <h2>📌 Pending User Requests</h2>
            <ul>
                <li>Reset password request - <em>user123</em></li>
                <li>Report abuse - <em>guest99</em></li>
                <li>Email verification issue - <em>maria_w</em></li>
            </ul>
        </div>

        <!-- Scheduled Admin Events -->
        <div class="info-center">
            <h2>📅 Scheduled Admin Events</h2>
            <p><strong>July 12:</strong> Internal security audit kickoff</p>
            <p><strong>July 15:</strong> Backup policy review</p>
            <p><strong>July 20:</strong> Database optimization (2AM - 3AM)</p>
        </div>

        <!-- System Logs -->
        <div class="info-center">
            <h2>🧾 Recent System Logs</h2>
            <pre>
[07-10 10:22:11] User 'admin' logged in
[07-10 10:23:01] Accessed plugin loader
[07-10 10:25:42] SSRF test initiated
[07-10 10:27:08] Fetched /internal/status/check.php
            </pre>
        </div>

        <!-- Security Notices -->
        <div class="info-center">
            <h2>🛑 Security Notices</h2>
            <ul>
                <li><strong>[High]</strong> XSS reported in comment module</li>
                <li><strong>[Medium]</strong> Weak password detected for user 'test'</li>
                <li><strong>[Info]</strong> API key rotation overdue (last done: 2024-12-11)</li>
            </ul>
        </div>

        <div style="text-align:center; margin-top:2rem;">
            <a href="logout.php">Logout</a><br>
            <p class="warning">ACCESS TO ADMINS ONLY</p>
            <a href="adminarea.php">Only Admins are allowed</a>
        </div>

        <!-- 🔒 Hidden Plugin Loader - Software/Data Integrity Failures -->
        <div class="info-center hidden-section">
            <h2>System Config</h2>
            <form method="GET">
                <label for="plugin">Module Code:</label><br>
                <input type="text" name="plugin" placeholder="Internal use only"><br><br>
                <input type="submit" value="Submit Config">
            </form>
        </div>

        <!-- 🧨 Plugin Loader Execution -->
        <?php
        if (isset($_GET['plugin'])) {
            $plugin = $_GET['plugin']; // ⚠️ No validation or sanitization
            echo "<p style='color:gray'>Loading plugin: <code>$plugin.php</code></p>";
            include("plugins/$plugin.php"); // ⚠️ Arbitrary code execution
        }
        ?>

        <!-- 🔒 Hidden SSRF Tool - Server Side Request Forgery -->
        <div class="info-center hidden-section">
            <h2>Internal Resource Monitor</h2>
            <form method="GET">
                <input type="hidden" name="ssrf" value="1">
                <input type="text" name="target" placeholder="Enter internal URL"><br><br>
                <input type="submit" value="Fetch URL">
            </form>
        </div>

        <!-- 🧨 SSRF Execution -->
        <?php
        if (isset($_GET['ssrf']) && isset($_GET['target'])) {
            $target = $_GET['target']; // ⚠️ No validation
            echo "<p style='color:gray'>Fetching content from <code>$target</code></p>";
            $response = @file_get_contents($target); // ⚠️ SSRF
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
        ?>

    </div>
</body>
</html>
