<?php
$db_host = getenv('DB_HOST') ?: 'host.docker.internal';
$db_user = getenv('DB_USER') ?: 'restaurant_user';
$db_pass = getenv('DB_PASS') ?: 'restaurant123';
$db_name = getenv('DB_NAME') ?: 'restaurant_db';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>
