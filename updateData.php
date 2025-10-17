<?php
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = isset($_POST['index']) ? (int)$_POST['index'] : -1;
    $name = $_POST['name'] ?? '';
    $quantity = (int)($_POST['quantity'] ?? 0);
    $price = round((float)($_POST['price'] ?? 0), 2);

    if (empty($name) || empty($quantity) || empty($price)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all fields.']);
        exit;
    }

    $filePath = __DIR__ . '/data.json';

    if (!file_exists($filePath)) {
        $response = ['status' => 'error', 'message' => 'Data file not found'];
        echo json_encode($response);
        exit;
    }

    $data = json_decode(file_get_contents($filePath), true);

    if ($index < 0 || !isset($data[$index])) {
        $response = ['status' => 'error', 'message' => 'Invalid row index'];
        echo json_encode($response);
        exit;
    }

    $data[$index]['name'] = $name;
    $data[$index]['quantity'] = $quantity;
    $data[$index]['price'] = $price;
    $data[$index]['datetime'] = date('Y-m-d H:i:s');

    if (file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        $response = ['status' => 'success', 'message' => 'Row updated successfully'];
    } else {
        $response = ['status' => 'error', 'message' => 'Failed to save changes'];
    }
}

echo json_encode($response);