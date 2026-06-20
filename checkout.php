<?php
require_once __DIR__ . '/config/app.php';

require_customer();

$cart = new Cart();
$orderModel = new Order();
$items = $cart->items();

if (!$items) {
    set_flash('warning', 'Keranjang masih kosong.');
    header('Location: ' . base_url('produk.php'));
    exit;
}

if (request_method() === 'POST') {
    $payload = [
        'alamat_pengiriman' => clean_input($_POST['alamat_pengiriman'] ?? ''),
        'telepon' => clean_input($_POST['telepon'] ?? ''),
        'metode_pembayaran' => clean_input($_POST['metode_pembayaran'] ?? ''),
    ];

    // 1. Proses Checkout dan simpan pesanan
    $kode = $orderModel->checkout((int) current_customer()['id_pelanggan'], $payload, $items, $cart->subtotal());
    
    // 2. Tambahan: Proses pengurangan stok untuk setiap item
    if ($kode) {
        foreach ($items as $item) {
            if (isset($item['id_produk'])) {
                $orderModel->kurangiStok((int)$item['id_produk'], (int)$item['jumlah']);
            }
        }
    }

    $cart->clear();
    set_flash('success', 'Checkout berhasil. Kode pesanan Anda: ' . $kode);
    header('Location: ' . base_url('riwayat.php'));
    exit;
}

$pageTitle = 'Checkout';
require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="form-card">
                    <h1 class="section-title mb-3">Checkout Pesanan</h1>
                    <p class="section-subtitle mb-4">Lengkapi data pelanggan, alamat pengiriman, dan metode pembayaran untuk menyelesaikan transaksi.</p>
                    <form method="post" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars(current_customer()['nama']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars(current_customer()['email']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars(current_customer()['telepon'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="COD">COD</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="5" required><?= htmlspecialchars(current_customer()['alamat'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-gold btn-lg">Konfirmasi Checkout</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="summary-box">
                    <h2 class="h4 mb-4">Ringkasan Pesanan</h2>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between gap-3 mb-3">
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($item['nama_produk']) ?></div>
                                <small class="text-secondary"><?= htmlspecialchars($item['ukuran']) ?> / <?= htmlspecialchars($item['warna']) ?> x <?= (int) $item['jumlah'] ?></small>
                            </div>
                            <strong><?= htmlspecialchars(money((float) $item['harga'] * (int) $item['jumlah'])) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <strong><?= htmlspecialchars(money($cart->subtotal())) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Ongkir</span>
                        <strong><?= htmlspecialchars(money(20000)) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-3">
                        <span class="fw-semibold">Total Bayar</span>
                        <span class="price-text"><?= htmlspecialchars(money($cart->subtotal() + 20000)) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
