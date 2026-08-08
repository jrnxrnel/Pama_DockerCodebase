<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT id, name, price_per_night, description FROM room_types WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($row ?: []);
    exit;
}

$stmt = $pdo->query("SELECT id, name, price_per_night, description FROM room_types ORDER BY name ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'status' => 'success',
    'count'  => count($rows),
    'data'   => $rows,
]);
