<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
session_start();
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/helpers.php';
require ROOT . '/core/DbOperation.php';
header('Content-Type: application/json; charset=utf-8');
if (!defined('PROFILE_UPLOAD_DIR')) {
    define('PROFILE_UPLOAD_DIR', ROOT . '/upload/profile/');
}
if (!defined('PROFILE_UPLOAD_URL')) {
    define('PROFILE_UPLOAD_URL', (defined('APP_URL') ? APP_URL : '') . '/upload/profile/');
}

set_exception_handler(function (Throwable $e) {
    error_log('[saveEditUser][UNCAUGHT] ' . $e->getMessage());
    echo json_encode(['statusCode' => 500, 'msg' => 'Fatal error: ' . $e->getMessage()]);
    exit;
});

set_error_handler(function ($severity, $message, $file, $line) {
    error_log("[saveEditUser][PHP ERROR] $message in $file:$line");
    echo json_encode(['statusCode' => 500, 'msg' => "PHP error: $message"]);
    exit;
});

$db = new DbOperation();

$updateResult = [];
$errors       = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $editUserId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

    if ($editUserId <= 0) {
        echo json_encode(['statusCode' => 422, 'msg' => 'Missing or invalid user_id.']);
        exit;
    }
    // print_r($_POST); die();
    $title      = clean($_POST['title']         ?? '');
    $firstName  = clean($_POST['first_name']    ?? '');
    $middleName = clean($_POST['middle_name']   ?? '');
    $lastName   = clean($_POST['last_name']     ?? '');
    $dob        = clean($_POST['date_of_birth'] ?? '');
    $mobile     = clean($_POST['mobile_no']     ?? '');
    $allowedTitles = ['Mr', 'Mrs', 'Miss', 'Ms', 'Dr', 'Prof'];
    if ($title === '' || !in_array($title, $allowedTitles, true)) {
        $errors['title'] = 'Please select a valid title.';
    }

    if ($firstName === '') {
        $errors['first_name'] = 'First name is required.';
    } elseif (mb_strlen($firstName) > 50) {
        $errors['first_name'] = 'First name must be 50 characters or fewer.';
    }

    if ($middleName !== '' && mb_strlen($middleName) > 50) {
        $errors['middle_name'] = 'Middle name must be 50 characters or fewer.';
    }

    if ($lastName === '') {
        $errors['last_name'] = 'Last name is required.';
    } elseif (mb_strlen($lastName) > 50) {
        $errors['last_name'] = 'Last name must be 50 characters or fewer.';
    }

    if ($dob === '') {
        $errors['date_of_birth'] = 'Date of birth is required.';
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $dob);
        if (!$d || $d->format('Y-m-d') !== $dob) {
            $errors['date_of_birth'] = 'Enter a valid date (YYYY-MM-DD).';
        } elseif ($d > new DateTime('-13 years')) {
            $errors['date_of_birth'] = 'You must be at least 13 years old.';
        } elseif ($d < new DateTime('-120 years')) {
            $errors['date_of_birth'] = 'Enter a valid date of birth.';
        }
    }

    if ($mobile === '') {
        $errors['mobile_no'] = 'Mobile number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]{6,20}$/', $mobile)) {
        $errors['mobile_no'] = 'Enter a valid mobile number (digits, spaces, +, -, () only).';
    }
    $existingUser = $db->getUserById($editUserId);
    if (!$existingUser) {
        echo json_encode(['statusCode' => 404, 'msg' => 'User not found.']);
        exit;
    }

    $profileImage  = $existingUser['profile_image'] ?? null; 
    $oldImage      = $profileImage;
    $newImageSaved = false;

    if (empty($errors) && !empty($_FILES['profile_image']['name'])) {
        $file = $_FILES['profile_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['profile_image'] = 'Error uploading file.';
        } else {
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!isset($allowed[$mime])) {
                $errors['profile_image'] = 'Only JPG, PNG, WEBP or GIF images are allowed.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors['profile_image'] = 'Image must be under 2 MB.';
            } else {
                $newName = 'user_' . $editUserId . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];

                if (!is_dir(PROFILE_UPLOAD_DIR)) {
                    mkdir(PROFILE_UPLOAD_DIR, 0775, true);
                }

                if (!move_uploaded_file($file['tmp_name'], PROFILE_UPLOAD_DIR . $newName)) {
                    $errors['profile_image'] = 'Failed to save image.';
                } else {
                    $profileImage  = PROFILE_UPLOAD_URL . $newName;
                    $newImageSaved = true;
                }
            }
        }
    }

    if (!empty($errors)) {
        if ($newImageSaved && file_exists(PROFILE_UPLOAD_DIR . $profileImage)) {
            unlink(PROFILE_UPLOAD_DIR . $profileImage);
        }
        echo json_encode(['statusCode' => 422, 'msg' => 'Please fix the errors below before saving.', 'errors' => $errors]);
        exit;
    }

    $updateResult = $db->updateUserProfile(
        $editUserId,
        $title,
        $firstName,
        $middleName !== '' ? $middleName : null,
        $lastName,
        $dob,
        $mobile,
        $profileImage,
        $editUserId
    );

    if ($newImageSaved && ($updateResult['Flag'] ?? '') === 'U') {
        if ($oldImage && file_exists(PROFILE_UPLOAD_DIR . $oldImage)) {
            unlink(PROFILE_UPLOAD_DIR . $oldImage);
        }
    } elseif ($newImageSaved && file_exists(PROFILE_UPLOAD_DIR . $profileImage)) {
        unlink(PROFILE_UPLOAD_DIR . $profileImage);
    }
    if (sizeof($updateResult) > 0) {
        $flag = $updateResult['Flag'];
        if ($flag === 'U') {
            $data = $updateResult['data'];
            $data['date_of_birth']     = $data['date_of_birth'] ? substr($data['date_of_birth'], 0, 10) : '';
            $data['profile_image_url'] = $data['profile_image'];
            echo json_encode(['statusCode' => 200, 'msg' => 'Profile updated successfully!', 'data' => $data]);
        } elseif ($flag === 'E') {
            echo json_encode([
                'statusCode' => 206,
                'msg'        => 'Please fix the errors below before saving.',
                'errors'     => ['mobile_no' => 'This mobile number is already registered.'],
            ]);
        } elseif ($flag === 'N') {
            echo json_encode(['statusCode' => 404, 'msg' => 'User not found.']);
        }
    } else {
        echo json_encode(['statusCode' => 404, 'msg' => 'Error.. Please try again!']);
    }
} else {
    http_response_code(405);
    echo json_encode(['statusCode' => 405, 'msg' => 'Invalid request method.']);
}