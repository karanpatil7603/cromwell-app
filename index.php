<?php
define('ROOT', __DIR__);
require ROOT . '/config/database.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

if (Auth::isLoggedIn()) {
    redirect(APP_URL . '/pages/dashboard.php');
} else {
    redirect(APP_URL . '/pages/login.php');
}
