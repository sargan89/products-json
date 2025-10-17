<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$price = trim($_POST['price'] ?? '');

if (empty($name) || empty($quantity) || empty($price)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all fields.']);
    exit;
}

$filePath = __DIR__ . '/data.json';

$newData = [
    'name' => $name,
    'quantity' => (int)$quantity,
    'price' => round((float)$price, 2),
    'datetime' => date('Y-m-d H:i:s')
];

if (file_exists($filePath) && filesize($filePath) > 0) {
    $existingData = json_decode(file_get_contents($filePath), true);
    if (!is_array($existingData)) $existingData = [];
} else {
    $existingData = [];
}

$existingData[] = $newData;

file_put_contents($filePath, json_encode($existingData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode([
    'status' => 'success',
    'message' => 'Data saved successfully.',
    'data' => $existingData
]);
exit;