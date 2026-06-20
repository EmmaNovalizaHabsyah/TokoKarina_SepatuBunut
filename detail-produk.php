<?php
require_once __DIR__ . '/config/app.php';

$productModel = new Product();
$cart = new Cart();
$productId = (int) ($_GET['id'] ?? 0);
$product = $productModel->find($productId);

if (!$product) {
    set_flash('danger', 'Produk tidak ditemukan.');
    header('Location: ' . base_url('produk.php'));
    exit;
}

if (request_method() === 'POST') {
    $size = clean_input($_POST['ukuran'] ?? '');
    $color = clean_input($_POST['warna'] ?? '');
    $quantity = (int) ($_POST['jumlah'] ?? 1);
    $cart->add($product, $quantity, $size, $color);
    set_flash('success', 'Produk berhasil ditambahkan ke keranjang.');
    header('Location: ' . base_url('keranjang.php'));
    exit;
}

$reviews = $productModel->getReviews($productId);
$sizes = array_filter(array_map('trim', explode(',', (string) $product['ukuran_tersedia'])));
$colors = array_filter(array_map('trim', explode(',', (string) $product['warna_tersedia'])));
$pageTitle = 'Detail Produk';

require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <img src="<?= htmlspecialchars($product['gambar']) ?>" alt="<?= htmlspecialchars($product['nama_produk']) ?>" class="detail-image">
            </div>
            <div class="col-lg-6">
                <span class="badge-soft"style="color: #fdc2b0;"><i class="fa-solid fa-star"></i><?= htmlspecialchars($product['nama_kategori'] ?? 'Kategori') ?></span>
                <h1 class="section-title"style="color: #495057" mb-2><?= htmlspecialchars($product['nama_produk']) ?></h1>
                <div class="price-text"style="color: #495057" mb-3><?= htmlspecialchars(money((float) $product['harga'])) ?></div>
                <p class="section-subtitle"style="color: #495057" mb-4><?= htmlspecialchars($product['deskripsi']) ?></p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="option-chip">Stok tersedia: <?= (int) $product['stok'] ?></span>
                    <span class="option-chip">Produk lokal Asahan</span>
                    <span class="option-chip">Siap dikirim</span>
                </div>

                <form method="post" class="form-card">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pilih Ukuran</label>
                            <select name="ukuran" class="form-select" required>
                                <?php foreach ($sizes as $size): ?>
                                    <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pilih Warna</label>
                            <select name="warna" class="form-select" required>
                                <?php foreach ($colors as $color): ?>
                                    <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah</label>
                            <input type="number" min="1" max="<?= (int) $product['stok'] ?>" value="1" name="jumlah" class="form-control" required>
                        </div>
                        <div class="col-md-8 d-grid align-items-end">
                            <button type="submit" class="btn btn-gold btn-lg mt-md-4">Tambah ke Keranjang</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="feature-card">
                    <h2 class="h3 mb-3">Deskripsi Lengkap</h2>
                    <p class="text-secondary mb-0"><?= htmlspecialchars($product['deskripsi']) ?> Produk ini cocok untuk pelanggan yang menginginkan kombinasi tampilan elegan, kenyamanan langkah, dan kebanggaan memakai produk lokal unggulan Kabupaten Asahan.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="feature-card">
                    <h2 class="h4 mb-3">Ulasan Pelanggan</h2>
                    <?php foreach ($reviews as $review): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="fw-semibold"><?= htmlspecialchars($review['nama']) ?></div>
                            <div class="text-warning small mb-2"><?= str_repeat('★', (int) $review['rating']) ?></div>
                            <p class="text-secondary small mb-0"><?= htmlspecialchars($review['komentar']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
