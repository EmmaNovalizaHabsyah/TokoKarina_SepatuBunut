<?php
$flash = pull_flash();
$pageTitle = $pageTitle ?? 'Dashboard Admin';
$admin = current_admin();

// Menghitung pesanan baru untuk notifikasi
$orderModel = new Order();
$unreadCount = $orderModel->countUnreadOrders();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Admin Sepatu Bunut</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="<?= htmlspecialchars(base_url('admin/index.php')) ?>" class="admin-brand text-decoration-none">
            <span class="brand-mark"><i class="fa-solid fa-crown"></i></span>
            <span>
                <strong class="d-block">Admin Sepatu Bunut</strong>
                <small>Panel Manajemen</small>
            </span>
        </a>
        <nav class="nav flex-column gap-2 mt-4">
            <a class="admin-nav-link <?= active_menu('index.php') ?>" href="<?= htmlspecialchars(base_url('admin/index.php')) ?>"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a>
            <a class="admin-nav-link <?= active_menu('produk.php') ?>" href="<?= htmlspecialchars(base_url('admin/produk.php')) ?>"><i class="fa-solid fa-box-open"></i><span>Produk</span></a>
            <a class="admin-nav-link <?= active_menu('kategori.php') ?>" href="<?= htmlspecialchars(base_url('admin/kategori.php')) ?>"><i class="fa-solid fa-layer-group"></i><span>Kategori</span></a>
            <a class="admin-nav-link <?= active_menu('pelanggan.php') ?>" href="<?= htmlspecialchars(base_url('admin/pelanggan.php')) ?>"><i class="fa-solid fa-users"></i><span>Pelanggan</span></a>
            <a class="admin-nav-link <?= active_menu('pesanan.php') ?>" href="<?= htmlspecialchars(base_url('admin/pesanan.php')) ?>">
                <i class="fa-solid fa-receipt"></i>
                <span>Pesanan 
                    <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-danger ms-1"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </span>
            </a>
            <a class="admin-nav-link <?= active_menu('pesan.php') ?>" href="<?= htmlspecialchars(base_url('admin/pesan.php')) ?>"><i class="fa-solid fa-envelope"></i><span>Pesan Pelanggan</span></a>            
            <a class="admin-nav-link <?= active_menu('laporan.php') ?>" href="<?= htmlspecialchars(base_url('admin/laporan.php')) ?>"><i class="fa-solid fa-file-pdf"></i><span>Laporan</span></a>
        </nav>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title mb-1"><?= htmlspecialchars($pageTitle) ?></h1>
                <p class="text-muted mb-0">Kelola sistem penjualan Sepatu Bunut dengan dashboard yang ringkas.</p>
            </div>
            <div class="text-end">
                <div class="fw-semibold"><?= htmlspecialchars($admin['nama'] ?? 'Admin') ?></div>
                <a class="text-decoration-none text-danger" href="<?= htmlspecialchars(base_url('admin/logout.php')) ?>">Logout</a>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>