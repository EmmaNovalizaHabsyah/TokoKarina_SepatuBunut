<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

$orderModel = new Order();
$report = new Report();

// Ambil nilai periode dari URL, jika kosong default ke 'bulanan'
$period = clean_input($_GET['period'] ?? 'bulanan');

// Proses data untuk tabel
$orders = $orderModel->reportByPeriod($period);

// Proses Export PDF (Ini harus diletakkan SEBELUM output header HTML)
// Ganti bagian ini di laporan.php
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    // Kita panggil ulang model untuk memastikan data benar-benar fresh
    $dataToExport = $orderModel->reportByPeriod($period); 
    $report->streamPdf('Laporan Penjualan Sepatu Bunut - ' . ucfirst($period), $dataToExport);
    exit;
}

$total = 0;
foreach ($orders as $order) {
    $total += (float) $order['total'];
}

$pageTitle = 'Laporan Penjualan';
require __DIR__ . '/../templates/admin-header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="form-card">
            <h2 class="h4 mb-4">Filter Laporan</h2>
            <form method="get" class="row g-3">
                <div class="col-12">
                    <label class="form-label">Periode</label>
                    <select name="period" class="form-select">
                        <option value="harian" <?= $period == 'harian' ? 'selected' : '' ?>>Harian</option>
                        <option value="bulanan" <?= $period == 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                        <option value="tahunan" <?= $period == 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
                        <option value="semua" <?= $period == 'semua' ? 'selected' : '' ?>>Semua Data</option>
                    </select>
                </div>
                <div class="col-12 d-grid gap-2">
                    <button type="submit" class="btn btn-dark">Tampilkan</button>
                    <a href="laporan.php?period=<?= urlencode($period) ?>&export=pdf" class="btn btn-gold" target="_blank">Export PDF</a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="chart-card mb-4">
            <h2 class="h4 mb-2">Ringkasan Penjualan</h2>
            <p class="text-secondary mb-3">Periode: <?= htmlspecialchars(ucfirst($period)) ?></p>
            <div class="price-text"><?= htmlspecialchars(money($total)) ?></div>
        </div>
        <div class="table-card p-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($order['kode_pesanan']) ?></td>
                                <td><?= htmlspecialchars($order['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars(date('d-m-Y', strtotime($order['tanggal_pesanan']))) ?></td>
                                <td><span class="timeline-badge status-<?= htmlspecialchars($order['status_pesanan']) ?>"><?= htmlspecialchars(ucfirst($order['status_pesanan'])) ?></span></td>
                                <td><?= htmlspecialchars(money((float) $order['total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$orders): ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada data penjualan pada periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>