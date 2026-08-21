<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true) ?: $_POST;

$type = isset($data['type']) ? trim($data['type']) : '';
$id = isset($data['id']) ? trim($data['id']) : '';
$newStatus = isset($data['status']) ? trim($data['status']) : '';

if (empty($type) || empty($id) || empty($newStatus)) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters.']);
    exit;
}

if ($type === 'sell') {
    $file = __DIR__ . '/../data/sell_requests.json';
} elseif ($type === 'order') {
    $file = __DIR__ . '/../data/orders.json';
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid type.']);
    exit;
}

$items = file_exists($file) ? json_decode(file_get_contents($file), true) ?: [] : [];
$updated = false;

foreach ($items as &$item) {
    if ($item['id'] === $id) {
        $item['status'] = $newStatus;
        if (isset($item['timeline']) && is_array($item['timeline'])) {
            $item['timeline'][] = [
                'status' => 'Status changed to: ' . $newStatus,
                'time' => date('Y-m-d H:i:s'),
                'done' => true
            ];
        }
        $updated = true;
        break;
    }
}

if ($updated) {
    file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Status updated to ' . $newStatus]);
} else {
    echo json_encode(['success' => false, 'message' => 'Record not found.']);
}
