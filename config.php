<?php
declare(strict_types=1);

function env(string $name, string $default = ''): string {
    $value = getenv($name);
    return ($value === false || $value === '') ? $default : $value;
}

$host = env('DB_HOST', '127.0.0.1');
$db   = env('DB_DATABASE', 'filmvault');
$user = env('DB_USERNAME', 'root');
$pass = env('DB_PASSWORD', '');
$port = env('DB_PORT', '3306');

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('<h1>Błąd połączenia z bazą</h1><p>Sprawdź ustawienia DB_HOST, DB_DATABASE, DB_USERNAME i DB_PASSWORD w konfiguracji aplikacji.</p>');
}

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header("Location: $url");
    exit;
}
