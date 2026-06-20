<?php
require_once __DIR__ . '/config/app.php';

$auth = new Auth();
$auth->logoutCustomer();
set_flash('success', 'Anda telah logout dari akun pelanggan.');
header('Location: ' . base_url());
exit;
