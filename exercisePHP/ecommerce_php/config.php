<?php
// config.php - DB connection
$host = '127.0.0.1';
$db   = 'php_crud_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die('Connect Error: ' . $mysqli->connect_error);
}
$mysqli->set_charset($charset);
?>