<?php $config = site_config(); ?>
<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="footer-title">Sepatu Bunut Asahan</h5>
                <p class="footer-text mb-3">Produk sepatu lokal dengan tampilan modern, kualitas rapi, dan sentuhan pengrajin Kabupaten Asahan.</p>
                <div class="d-flex gap-3 fs-5">
                    <a href="#" class="footer-social"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="footer-social"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://wa.me/qr/SGXXQUTWTECHB1" class="footer-social"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="footer-title">Informasi Toko</h5>
                <ul class="list-unstyled footer-list">
                    <li><i class="fa-solid fa-location-dot me-2"></i>Jl. Sentra Kerajinan Bunut, Kisaran Timur, Asahan</li>
                    <li><i class="fa-solid fa-phone me-2"></i>0853-7111-1515</li>
                    <li><i class="fa-solid fa-envelope me-2"></i>halo@sepatubunutasahan.id</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5 class="footer-title">Navigasi Cepat</h5>
                <ul class="list-unstyled footer-list">
                    <li><a href="<?= htmlspecialchars(base_url()) ?>">Beranda</a></li>
                    <li><a href="<?= htmlspecialchars(base_url('produk.php')) ?>">Semua Produk</a></li>
                    <li><a href="<?= htmlspecialchars(base_url('tentang.php')) ?>">Tentang Kami</a></li>
                    <li><a href="<?= htmlspecialchars(base_url('admin/login.php')) ?>">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> Sepatu Bunut Asahan. Semua hak dilindungi.</span>
            <span>Dirancang untuk promosi dan penjualan produk lokal Kabupaten Asahan.</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= htmlspecialchars(asset_url('js/app.js')) ?>"></script>
</body>
</html>