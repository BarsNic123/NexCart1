<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$dataFile = __DIR__ . '/../data/orders.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $raw = file_exists($dataFile) ? file_get_contents($dataFile) : '[]';
    $data = json_decode($raw, true) ?: [];
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

$customerName = isset($data['customer_name']) ? trim($data['customer_name']) : '';
$customerEmail = isset($data['customer_email']) ? trim($data['customer_email']) : '';
$customerPhone = isset($data['customer_phone']) ? trim($data['customer_phone']) : '';
$shippingAddress = isset($data['shipping_address']) ? trim($data['shipping_address']) : '';
$paymentMethod = isset($data['payment_method']) ? trim($data['payment_method']) : 'Cash / UPI on Delivery';
$items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];

if (empty($customerName) || empty($customerPhone) || empty($shippingAddress) || empty($items)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide complete details and ensure your cart is not empty.'
    ]);
    exit;
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += floatval($item['price']) * intval($item['quantity'] ?? 1);
}

$shippingFee = 0; // Free express delivery
$discount = isset($data['discount']) ? floatval($data['discount']) : 0;
$totalAmount = max(0, $subtotal - $discount + $shippingFee);

$raw = file_exists($dataFile) ? file_get_contents($dataFile) : '[]';
$existing = json_decode($raw, true) ?: [];

$orderId = 'NEX-ORD-' . rand(1000, 9999);
$newOrder = [
    'id' => $orderId,
    'timestamp' => date('Y-m-d H:i:s'),
    'customer_name' => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'shipping_address' => $shippingAddress,
    'payment_method' => $paymentMethod,
    'items' => $items,
    'subtotal' => $subtotal,
    'shipping_fee' => $shippingFee,
    'discount' => $discount,
    'total_amount' => $totalAmount,
    'status' => 'Order Confirmed',
    'timeline' => [
        ['status' => 'Order Placed & Confirmed', 'time' => date('Y-m-d H:i:s'), 'done' => true],
        ['status' => '50+ Point Quality Inspection', 'time' => 'In progress', 'done' => true],
        ['status' => 'Packaging & Dispatch', 'time' => 'Estimated in 24 hrs', 'done' => false],
        ['status' => 'Delivered to Doorstep', 'time' => 'Estimated 2-3 business days', 'done' => false]
    ]
];

array_unshift($existing, $newOrder);
file_put_contents($dataFile, json_encode($existing, JSON_PRETTY_PRINT));

echo json_encode([
    'success' => true,
    'message' => 'Order placed successfully! We will prepare and dispatch your certified device.',
    'order_id' => $orderId,
    'total_amount' => $totalAmount,
    'data' => $newOrder
]);
