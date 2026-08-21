<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$dataFile = __DIR__ . '/../data/sell_requests.json';

// Handle GET to list requests if needed
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $raw = file_exists($dataFile) ? file_get_contents($dataFile) : '[]';
    $data = json_decode($raw, true) ?: [];
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

// Handle POST request
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

$brand = isset($data['brand']) ? trim($data['brand']) : 'Generic';
$model = isset($data['model']) ? trim($data['model']) : 'Laptop';
$processor = isset($data['processor']) ? trim($data['processor']) : 'Core i5';
$ramStorage = isset($data['ram_storage']) ? trim($data['ram_storage']) : '8GB / 256GB SSD';
$condition = isset($data['condition']) ? trim($data['condition']) : 'Good';
$functionalStatus = isset($data['functional_status']) ? trim($data['functional_status']) : 'Fully Functional';
$estimatedQuote = isset($data['estimated_quote']) ? floatval($data['estimated_quote']) : 0;
$customerName = isset($data['customer_name']) ? trim($data['customer_name']) : '';
$customerPhone = isset($data['customer_phone']) ? trim($data['customer_phone']) : '';
$customerCity = isset($data['customer_city']) ? trim($data['customer_city']) : 'Kolkata';
$customerAddress = isset($data['customer_address']) ? trim($data['customer_address']) : '';
$pickupDate = isset($data['pickup_date']) ? trim($data['pickup_date']) : date('Y-m-d', strtotime('+1 day'));
$pickupSlot = isset($data['pickup_slot']) ? trim($data['pickup_slot']) : '10:00 AM - 01:00 PM';

if (empty($customerName) || empty($customerPhone)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide your full name and valid phone number.'
    ]);
    exit;
}

$raw = file_exists($dataFile) ? file_get_contents($dataFile) : '[]';
$existing = json_decode($raw, true) ?: [];

$ticketId = 'NEX-SELL-' . rand(1000, 9999);
$newRequest = [
    'id' => $ticketId,
    'timestamp' => date('Y-m-d H:i:s'),
    'brand' => $brand,
    'model' => $model,
    'processor' => $processor,
    'ram_storage' => $ramStorage,
    'condition' => $condition,
    'functional_status' => $functionalStatus,
    'estimated_quote' => $estimatedQuote,
    'customer_name' => $customerName,
    'customer_phone' => $customerPhone,
    'customer_city' => $customerCity,
    'customer_address' => $customerAddress,
    'pickup_date' => $pickupDate,
    'pickup_slot' => $pickupSlot,
    'status' => 'Pickup Scheduled',
    'timeline' => [
        ['status' => 'Request Received', 'time' => date('Y-m-d H:i:s'), 'done' => true],
        ['status' => 'Pickup Scheduled for ' . $pickupDate . ' (' . $pickupSlot . ')', 'time' => date('Y-m-d H:i:s'), 'done' => true],
        ['status' => 'Doorstep Quality Inspection', 'time' => 'Pending on arrival', 'done' => false],
        ['status' => 'Instant Payment Dispatched', 'time' => 'Upon verification', 'done' => false]
    ]
];

array_unshift($existing, $newRequest);
file_put_contents($dataFile, json_encode($existing, JSON_PRETTY_PRINT));

echo json_encode([
    'success' => true,
    'message' => 'Pickup scheduled successfully! Our executive will contact you shortly.',
    'ticket_id' => $ticketId,
    'estimated_quote' => $estimatedQuote,
    'pickup_date' => $pickupDate,
    'pickup_slot' => $pickupSlot,
    'data' => $newRequest
]);
