<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

set_exception_handler(function (Throwable $e) {
    header('Content-Type: application/json; charset=utf-8');
    error_log('[saveRegisterUser][UNCAUGHT] ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Fatal error: ' . $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
    ]);
    exit;
});

set_error_handler(function ($severity, $message, $file, $line) {
    header('Content-Type: application/json; charset=utf-8');
    error_log("[saveRegisterUser][PHP ERROR] $message in $file:$line");
    echo json_encode([
        'success' => false,
        'message' => "PHP error: $message",
        'file'    => $file,
        'line'    => $line,
    ]);
    exit;
});
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/DB.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', true);
}

if (!defined('PROFILE_UPLOAD_DIR')) {
    define('PROFILE_UPLOAD_DIR', ROOT . '/upload/profile/');
}
if (!defined('PROFILE_UPLOAD_URL')) {
    define('PROFILE_UPLOAD_URL', (defined('APP_URL') ? APP_URL : '') . '/upload/profile/');
}

header('Content-Type: application/json; charset=utf-8');

function respond(array $data): void
{
    echo json_encode($data);
    exit;
}

function respondSuccess(string $message, array $extra = []): void
{
    respond(array_merge(['success' => true, 'message' => $message], $extra));
}

function respondError(string $message, array $extra = []): void
{
    respond(array_merge(['success' => false, 'message' => $message], $extra));
}

function respondFieldErrors(array $errors): void
{
    respond(['success' => false, 'errors' => $errors]);
}

try {
    DB::get();
} catch (\Throwable $e) {
    error_log('[saveRegisterUser][DB CONNECT] ' . $e->getMessage());
    respondError('Database connection failed: ' . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respondError('Invalid request method.');
}

if (isset($_GET['debug_post'])) {
    respond([
        'success'       => false,
        'message'       => 'DEBUG: raw $_POST dump',
        '_debug_post'   => $_POST,
        '_debug_files'  => array_map(
            fn($f) => ['name' => $f['name'], 'type' => $f['type'], 'size' => $f['size'], 'error' => $f['error']],
            $_FILES
        ),
        '_content_type' => $_SERVER['CONTENT_TYPE'] ?? null,
    ]);
}

$title       = clean($_POST['title']           ?? '');
$firstName   = clean($_POST['first_name']      ?? '');
$middleName  = clean($_POST['middle_name']     ?? '');
$lastName    = clean($_POST['last_name']       ?? '');
$email       = strtolower(trim($_POST['email'] ?? ''));
$password    = (string)($_POST['password']         ?? '');
$passwordCfm = (string)($_POST['password_confirm'] ?? '');
$dob         = clean($_POST['date_of_birth']   ?? '');
$mobile      = clean($_POST['mobile_no']       ?? '');

$errors = [];

$allowedTitles  = ['Mr', 'Mrs', 'Miss', 'Ms', 'Dr', 'Prof'];
$nameRegex      = '/^[A-Za-z]+$/';
$mobileRegex    = '/^[6-9][0-9]{9}$/';
$passwordMinLen = 14;

if ($title === '' || !in_array($title, $allowedTitles, true)) {
    $errors['title'] = 'Please select a valid title.';
}

if ($firstName === '') {
    $errors['first_name'] = 'First name is required.';
} elseif (mb_strlen($firstName) > 50) {
    $errors['first_name'] = 'First name must be 50 characters or fewer.';
} elseif (!preg_match($nameRegex, $firstName)) {
    $errors['first_name'] = 'Only letters are allowed (no spaces, numbers, or symbols).';
}

if ($middleName !== '') {
    if (mb_strlen($middleName) > 50) {
        $errors['middle_name'] = 'Middle name must be 50 characters or fewer.';
    } elseif (!preg_match($nameRegex, $middleName)) {
        $errors['middle_name'] = 'Only letters are allowed (no spaces, numbers, or symbols).';
    }
}

if ($lastName === '') {
    $errors['last_name'] = 'Last name is required.';
} elseif (mb_strlen($lastName) > 50) {
    $errors['last_name'] = 'Last name must be 50 characters or fewer.';
} elseif (!preg_match($nameRegex, $lastName)) {
    $errors['last_name'] = 'Only letters are allowed (no spaces, numbers, or symbols).';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
    $errors['email'] = 'Enter a valid email address.';
}


if ($password !== $passwordCfm) {
    $errors['password_confirm'] = 'Passwords do not match.';
}

if ($dob === '') {
    $errors['date_of_birth'] = 'Date of birth is required.';
} else {
    $d = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$d || $d->format('Y-m-d') !== $dob) {
        $errors['date_of_birth'] = 'Enter a valid date (YYYY-MM-DD).';
    } elseif ($d > new DateTime('-13 years')) {
        $errors['date_of_birth'] = 'You must be at least 13 years old to register.';
    } elseif ($d < new DateTime('-120 years')) {
        $errors['date_of_birth'] = 'Enter a valid date of birth.';
    }
}

if ($mobile === '') {
    $errors['mobile_no'] = 'Mobile number is required.';
} elseif (!preg_match($mobileRegex, $mobile)) {
    $errors['mobile_no'] = 'Enter a valid 10-digit mobile number starting with 6-9.';
}

if (!isset($errors['email'])) {
    $existing = DB::row('SELECT user_id FROM user_master WHERE LOWER(email) = LOWER($1)', [$email]);
    if ($existing) {
        $errors['email'] = 'This email is already registered.';
    }
}

if (!isset($errors['mobile_no'])) {
    $existing = DB::row('SELECT user_id FROM user_master WHERE mobile_no = $1', [$mobile]);
    if ($existing) {
        $errors['mobile_no'] = 'This mobile number is already registered.';
    }
}

$profileImage = null;

if (empty($errors) && !empty($_FILES['profile_image']['name'])) {
    $file = $_FILES['profile_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['profile_image'] = 'Error uploading file.';
    } else {
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset($allowedTypes[$mime])) {
            $errors['profile_image'] = 'Only JPG, PNG, WEBP or GIF images are allowed.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors['profile_image'] = 'Image must be under 2 MB.';
        } else {
            $ext          = $allowedTypes[$mime];
            $profileImage = 'user_new_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

            if (!is_dir(PROFILE_UPLOAD_DIR)) {
                mkdir(PROFILE_UPLOAD_DIR, 0775, true);
            }

            if (!move_uploaded_file($file['tmp_name'], PROFILE_UPLOAD_DIR . $profileImage)) {
                $errors['profile_image'] = 'Failed to upload image.';
                $profileImage = null;
            }
        }
    }
}

if (!empty($errors)) {
    if ($profileImage && file_exists(PROFILE_UPLOAD_DIR . $profileImage)) {
        unlink(PROFILE_UPLOAD_DIR . $profileImage);
    }
    respondFieldErrors($errors);
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

try {
    DB::query(
        "INSERT INTO user_master (
            title,
            first_name,
            middle_name,
            last_name,
            email,
            password,
            profile_image,
            date_of_birth,
            mobile_no,
            is_active,
            added_by
        ) VALUES (
            :title,
            :first_name,
            :middle_name,
            :last_name,
            :email,
            :password,
            :profile_image,
            :date_of_birth,
            :mobile_no,
            :is_active,
            :added_by
        )",
        [
            ':title'         => $title,
            ':first_name'    => $firstName,
            ':middle_name'   => $middleName ?: null,
            ':last_name'     => $lastName,
            ':email'         => $email,
            ':password'      => $hashedPassword,
            ':profile_image' => $profileImage,
            ':date_of_birth' => $dob,
            ':mobile_no'     => $mobile,
            ':is_active'     => true,
            ':added_by'      => 1
        ]
    );

    $newUser = DB::row('SELECT user_id FROM user_master WHERE email = $1', [$email]);
    if ($profileImage && $newUser) {
        $renamed = 'user_' . $newUser['user_id'] . '_' . substr($profileImage, strlen('user_new_'));
        if (rename(PROFILE_UPLOAD_DIR . $profileImage, PROFILE_UPLOAD_DIR . $renamed)) {
            DB::query(
                'UPDATE user_master SET profile_image = :profile_image WHERE user_id = :user_id',
                ['profile_image' => $renamed, 'user_id' => $newUser['user_id']]
            );
            $profileImage = $renamed;
        }
    }

    respondSuccess(
        'Account created successfully! You can now sign in.',
        [
            'redirect'          => APP_URL . '/pages/login.php',
            'profile_image_url' => $profileImage ? PROFILE_UPLOAD_URL . $profileImage : null,
        ]
    );

} catch (\Throwable $e) {

    if ($profileImage && file_exists(PROFILE_UPLOAD_DIR . $profileImage)) {
        unlink(PROFILE_UPLOAD_DIR . $profileImage);
    }

    error_log('[saveRegisterUser][INSERT] ' . get_class($e) . ' ' . ($e->getCode() ?: '') . ' - ' . $e->getMessage());

    if ($e instanceof \PDOException && $e->getCode() === '23505') {
        $msg = $e->getMessage();
        if (stripos($msg, 'email') !== false) {
            respondFieldErrors(['email' => 'This email is already registered.']);
        } elseif (stripos($msg, 'mobile') !== false) {
            respondFieldErrors(['mobile_no' => 'This mobile number is already registered.']);
        }
        respondError('This account could not be created (duplicate data).');
    }

    if (APP_DEBUG) {
        respondError(get_class($e) . ': ' . $e->getMessage(), [
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
    }

    respondError('Something went wrong. Please try again.');
}