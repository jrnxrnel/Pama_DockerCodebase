<?php
$DB_HOST = getenv('DB_HOST') ?: 'mysql';
$DB_NAME = getenv('DB_NAME') ?: 'hotel_db';
$DB_USER = getenv('DB_USER') ?: 'appuser';
$DB_PASS = getenv('DB_PASS') ?: 'apppass';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die("Database connection failed: " . $e->getMessage());
}

define('MICROSERVICE_API_URL', getenv('MICROSERVICE_API_URL') ?: 'http://nginx:81/api.php');

function fetch_room_types(): array
{
    $ch = curl_init(MICROSERVICE_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_FAILONERROR    => true,
    ]);
    $response = curl_exec($ch);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($response === false || $error) {
        return [];
    }

    $decoded = json_decode($response, true);
    return $decoded['data'] ?? [];
}
