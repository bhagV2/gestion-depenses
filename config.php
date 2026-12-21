<?php

declare(strict_types=1);

session_start();

function envValue(string $name, string $default = ''): string
{
    $value = getenv($name);
    return $value !== false && $value !== '' ? $value : $default;
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    envValue('DB_HOST', 'db'),
    envValue('DB_PORT', '3306'),
    envValue('DB_NAME', 'gestion_depenses')
);

$pdo = new PDO(
    $dsn,
    envValue('DB_USER', 'gestion'),
    envValue('DB_PASSWORD', 'gestion'),
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requete invalide.');
    }
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function chf(float $amount): string
{
    return number_format($amount, 2, '.', "'") . ' CHF';
}
