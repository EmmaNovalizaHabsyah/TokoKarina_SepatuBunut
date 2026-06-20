<?php
require_once __DIR__ . '/config/app.php';

$cart = new Cart();

if (request_method() === 'POST') {
    $action = clean_input($_POST['action'] ?? '');
    if (isset($_POST['remove_key'])) {
        $cart->remove((string) $_POST['remove_key']);
        set_flash('success', 'Produk dihapus dari keranjang.');
    } elseif ($action === 'update') {
        $cart->update($_POST['jumlah'] ?? []);
        set_flash('success', 'Keranjang berhasil diperbarui.');
    }
    header('Location: ' . base_url('keranjang.php'));
    exit;
}

$items = $cart->items();
$subtotal = $cart->subtotal();
$pageTitle = 'Keranjang Belanja';

require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow text-dark bg-warning-subtle">Keranjang Belanja</span>
                <h1 class="section-title" style="color: #ffffff;" mt-3>Ringkasan produk pilihan Anda</h1>
            </div>
            <a href="<?= htmlspecialchars(base_url('produk.php')) ?>" class="btn btn-outline-dark rounded-pill px-4">Tambah Produk</a>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="table-card p-4">
                    <?php if ($items): ?>
                        <form method="post">
                            <input type="hidden" name="action" value="update">
                            <div class="table-responsive">
                                <table class="table table-modern align-middle">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Varian</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" style="width:72px;height:72px;object-fit:cover;border-radius:18px;">
                                                        <div>
                                                            <div class="fw-semibold"><?= htmlspecialchars($item['nama_produk']) ?></div>
                                                            <small class="text-secondary">Produk asli Sepatu Bunut</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-secondary small">
                                                    Ukuran <?= htmlspecialchars($item['ukuran']) ?><br>
                                                    Warna <?= htmlspecialchars($item['warna']) ?>
                                                </td>
                                                <td><?= htmlspecialchars(money((float) $item['harga'])) ?></td>
                                                <td style="width: 120px;">
                                                    <input type="number" min="1" class="form-control" name="jumlah[<?= htmlspecialchars($key) ?>]" value="<?= (int) $item['jumlah'] ?>">
                                                </td>
                                                <td class="fw-semibold"><?= htmlspecialchars(money((float) $item['harga'] * (int) $item['jumlah'])) ?></td>
                                                <td>
                                                    <button type="submit" name="remove_key" value="<?= htmlspecialchars($key) ?>" class="btn btn-sm btn-outline-danger rounded-pill">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <button type="submit" class="btn btn-dark rounded-pill px-4">Perbarui Keranjang</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <h3 class="h4">Keranjang masih kosong</h3>
                            <p class="text-secondary">Tambahkan produk terlebih dahulu untuk melanjutkan checkout.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="summary-box">
                    <h2 class="h4 mb-4">Total Belanja</h2>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <strong><?= htmlspecialchars(money($subtotal)) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-secondary">Ongkir</span>
                        <strong><?= htmlspecialchars(money($items ? 20000 : 0)) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                        <span class="fw-semibold">Total</span>
                        <span class="price-text"><?= htmlspecialchars(money($subtotal + ($items ? 20000 : 0))) ?></span>
                    </div>
                    <a href="<?= htmlspecialchars(base_url('checkout.php')) ?>" class="btn btn-gold w-100 rounded-pill py-3 <?= $items ? '' : 'disabled' ?>">Lanjut Checkout</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
