<?php
$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'lif_db';
$user = getenv('DB_USER') ?: 'lif_user';
$pass = getenv('DB_PASS') ?: 'lif_pass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opts = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opts);
} catch (Exception $e) {
    http_response_code(500);
    echo 'DB connection failed: ' . $e->getMessage();
    exit;
}

?>
