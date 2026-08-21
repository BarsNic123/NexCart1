<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($q)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide an Order ID, Ticket ID, or Phone Number.'
    ]);
    exit;
}

$sellFile = __DIR__ . '/../data/sell_requests.json';
$orderFile = __DIR__ . '/../data/orders.json';

$sellRequests = file_exists($sellFile) ? json_decode(file_get_contents($sellFile), true) ?: [] : [];
$orders = file_exists($orderFile) ? json_decode(file_get_contents($orderFile), true) ?: [] : [];

$matchedOrders = [];
$matchedSells = [];

$needle = strtolower($q);

foreach ($orders as $order) {
    if (
        strtolower($order['id']) === $needle ||
        str_contains(strtolower($order['customer_phone']), $needle) ||
        (isset($order['customer_email']) && strtolower($order['customer_email']) === $needle)
    ) {
        $order['type'] = 'order';
        $matchedOrders[] = $order;
    }
}

foreach ($sellRequests as $sell) {
    if (
        strtolower($sell['id']) === $needle ||
        str_contains(strtolower($sell['customer_phone']), $needle)
    ) {
        $sell['type'] = 'sell_pickup';
        $matchedSells[] = $sell;
    }
}

$totalMatches = count($matchedOrders) + count($matchedSells);

if ($totalMatches === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'No order or pickup ticket found matching "' . htmlspecialchars($q) . '". Please verify and try again.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'query' => $q,
    'total_matches' => $totalMatches,
    'orders' => $matchedOrders,
    'sell_requests' => $matchedSells
]);
