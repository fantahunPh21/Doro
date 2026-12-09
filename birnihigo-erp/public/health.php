<?php

header('Content-Type: application/json');

$appKeySet = ! empty(getenv('APP_KEY'));
$dbConn = getenv('DB_CONNECTION') ?: 'not_set';
$dbUrlSet = ! empty(getenv('DB_URL'));
$logFile = __DIR__ . '/../storage/logs/laravel.log';
$storageWritable = is_writable(__DIR__ . '/../storage/logs');

$dbOk = false;
$dbError = null;
$tablesCount = 0;
$hasUsers = false;
$hasSessions = false;

if ($dbConn === 'pgsql' && $dbUrlSet) {
    try {
        $parts = parse_url(getenv('DB_URL'));
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? 5432;
        $db = ltrim($parts['path'] ?? '', '/');
        $user = $parts['user'] ?? '';
        $pass = $parts['pass'] ?? '';
        $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode=require";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 5, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $dbOk = true;
        $tables = $pdo->query("SELECT tablename FROM pg_tables WHERE schemaname = 'public'")->fetchAll(PDO::FETCH_COLUMN);
        $tablesCount = count($tables);
        $hasUsers = in_array('users', $tables, true);
        $hasSessions = in_array('sessions', $tables, true);
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
}

$lastError = null;
if (file_exists($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $lastError = implode("\n", array_slice($lines ?: [], -12));
}

echo json_encode([
    'app_key_set' => $appKeySet,
    'db_connection' => $dbConn,
    'db_url_set' => $dbUrlSet,
    'storage_writable' => $storageWritable,
    'db_ok' => $dbOk,
    'tables_count' => $tablesCount,
    'has_users_table' => $hasUsers,
    'has_sessions_table' => $hasSessions,
    'db_error' => $dbError,
    'last_log' => $lastError,
], JSON_PRETTY_PRINT);
