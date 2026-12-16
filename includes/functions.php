<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $path = __DIR__ . '/../config/database.php';
        $config = require (is_file($path) ? $path : __DIR__ . '/../config/database.example.php');
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['name']);
        $pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function categoryDetails(): array
{
    return [
        'Lương' => ['type' => 'income', 'icon' => 'briefcase'],
        'Thưởng' => ['type' => 'income', 'icon' => 'gift'],
        'Đầu tư' => ['type' => 'income', 'icon' => 'trend'],
        'Ăn uống' => ['type' => 'expense', 'icon' => 'meal'],
        'Di chuyển' => ['type' => 'expense', 'icon' => 'car'],
        'Mua sắm' => ['type' => 'expense', 'icon' => 'bag'],
        'Nhà ở' => ['type' => 'expense', 'icon' => 'home'],
        'Sức khỏe' => ['type' => 'expense', 'icon' => 'heart'],
        'Giáo dục' => ['type' => 'expense', 'icon' => 'book'],
        'Giải trí' => ['type' => 'expense', 'icon' => 'play'],
        'Khác' => ['type' => '', 'icon' => 'tag'],
    ];
}

function categories(): array
{
    return array_keys(categoryDetails());
}

function validDate(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) return false;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value
        && $value >= '1000-01-01' && $value <= '9999-12-31';
}

function money($value): string
{
    // Keep DECIMAL values as strings rather than rounding through binary floats.
    $parts = explode('.', (string) $value, 2);
    $integer = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $parts[0]);
    $fraction = str_pad($parts[1] ?? '', 2, '0');
    return $integer . ($fraction === '00' ? '' : ',' . $fraction) . ' ₫';
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function redirectHome(string $query = ''): void
{
    header('Location: index.php' . ($query !== '' ? '?' . $query : ''), true, 303);
    exit;
}
