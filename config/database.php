<?php
// config/database.php — PostgreSQL connection settings

define('DB_HOST',   'localhost');
define('DB_PORT',   '5432');
define('DB_NAME',   'cromwell_db');
define('DB_USER',   'postgres');
define('DB_PASS',   'manager');

define('APP_NAME',  'cromwell_php');
define('APP_URL',   'http://localhost/php-auth');
define('UPLOAD_DIR', __DIR__ . '/../assets/img/avatars/');
define('AVATAR_URL',  APP_URL . '/assets/img/avatars/');

date_default_timezone_set('UTC');
session_name('php_auth_sess');
session_start();