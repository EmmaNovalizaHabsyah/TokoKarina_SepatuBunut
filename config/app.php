<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'Sistem E-Commerce Sepatu Bunut Berbasis Web untuk Mendukung Promosi dan Penjualan Produk Sepatu Bunut di Kabupaten Asahan');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'sepatu_bunut');
define('DB_USER', 'root');
define('DB_PASS', '');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Cart.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Report.php';

initialize_demo_store();
