<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$dataFile = __DIR__ . '/../data/messages.json';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    $data = $_POST;
}

$name = isset($data['name']) ? trim($data['name']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';
$phone = isset($data['phone']) ? trim($data['phone']) : '';
$subject = isset($data['subject']) ? trim($data['subject']) : 'General Inquiry';
$message = isset($data['message']) ? trim($data['message']) : '';

if (empty($name) || (empty($email) && empty($phone)) || empty($message)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide your name, contact info, and message.'
    ]);
    exit;
}

$raw = file_exists($dataFile) ? file_get_contents($dataFile) : '[]';
$existing = json_decode($raw, true) ?: [];

$msgId = 'MSG-' . rand(100, 999);
$newMsg = [
    'id' => $msgId,
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message
];

array_unshift($existing, $newMsg);
file_put_contents($dataFile, json_encode($existing, JSON_PRETTY_PRINT));

echo json_encode([
    'success' => true,
    'message' => 'Thank you for reaching out to Nexcart! Our team will respond shortly.',
    'id' => $msgId
]);
