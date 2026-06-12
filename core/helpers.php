<?php
// core/helpers.php — Small reusable utility functions

// Escape HTML output safely
function h(mixed $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// Flash message: set or get+clear
function flash(string $key, string $msg = ''): string
{
    if ($msg) {
        $_SESSION['flash'][$key] = $msg;
        return '';
    }
    $val = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $val;
}

// Redirect
function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

// Sanitise plain text input
function clean(string $v): string
{
    return trim(strip_tags($v));
}

// Build initials from a name
function initials(string $name): string
{
    $parts = explode(' ', trim($name));
    $out   = strtoupper(substr($parts[0], 0, 1));
    if (isset($parts[1])) $out .= strtoupper(substr($parts[1], 0, 1));
    return $out;
}

// Avatar: return <img> or initials div
function avatarTag(array $user, string $size = 'md'): string
{
    $dims = ['sm' => '32px', 'md' => '48px', 'lg' => '80px', 'xl' => '110px'];
    $px   = $dims[$size] ?? '48px';
    $ini  = initials($user['forenames'] . ' ' . $user['surname']);

    if (!empty($user['avatar'])) {
        return '<img src="' . AVATAR_URL . h($user['avatar'])
             . '" alt="' . h($ini) . '" class="ua-avatar-img"'
             . ' style="width:' . $px . ';height:' . $px . ';border-radius:50%;object-fit:cover;">';
    }
    return '<div class="ua-initials" style="width:' . $px . ';height:' . $px . ';font-size:calc(' . $px . ' * .38);">'
         . h($ini) . '</div>';
}

// Format date nicely
function niceDate(?string $d): string
{
    if (!$d) return '—';
    return date('d M Y', strtotime($d));
}

// Format datetime
function niceDatetime(?string $d): string
{
    if (!$d) return '—';
    return date('d M Y, g:i A', strtotime($d));
}

function requireLoginApi(): array
{
    $user = Auth::user();

    if (empty($user) || empty($user['user_id'])) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(401);
        echo json_encode([
            'statusCode' => 401,
            'msg'        => 'Session expired. Please log in again.',
        ]);
        exit;
    }

    return $user;
}
