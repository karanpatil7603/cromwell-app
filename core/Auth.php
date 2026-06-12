<?php

require_once __DIR__ . '/DB.php';

class Auth
{
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin(): array
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . APP_URL . '/pages/login.php');
            exit;
        }

        return $_SESSION['user'];
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];

        $_SESSION['user'] = [
            'user_id'    => $user['user_id'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'email'      => $user['email']
        ];

        DB::query(
            "UPDATE user_master SET updated_date = NOW() WHERE user_id = $1",
            [$user['user_id']]
        );
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 3600,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}