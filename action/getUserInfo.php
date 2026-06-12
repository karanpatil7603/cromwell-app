<?php
// api/getUserInfo.php
ini_set('display_errors', '0');
error_reporting(E_ALL);

define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');

function respond(array $data): void
{
    echo json_encode($data);
    exit;
}

set_exception_handler(function (Throwable $e) {
    error_log('[getUserInfo][UNCAUGHT] ' . $e->getMessage());
    respond(['success' => false, 'message' => 'Something went wrong.']);
});

set_error_handler(function ($severity, $message, $file, $line) {
    error_log("[getUserInfo][PHP ERROR] $message in $file:$line");
    respond(['success' => false, 'message' => 'Something went wrong.']);
});

Auth::requireLogin();
$sessionUser = Auth::user();

$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : (int)$sessionUser['user_id'];

if ($userId <= 0) {
    respond(['success' => false, 'message' => 'Invalid user id.']);
}

if ($userId !== (int)$sessionUser['user_id']) {
    respond(['success' => false, 'message' => 'You are not authorized to view this profile.']);
}

$user = DB::row(
    "SELECT user_id, title, first_name, middle_name, last_name,
            date_of_birth, mobile_no, email, email_verified,
            profile_image, is_active, added_date
     FROM user_master
     WHERE user_id = $userId "
);

if (!$user) {
    respond(['success' => false, 'message' => 'User not found.']);
}

$user['date_of_birth']     = $user['date_of_birth'] ? substr($user['date_of_birth'], 0, 10) : '';
$user['profile_image_url'] = $user['profile_image'] ? $user['profile_image'] : null;
$user['initials']          = strtoupper(
    substr($user['first_name'] ?? 'U', 0, 1) .
    substr($user['last_name']  ?? '',  0, 1)
);

respond(['success' => true, 'data' => $user]);