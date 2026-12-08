<?php

$host = 'localhost';
$dbName = 'vehicle_rental_db';
$username = 'root';
$password = '';

// Hosted credentials belong outside the public document root.
$configFile = dirname(rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/\\')) . '/case-studies/vehicle-rental-system.php';

if (is_file($configFile)) {
    $settings = require $configFile;
    $host = $settings['host'];
    $dbName = $settings['name'];
    $username = $settings['user'];
    $password = $settings['pass'];
} elseif (PHP_SAPI !== 'cli' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Database connection failed.');
    http_response_code(500);
    exit('Database connection failed. Check config.php.');
}

session_name('vehicle_rental_system_session');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function validId($value)
{
    if (!is_string($value) && !is_int($value)) {
        return false;
    }

    return filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647]
    ]);
}

function notFound(): void
{
    http_response_code(404);
    echo '<p>Record not found.</p><p><a href="index.php">Back</a></p>';
    exit;
}

function checkCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid form token. Return to the form and try again.');
    }
}

function redirectToList(): void
{
    header('Location: index.php', true, 303);
    exit;
}

function validDate(string $value): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts)) {
        return false;
    }

    return (int) $parts[1] >= 1000
        && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

function validateInput(array $values): array
{
    $errors = [];

    if ($values['customer_name'] === '' || mb_strlen($values['customer_name']) > 100) {
        $errors[] = 'Customer Name is required and must be at most 100 characters.';
    }

    if ($values['vehicle_plate'] === '' || mb_strlen($values['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate is required and must be at most 20 characters.';
    }

    if (!validDate($values['rental_start'])) {
        $errors[] = 'Rental Start must be a real date in YYYY-MM-DD format.';
    }

    if (!validDate($values['return_date'])) {
        $errors[] = 'Return Date must be a real date in YYYY-MM-DD format.';
    }

    if (validDate($values['rental_start']) && validDate($values['return_date'])
        && $values['return_date'] <= $values['rental_start']) {
        $errors[] = 'Return date must be later than the rental start date.';
    }

    return $errors;
}
