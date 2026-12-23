<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit(1);
}

$scenarios = [
    'login-form' => ['index.php', null, 'GET', [], 200, 'name="csrf_token"'],
    'login-no-csrf' => ['index.php', null, 'POST', [], 403, 'Invalid CSRF token.'],
    'login-empty-form' => ['index.php', null, 'POST', [], 200, 'Enter a valid username and password.', ['csrf_token' => 'fixture-csrf-token']],
    'admin-anonymous' => ['admin.php', null, 'GET', [], 302, ''],
    'admin-member' => ['admin.php', 'user', 'GET', [], 403, 'Administrator access required.'],
    'admin-area-member' => ['adminarea.php', 'user', 'GET', [], 403, 'Administrator access required.'],
    'admin-allowed' => ['admin.php', 'admin', 'GET', [], 200, 'Protected administrator dashboard'],
    'user-output' => ['user.php', 'user', 'GET', ['name' => 'Mây <garden> & friends'], 200, 'Mây &lt;garden&gt; &amp; friends'],
    'plugin-allowed' => ['plugin.php', 'admin', 'GET', ['name' => 'status'], 200, 'Sample status plugin loaded.'],
    'plugin-unknown' => ['plugin.php', 'admin', 'GET', ['name' => 'missing'], 404, 'Unknown plugin.'],
    'logout-no-csrf' => ['logout.php', 'user', 'POST', [], 403, 'Invalid CSRF token.'],
];

if (isset($argv[1])) {
    $id = $argv[1];
    if (!isset($scenarios[$id])) {
        fwrite(STDERR, "Unknown fixture.\n");
        exit(1);
    }

    [$file, $role, $method, $query] = $scenarios[$id];
    session_start(['use_cookies' => 0, 'cache_limiter' => '']);
    $_SESSION = $role === null ? ['secure_csrf' => 'fixture-csrf-token'] : [
        'secure_user_id' => 1,
        'secure_username' => 'fixture-user',
        'secure_role' => $role,
        'secure_csrf' => 'fixture-csrf-token',
    ];
    $_SERVER['REQUEST_METHOD'] = $method;
    $_GET = $query;
    $_POST = $scenarios[$id][6] ?? [];

    ob_start();
    register_shutdown_function(static function (): void {
        $body = ob_get_clean();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        echo json_encode(['status' => http_response_code() ?: 200, 'body' => $body], JSON_THROW_ON_ERROR);
    });
    require __DIR__ . '/../owaspweb/secure/' . $file;
    exit(0);
}

foreach ($scenarios as $id => [, , , , $expectedStatus, $expectedBody]) {
    $process = proc_open(
        [PHP_BINARY, __FILE__, $id],
        [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
        $pipes
    );
    if (!is_resource($process)) {
        throw new RuntimeException('Unable to start PHP fixture: ' . $id);
    }
    fclose($pipes[0]);
    $raw = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($process);
    if ($code !== 0 || $stderr !== '') {
        throw new RuntimeException('PHP fixture failed: ' . $id . PHP_EOL . $stderr);
    }

    $result = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
    $matches = $expectedBody === '' ? $result['body'] === '' : str_contains($result['body'], $expectedBody);
    if ($result['status'] !== $expectedStatus || !$matches) {
        throw new RuntimeException('Unexpected status or output: ' . $id);
    }
    if ($id === 'user-output' && preg_match('/<garden>|<script\b|\bjQuery\b/i', $result['body'])) {
        throw new RuntimeException('Unexpected HTML element or script in the Secure user page.');
    }
    printf("PASS %s (%d)\n", $id, $expectedStatus);
}
printf("%d/%d Secure-only fixtures passed.\n", count($scenarios), count($scenarios));
