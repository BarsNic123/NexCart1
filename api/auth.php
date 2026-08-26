<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$usersFile = __DIR__ . '/../data/users.json';
$users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) ?: [] : [];

// Check current session state
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_SESSION['nexcart_user'])) {
        echo json_encode([
            'logged_in' => true,
            'user' => $_SESSION['nexcart_user'],
            'is_admin' => !empty($_SESSION['nexcart_admin_logged_in'])
        ]);
    } else {
        echo json_encode([
            'logged_in' => false,
            'is_admin' => false
        ]);
    }
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true) ?: $_POST;

$action = isset($data['action']) ? trim($data['action']) : 'login';

// 1. ADMIN LOGIN
if ($action === 'admin_login') {
    $username = isset($data['username']) ? trim($data['username']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    // Default admin credentials for the startup platform
    if (($username === 'admin' || $username === 'admin@nexcart.in') && $password === 'admin123') {
        $_SESSION['nexcart_admin_logged_in'] = true;
        $_SESSION['nexcart_user'] = [
            'id' => 'ADMIN-1',
            'name' => 'NexCart Administrator',
            'email' => 'admin@nexcart.in',
            'role' => 'admin'
        ];
        echo json_encode([
            'success' => true,
            'message' => 'Admin authentication successful! Redirecting to dashboard...',
            'redirect' => 'admin.php'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid admin username or password. Default is admin / admin123'
        ]);
    }
    exit;
}

// 2. CUSTOMER LOGIN
if ($action === 'login') {
    $emailOrPhone = isset($data['email_or_phone']) ? trim($data['email_or_phone']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    if (empty($emailOrPhone) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please provide your email/phone and password.']);
        exit;
    }

    $foundUser = null;
    foreach ($users as $u) {
        if ((strtolower($u['email']) === strtolower($emailOrPhone) || $u['phone'] === $emailOrPhone) && $u['password'] === $password) {
            $foundUser = $u;
            break;
        }
    }

    if ($foundUser) {
        $_SESSION['nexcart_user'] = [
            'id' => $foundUser['id'],
            'name' => $foundUser['name'],
            'email' => $foundUser['email'],
            'phone' => $foundUser['phone'],
            'role' => 'customer'
        ];
        echo json_encode([
            'success' => true,
            'message' => 'Welcome back, ' . htmlspecialchars($foundUser['name']) . '!',
            'user' => $_SESSION['nexcart_user'],
            'redirect' => 'index.php'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email or password. Please check your credentials or register.'
        ]);
    }
    exit;
}

// 3. CUSTOMER REGISTRATION
if ($action === 'register') {
    $name = isset($data['name']) ? trim($data['name']) : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $phone = isset($data['phone']) ? trim($data['phone']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    foreach ($users as $u) {
        if (strtolower($u['email']) === strtolower($email)) {
            echo json_encode(['success' => false, 'message' => 'An account with this email already exists.']);
            exit;
        }
    }

    $newId = 'USR-' . rand(1000, 9999);
    $newUser = [
        'id' => $newId,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'password' => $password,
        'role' => 'customer',
        'created_at' => date('Y-m-d H:i:s')
    ];

    $users[] = $newUser;
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

    $_SESSION['nexcart_user'] = [
        'id' => $newUser['id'],
        'name' => $newUser['name'],
        'email' => $newUser['email'],
        'phone' => $newUser['phone'],
        'role' => 'customer'
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully! Welcome to Nexcart.',
        'user' => $_SESSION['nexcart_user'],
        'redirect' => 'index.php'
    ]);
    exit;
}

// 4. LOGOUT
if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);
    exit;
}
