<?php
define('APP_NAME','EgyFlix');
define('BASE_URL',''); // Example: https://example.com/egyflix
define('DB_HOST','localhost');
define('DB_NAME','egyflix');
define('DB_USER','YOUR_DB_USER');
define('DB_PASS','YOUR_DB_PASSWORD');
define('UPLOAD_DIR', __DIR__.'/../uploads/');
define('UPLOAD_URL','uploads/');
date_default_timezone_set('Africa/Algiers');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
