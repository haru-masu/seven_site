<?php
ini_set('default_charset', 'UTF-8');

$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'user';
$pass = getenv('DB_PASS') ?: 'userpass';
$db   = getenv('DB_NAME') ?: 'nanamart';
$port = getenv('DB_PORT') ? intval(getenv('DB_PORT')) : 3306;

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "MySQL接続失敗: " . htmlspecialchars($mysqli->connect_error, ENT_QUOTES, 'UTF-8');
    exit();
}
$mysqli->set_charset("utf8mb4");
$mysqli->query("SET NAMES utf8mb4 COLLATE utf8mb4_0900_ai_ci");
