<?php

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_DATABASE') ?: 'filmvault';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';

$conn = mysqli_init();

mysqli_ssl_set(
    $conn,
    null,
    null,
    '/etc/ssl/certs/ca-certificates.crt',
    null,
    null
);

mysqli_real_connect(
    $conn,
    $host,
    $user,
    $pass,
    $db,
    (int)$port,
    null,
    MYSQLI_CLIENT_SSL
);

if (!$conn || $conn->connect_errno) {
    die("Błąd połączenia z bazą danych: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");