<?php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $users = DB::rows(
        "SELECT
            user_id, title, first_name, middle_name, last_name,
            email, email_verified, mobile_no, date_of_birth,
            is_active, is_deleted, added_date
        FROM user_master
        ORDER BY added_date DESC"
    );

    echo json_encode(['success' => true, 'data' => $users]);

} catch (Throwable $e) {
    error_log('[getUsers] ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}