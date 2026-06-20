<?php
require_once __DIR__ . '/config/app.php';

$productModel = new Product();
$featuredProducts = $productModel->getFeatured(4);
$pageTitle = 'Beranda';

require __DIR__ . '/templates/header.php';
?>
<section class="hero-section" style="padding-top: 20px;">
    <div class="container">
        <div class="hero-card" style="background-color: transparent !important; border: none; padding: 20px 0;">
            <div class="row g-0 align-items-center">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <span class="eyebrow" style="color: #fdc2b0;"><i class="fa-solid fa-star"></i> Produk kulit lokal premium</span>
                        <h1 class="hero-title" style="color: #373c42 !important;">Langkah elegan dari sentra Sepatu Bunut Kabupaten Asahan.</h1>
                        <p class="hero-copy" style="color: #495057 !important;">Belanja sepatu formal, kasual, loafer, dan sandal kulit dengan tampilan modern, harga kompetitif, serta kualitas yang mendukung pengrajin lokal.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="<?= htmlspecialchars(base_url('produk.php')) ?>" class="btn hero-cta rounded-pill px-4 py-3">Beli Sekarang</a>
                            <a href="<?= htmlspecialchars(base_url('tentang.php')) ?>" class="btn btn-outline-dark rounded-pill px-4 py-3">Tentang Kami</a>
                        </div>
                        <div class="hero-stats" style="margin-top: 30px;">
                            <div class="hero-stat">
                                <small class="text-uppercase d-block mb-2" style="color: #6c757d;">Produk Pilihan</small>
                                <strong class="fs-4" style="color: #212529;">+25 Model</strong>
                            </div>
                            <div class="hero-stat">
                                <small class="text-uppercase d-block mb-2" style="color: #6c757d;">Dukungan Lokal</small>
                                <strong class="fs-4" style="color: #212529;">Pengrajin Asahan</strong>
                            </div>
                            <div class="hero-stat">
                                <small class="text-uppercase d-block mb-2" style="color: #6c757d;">Pesanan</small>
                                <strong class="fs-4" style="color: #212529;">Cepat & Aman</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-image-wrap">
                        <img class="hero-image" src="<?= htmlspecialchars(generated_image_url('luxury handcrafted leather shoes displayed in a sophisticated Indonesian boutique, warm brown gold lighting, elegant editorial e-commerce hero, realistic', 'portrait_16_9')) ?>" alt="Banner Sepatu Bunut">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-medal"></i></span>
                    <h3 class="h4">Kualitas Terjaga</h3>
                    <p class="mb-0 text-secondary">Bahan pilihan dan detail jahitan rapi untuk menghadirkan kenyamanan dan durabilitas yang konsisten.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-people-group"></i></span>
                    <h3 class="h4">Karya Pengrajin Lokal</h3>
                    <p class="mb-0 text-secondary">Setiap produk membawa identitas sentra Sepatu Bunut sebagai bagian dari ekonomi kreatif Asahan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-truck-fast"></i></span>
                    <h3 class="h4">Belanja Praktis</h3>
                    <p class="mb-0 text-secondary">Proses pilih produk, keranjang, checkout, hingga riwayat pesanan dibuat sederhana untuk pelanggan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <h2 class="section-title">Produk Unggulan</h2>
                <p class="section-subtitle mb-0">Pilihan terbaik untuk penampilan formal, kasual, dan gaya harian yang tetap berkelas.</p>
            </div>
            <a href="<?= htmlspecialchars(base_url('produk.php')) ?>" class="btn btn-dark rounded-pill px-4">Lihat Semua Produk</a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="product-card h-100">
                        <img src="<?= htmlspecialchars($product['gambar']) ?>" alt="<?= htmlspecialchars($product['nama_produk']) ?>" class="product-image">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge-soft"><?= htmlspecialchars($product['nama_kategori'] ?? 'Kategori') ?></span>
                                <span class="badge-soft">Stok <?= (int) $product['stok'] ?></span>
                            </div>
                            <h3 class="h5"><?= htmlspecialchars($product['nama_produk']) ?></h3>
                            <p class="text-secondary small"><?= htmlspecialchars(mb_strimwidth($product['deskripsi'], 0, 90, '...')) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <span class="price-text"><?= htmlspecialchars(money((float) $product['harga'])) ?></span>
                                <a href="<?= htmlspecialchars(base_url('detail-produk.php?id=' . (int) $product['id_produk'])) ?>" class="btn btn-outline-dark rounded-pill">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <img src="<?= htmlspecialchars(generated_image_url('Indonesian artisan crafting leather shoes by hand in a workshop, warm brown tones, authentic craftsmanship, documentary style realistic photo', 'landscape_4_3')) ?>" alt="Pengrajin Sepatu Bunut" class="detail-image">
            </div>
            <div class="col-lg-6">
                <span class="eyebrow text-dark bg-warning-subtle">Cerita di balik merek</span>
                <h2 class="section-title mt-3">Tradisi lokal yang dikemas untuk pasar modern.</h2>
                <p class="section-subtitle">Sepatu Bunut lahir dari ketekunan pengrajin lokal yang menjaga karakter bahan, kenyamanan pakai, dan tampilan elegan untuk berbagai kebutuhan pelanggan masa kini.</p>
                <div class="row g-3 mt-1">
                    <div class="col-sm-6">
                        <div class="info-card h-100">
                            <span class="info-icon mb-3"><i class="fa-solid fa-gem"></i></span>
                            <h3 class="h5">Desain Berkelas</h3>
                            <p class="text-secondary mb-0">Siluet modern yang tetap menonjolkan identitas sepatu lokal berkualitas.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-card h-100">
                            <span class="info-icon mb-3"><i class="fa-solid fa-hand-holding-heart"></i></span>
                            <h3 class="h5">Mendukung UMKM</h3>
                            <p class="text-secondary mb-0">Setiap transaksi ikut memperkuat promosi dan penjualan pengrajin daerah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block pb-5">
    <div class="container">
        <div class="feature-card text-center p-5">
            <span class="eyebrow text-dark bg-warning-subtle">Mulai Belanja</span>
            <h2 class="section-title mt-3">Temukan sepatu yang pas untuk gaya dan aktivitas Anda.</h2>
            <p class="section-subtitle mx-auto mb-4">Jelajahi katalog lengkap, pilih ukuran dan warna yang tersedia, lalu checkout dengan proses yang cepat dan mudah.</p>
            <a href="<?= htmlspecialchars(base_url('produk.php')) ?>" class="btn btn-gold rounded-pill px-5 py-3">Belanja Sekarang</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>