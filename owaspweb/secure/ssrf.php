<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_admin();

// The destination is fixed by the application. No user-supplied URL, host, scheme or port is accepted.
$context = stream_context_create([
    'http' => [
        'timeout' => 3,
        'follow_location' => 0,
        'max_redirects' => 0,
        'ignore_errors' => false,
        'header' => "Accept: application/json\r\n"
    ]
]);

$result = @file_get_contents('http://internal-mock/metadata.json', false, $context);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Internal Metadata Demo</title>
</head>
<body>
    <main>
        <h1>Allowlisted internal metadata demo</h1>
        <p>The application fetches one fixed training endpoint. A request parameter cannot change the destination.</p>
        <?php if ($result === false): ?>
            <p role="status">The mock internal service is unavailable. Start the Docker Compose stack and try again.</p>
        <?php else: ?>
            <pre><?php echo secure_escape($result); ?></pre>
        <?php endif; ?>
        <a href="admin.php">Back to admin dashboard</a>
    </main>
</body>
</html>
