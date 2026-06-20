<?php $customer = current_customer(); ?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top main-navbar">
    <div class="container py-2">
        <a class="navbar-brand d-flex align-items-center gap-3" href="<?= htmlspecialchars(base_url()) ?>">
            <span class="brand-mark"><i class="fa-solid fa-shoe-prints"></i></span>
            <span>
                <span class="d-block brand-title">Sepatu Bunut</span>
                <small class="text-uppercase brand-subtitle">Kabupaten Asahan</small>
            </span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="mainMenu">
            <div class="offcanvas-header border-bottom border-secondary-subtle">
                <h5 class="offcanvas-title">Menu Utama</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body align-items-lg-center">
                <ul class="navbar-nav ms-lg-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link <?= active_menu('index.php') ?: ((basename($_SERVER['SCRIPT_NAME']) === 'index.php' || basename($_SERVER['SCRIPT_NAME']) === '') ? 'active' : '') ?>" href="<?= htmlspecialchars(base_url()) ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_menu('tentang.php') ?>" href="<?= htmlspecialchars(base_url('tentang.php')) ?>">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_menu('produk.php') ?>" href="<?= htmlspecialchars(base_url('produk.php')) ?>">Produk</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_menu('riwayat.php') ?>" href="<?= htmlspecialchars(base_url('riwayat.php')) ?>">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_menu('kontak.php') ?>" href="<?= htmlspecialchars(base_url('kontak.php')) ?>">Kontak</a></li>
                </ul>
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 ms-lg-4 mt-4 mt-lg-0">
                    <a class="btn cart-button position-relative" href="<?= htmlspecialchars(base_url('keranjang.php')) ?>">
                        <i class="fa-solid fa-bag-shopping me-2"></i>Keranjang
                        <span id="cart-badge" class="cart-counter"><?= $cartCount ?></span>
                    </a>
                    <?php if ($customer): ?>
                        <div class="text-lg-end small text-light-emphasis">
                            <span class="d-block" style="color: #c5a059; font-weight: 600;">Halo, <?= htmlspecialchars($customer['nama']) ?></span>
                            <a class="text-decoration-none text-warning" href="<?= htmlspecialchars(base_url('logout.php')) ?>">Logout</a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-light rounded-pill px-4" href="<?= htmlspecialchars(base_url('login.php')) ?>">Login</a>
                            <a class="btn btn-gold rounded-pill px-4" href="<?= htmlspecialchars(base_url('register.php')) ?>">Daftar</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>