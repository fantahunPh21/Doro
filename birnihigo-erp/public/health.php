<?php

header('Content-Type: application/json');

$appKeySet = ! empty(getenv('APP_KEY'));
$dbConn = getenv('DB_CONNECTION') ?: 'not_set';
$dbUrlSet = ! empty(getenv('DB_URL'));
$storageWritable = is_writable(__DIR__ . '/../storage/logs');

$dbOk = false;
$dbError = null;
if ($dbConn === 'pgsql' && $dbUrlSet) {
    try {
        $parts = parse_url(getenv('DB_URL'));
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? 5432;
        $db = ltrim($parts['path'] ?? '', '/');
        $user = $parts['user'] ?? '';
        $pass = $parts['pass'] ?? '';
        $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode=require";
        new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 5]);
        $dbOk = true;
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
}

echo json_encode([
    'app_key_set' => $appKeySet,
    'db_connection' => $dbConn,
    'db_url_set' => $dbUrlSet,
    'storage_writable' => $storageWritable,
    'db_ok' => $dbOk,
    'db_error' => $dbError,
], JSON_PRETTY_PRINT);
