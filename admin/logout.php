<?php
require_once __DIR__ . '/../config/app.php';

$auth = new Auth();
$auth->logoutAdmin();
set_flash('success', 'Logout admin berhasil.');
header('Location: ' . base_url('admin/login.php'));
exit;
