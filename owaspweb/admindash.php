<?php
// INTENTIONALLY VULNERABLE LAB PAGE:
// - No authentication/role check (Broken Access Control).
// - User-controlled dynamic include (unsafe plugin loading).
// - User-controlled server-side URL fetch (SSRF).
require_once __DIR__ . '/config.php';

$pluginMessage = '';
$ssrfResult = null;

if (isset($_GET['plugin'])) {
    $plugin = (string)$_GET['plugin'];
    $pluginMessage = 'Requested plugin: ' . htmlspecialchars($plugin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (isset($_GET['ssrf'], $_GET['target'])) {
    $target = (string)$_GET['target'];
    $ssrfResult = @file_get_contents($target);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($APP_NAME, ENT_QUOTES, 'UTF-8'); ?> | Admin Dashboard</title>
    <style>
        body { font-family:Arial,sans-serif; background:#1a0d10; color:#333; margin:0; padding:2rem; }
        main { max-width:850px; margin:auto; }
        section { background:#fff; margin:1rem 0; padding:1.5rem; border-radius:10px; }
        h1 { color:#fff; text-align:center; }
        input { padding:.6rem; max-width:100%; }
        .warning { color:#9b1c1c; font-weight:bold; }
        pre { white-space:pre-wrap; overflow-wrap:anywhere; background:#f4f4f4; padding:1rem; }
    </style>
</head>
<body>
<main>
    <h1><?php echo htmlspecialchars($APP_NAME, ENT_QUOTES, 'UTF-8'); ?> — Admin Dashboard</h1>
    <section>
        <p class="warning">Intentionally vulnerable: this page has no access-control check.</p>
        <p>Owner: <?php echo htmlspecialchars($APP_OWNER, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><a href="adminarea.php">Open admin communication area</a></p>
    </section>

    <section>
        <h2>Unsafe Plugin Loader</h2>
        <form method="GET">
            <label for="plugin">Plugin name</label>
            <input id="plugin" name="plugin" value="" placeholder="status">
            <button type="submit">Load plugin</button>
        </form>
        <?php if ($pluginMessage !== ''): ?>
            <p><?php echo $pluginMessage; ?></p>
        <?php endif; ?>
        <?php
        if (isset($_GET['plugin'])) {
            // INTENTIONALLY VULNERABLE: the input controls the included PHP file.
            $plugin = (string)$_GET['plugin'];
            include __DIR__ . '/plugins/' . $plugin . '.php';
        }
        ?>
    </section>

    <section>
        <h2>Server-side URL Fetch (SSRF)</h2>
        <p>For the local demonstration, the mock internal service is available at http://internal-mock/metadata.json.</p>
        <form method="GET">
            <input type="hidden" name="ssrf" value="1">
            <label for="target">URL to fetch</label>
            <input id="target" name="target" type="url" placeholder="http://internal-mock/metadata.json" size="48">
            <button type="submit">Fetch URL</button>
        </form>
        <?php if ($ssrfResult !== null): ?>
            <h3>Fetched response</h3>
            <pre><?php echo htmlspecialchars((string)$ssrfResult, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
        <?php endif; ?>
    </section>
    <section><a href="index.php">Back to login</a></section>
</main>
</body>
</html>
