<?php
// pages/logout.php
define('ROOT', __DIR__ . '/..');
require ROOT . '/config/database.php';
require ROOT . '/core/Auth.php';
require ROOT . '/core/helpers.php';

Auth::logout();
flash('success', 'You have been signed out successfully.');
redirect(APP_URL . '/pages/login.php');
