<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

// Otomatis tandai semua pesanan baru sebagai "sudah dibaca" saat admin membuka halaman ini
$db = DatabaseConnection::getConnection();
if ($db) {
    $db->query("UPDATE pesanan SET is_read = 1 WHERE is_read = 0");
}

$orderModel = new Order();
if (request_method() === 'POST') {
    $orderModel->updateStatus(
        (int) ($_POST['id_pesanan'] ?? 0),
        clean_input($_POST['status_pesanan'] ?? 'baru'),
        clean_input($_POST['status_pembayaran'] ?? 'menunggu')
    );
    set_flash('success', 'Status pesanan berhasil diperbarui.');
    header('Location: ' . base_url('admin/pesanan.php'));
    exit;
}

$orders = $orderModel->all();
$pageTitle = 'Manajemen Pesanan';
require __DIR__ . '/../templates/admin-header.php';
?>

<style>
    .table-modern td { padding: 16px 12px !important; }
    .status-select { font-size: 0.8rem; margin-bottom: 5px; }
    .detail-list { font-size: 0.85rem; color: #666; }
</style>

<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table table-modern table-striped align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th style="min-width: 200px;">Detail Barang</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <?php $items = $orderModel->getDetailByOrder((int)$order['id_pesanan']); ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($order['kode_pesanan']) ?></td>
                        <td><?= htmlspecialchars($order['nama'] ?? '-') ?></td>
                        <td>
                            <ul class="list-unstyled mb-0 detail-list">
                                <?php foreach ($items as $item): ?>
                                    <li>• <?= htmlspecialchars($item['nama_produk']) ?> (<?= htmlspecialchars($item['ukuran']) ?>, <?= htmlspecialchars($item['warna']) ?>) x <?= (int)$item['jumlah'] ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars(money((float) $order['total'])) ?></td>
                        <td>
                            <?php if (!empty($order['bukti_bayar'])): ?>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-src="<?= base_url('assets/uploads/' . $order['bukti_bayar']) ?>">Lihat</button>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                        <td>
                            <div class="mb-1"><span class="badge bg-light text-dark border"><?= htmlspecialchars(ucfirst($order['status_pesanan'])) ?></span></div>
                            <div><span class="badge bg-light text-dark border"><?= htmlspecialchars(ucfirst($order['status_pembayaran'])) ?></span></div>
                        </td>
                        <td>
                            <form method="post" class="d-flex flex-column">
                                <input type="hidden" name="id_pesanan" value="<?= (int) $order['id_pesanan'] ?>">
                                <select name="status_pesanan" class="form-select form-select-sm status-select">
                                    <?php foreach (['baru', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status): ?>
                                        <option value="<?= $status ?>" <?= selected($status, $order['status_pesanan']) ?>><?= ucfirst($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select name="status_pembayaran" class="form-select form-select-sm status-select">
                                    <?php foreach (['menunggu', 'dibayar', 'diverifikasi', 'ditolak'] as $status): ?>
                                        <option value="<?= $status ?>" <?= selected($status, $order['status_pembayaran']) ?>><?= ucfirst($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-dark">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body text-center"><img src="" id="modalImage" class="img-fluid"></div></div></div>
</div>

<script>
const imageModal = document.getElementById('imageModal');
imageModal.addEventListener('show.bs.modal', function (event) {
  document.getElementById('modalImage').src = event.relatedTarget.getAttribute('data-bs-src');
});
</script>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>