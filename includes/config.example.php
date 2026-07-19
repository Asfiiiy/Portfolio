<?php
declare(strict_types=1);
define('DB_HOST', 'localhost');
define('DB_NAME', 'syeda_portfolio');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');
define('SITE_URL', 'https://atiqa.tech');
date_default_timezone_set('Asia/Karachi');
define('APP_DEBUG', false);
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}
