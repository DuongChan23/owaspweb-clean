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
    <title><?php echo htmlspecialchars($APP_NAME); ?> | User Dashboard</title>

    <!-- ⚠️ Old jQuery (intentionally kept) -->
    <script src="https://code.jquery.com/jquery-1.6.4.min.js"></script>

    <style>
        body {
            background: #1a0d10;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem;
            color: #333;
        }

        .container {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2, h3 {
            text-align: center;
            color: #444;
            margin-bottom: 1.5rem;
        }

        .welcome {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        a {
            display: inline-block;
            text-decoration: none;
            padding: 0.5rem 1rem;
            margin: 0.5rem auto;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        a[href="logout.php"] {
            background-color: #dc3545;
            color: white;
        }

        a[href="logout.php"]:hover {
            background-color: #c82333;
        }

        a[href="adminarea.php"] {
            background-color: #7a1722;
            color: white;
        }

        a[href="adminarea.php"]:hover {
            background-color: #5c1019;
        }

        .warning {
            color: #b30000;
            font-weight: bold;
            text-align: center;
            margin-top: 2rem;
        }

        #output {
            margin-top: 2rem;
            font-size: 1.1rem;
            color: #555;
            text-align: center;
        }

        .userinfo {
            background-color: #f0f0f0;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .userinfo strong {
            display: inline-block;
            width: 120px;
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th, td {
            padding: 0.75rem;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #e9ecef;
        }

        .feedback {
            margin-top: 2rem;
        }

        .feedback-entry {
            background: #f7f7f7;
            border-left: 4px solid #7a1722;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 6px;
        }

        .feedback-entry p {
            margin: 0.2rem 0;
        }

        .feedback-entry .name {
            font-weight: bold;
            color: #333;
        }

        .feedback-entry .date {
            font-size: 0.85rem;
            color: #666;
        }
    </style>

    <script>
    $(document).ready(function () {
        var params = new URLSearchParams(window.location.search);
        var name = params.get("name");

        if (name) {
            // 🔥 Reflected XSS (intentionally vulnerable)
            $("#output").html("Hello " + name);
        }
    });
    </script>
</head>
<body>
    <div class="container">
        <h2><?php echo htmlspecialchars($APP_NAME); ?> - User Dashboard</h2>
        <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
        <p style="text-align:center;color:#666;"><?php echo htmlspecialchars($APP_TAGLINE); ?></p>

        <!-- User-specific fake info for "test" -->
        <div class="userinfo">
            <p><strong>Full Name:</strong> Test User</p>
            <p><strong>Email:</strong> test@example.com</p>
            <p><strong>Member Since:</strong> March 3, 2023</p>
            <p><strong>Status:</strong> Standard User</p>
        </div>

        <!-- Sample activity log -->
        <h3>Recent Activity</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2025-07-10</td>
                    <td>Login</td>
                    <td>Logged in from IP 10.0.0.15</td>
                </tr>
                <tr>
                    <td>2025-07-09</td>
                    <td>Changed Settings</td>
                    <td>Updated notification preferences</td>
                </tr>
                <tr>
                    <td>2025-07-08</td>
                    <td>Viewed Dashboard</td>
                    <td>Visited project summary section</td>
                </tr>
            </tbody>
        </table>

        <!-- Feedback Section -->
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

        <div style="text-align:center; margin-top:2rem;">
            <a href="logout.php">Logout</a><br>
            <p class="warning">ACCESS TO ADMINS ONLY</p>
            <a href="adminarea.php">Only Admins are allowed</a>
        </div>

        <!-- XSS injection target -->
        <div id="output"></div>
        <p style="text-align:center;color:#888;font-size:0.85rem;margin-top:12px;">
            Maintained by <?php echo htmlspecialchars($APP_OWNER); ?> (<?php echo htmlspecialchars($APP_CONTACT); ?>)
        </p>
    </div>
</body>
</html>
