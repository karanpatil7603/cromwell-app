<?php

define('ROOT', dirname(__DIR__));

require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$email    = strtolower(trim($data['email'] ?? ''));
$password = trim($data['password'] ?? '');

$errors = [];

if (empty($email)) {
    $errors['email'] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email address';
}

if (empty($password)) {
    $errors['password'] = 'Password is required';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'errors'  => $errors,
        'message' => 'Validation failed'
    ]);
    exit;
}

try {

    // Test DB Connection
    DB::get();

    $user = DB::row(
        "SELECT
            user_id,
            first_name,
            last_name,
            email_verified,
            email,
            password,
            is_active,
            is_deleted
        FROM user_master
        WHERE email = ?",
        [$email]
    );

    
    if (!$user) {
        echo json_encode([
            'success' => false,
            'message' => 'User Not Found'
        ]);
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid password'
        ]);
        exit;
    }

    Auth::login($user);

    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirect' => APP_URL . '/pages/dashboard.php'
    ]);

} catch (Throwable $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}