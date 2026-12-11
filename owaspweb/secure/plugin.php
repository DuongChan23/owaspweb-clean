<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
secure_require_admin();

// Map short identifiers to known files. Never concatenate user input into an include path.
$allowedPlugins = [
    'status' => __DIR__ . '/../plugins/status.php'
];

$name = (string)($_GET['name'] ?? 'status');
if (!array_key_exists($name, $allowedPlugins)) {
    http_response_code(404);
    exit('Unknown plugin.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Plugin Loader</title>
</head>
<body>
    <main>
        <h1>Allowlisted plugin loader</h1>
        <?php include $allowedPlugins[$name]; ?>
        <a href="admin.php">Back to admin dashboard</a>
    </main>
</body>
</html>
