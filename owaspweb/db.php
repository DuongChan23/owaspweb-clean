<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function lab_db(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: 'db';
    $user = getenv('DB_USER') ?: 'vulnuser';
    $password = getenv('DB_PASSWORD') ?: 'local-lab-change-me';
    $database = getenv('DB_NAME') ?: 'vuln_db';

    $connection = new mysqli($host, $user, $password, $database);
    $connection->set_charset('utf8mb4');

    return $connection;
}
