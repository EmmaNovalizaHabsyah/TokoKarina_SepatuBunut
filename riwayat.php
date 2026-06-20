<?php
require_once __DIR__ . '/classes/Order.php';

require_customer();

$orderModel = new Order();
$orders = $orderModel->history((int) current_customer()['id_pelanggan']);
$pageTitle = 'Riwayat Pesanan';

require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <span class="eyebrow" style="color: #fdc2b0;"><i class="fa-solid fa-star"></i>Riwayat Pesanan</span>
        <h1 class="section-title" style="color: #ffffff;" mt-3>Pantau transaksi dan status pesanan Anda</h1>
        <p class="section-subtitle mb-4">Semua detail transaksi, metode pembayaran, dan perkembangan pesanan dapat dilihat di halaman ini.</p>

        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="feature-card">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                            <div>
                                <div class="text-secondary small"><?= htmlspecialchars($order['kode_pesanan']) ?></div>
                                <h2 class="h4 mb-0"><?= htmlspecialchars(date('d F Y H:i', strtotime($order['tanggal_pesanan']))) ?></h2>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="timeline-badge status-<?= htmlspecialchars($order['status_pesanan']) ?>"><?= htmlspecialchars(ucfirst($order['status_pesanan'])) ?></span>
                                <span class="timeline-badge status-<?= htmlspecialchars($order['status_pembayaran']) ?>"><?= htmlspecialchars(ucfirst($order['status_pembayaran'])) ?></span>
                            </div>
                        </div>

                        <?php if ($order['status_pembayaran'] === 'menunggu'): ?>
                            <div class="mb-3 p-3 bg-light rounded border">
                                <p class="small text-muted mb-2">Upload bukti transfer di sini:</p>
                                <form action="proses_upload_bukti.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id_pesanan" value="<?= (int)$order['id_pesanan'] ?>">
                                    <div class="input-group input-group-sm">
                                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                                        <button type="submit" class="btn btn-dark">Upload</button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($order['items'] as $item): ?>
                            <div class="d-flex justify-content-between align-items-start border-top pt-3 mb-3">
                                <div>
                                    <div class="fw-semibold"><?= htmlspecialchars($item['nama_produk']) ?></div>
                                    <small class="text-secondary"><?= htmlspecialchars($item['ukuran']) ?> / <?= htmlspecialchars($item['warna']) ?> x <?= (int) $item['jumlah'] ?></small>
                                </div>
                                <strong><?= htmlspecialchars(money((float) $item['subtotal'])) ?></strong>
                            </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between border-top pt-3">
                            <span class="fw-semibold">Total Bayar</span>
                            <span class="price-text"><?= htmlspecialchars(money((float) $order['total'])) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (!$orders): ?>
                <div class="col-12">
                    <div class="feature-card text-center py-5">
                        <h3 class="h4">Belum ada transaksi</h3>
                        <p class="text-secondary mb-0">Pesanan Anda akan muncul di sini setelah checkout berhasil.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>