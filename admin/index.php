<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

$productModel = new Product();
$auth = new Auth();
$orderModel = new Order();
$stats = $orderModel->dashboardStats($productModel, $auth);
$salesSeries = $orderModel->salesSeries();
$recentOrders = array_slice($orderModel->all(), 0, 5);
$pageTitle = 'Dashboard Admin';

require __DIR__ . '/../templates/admin-header.php';
?>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <span class="text-secondary d-block mb-2">Total Produk</span>
            <h2><?= (int) $stats['total_produk'] ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <span class="text-secondary d-block mb-2">Total Pelanggan</span>
            <h2><?= (int) $stats['total_pelanggan'] ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <span class="text-secondary d-block mb-2">Total Transaksi</span>
            <h2><?= (int) $stats['total_transaksi'] ?></h2>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-4 h-100">
            <span class="text-secondary d-block mb-2">Pendapatan</span>
            <h2 class="fs-4"><?= htmlspecialchars(money((float) $stats['pendapatan'])) ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="chart-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-1">Grafik Penjualan</h2>
                    <p class="text-secondary mb-0">Ringkasan performa penjualan terbaru.</p>
                </div>
            </div>
            <canvas id="salesChart" data-labels='<?= htmlspecialchars(json_encode(array_keys($salesSeries), JSON_HEX_APOS | JSON_HEX_QUOT)) ?>' data-values='<?= htmlspecialchars(json_encode(array_values($salesSeries), JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'></canvas>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="chart-card h-100">
            <h2 class="h4 mb-4">Pesanan Terbaru</h2>
            <?php foreach ($recentOrders as $order): ?>
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div>
                        <div class="fw-semibold"><?= htmlspecialchars($order['kode_pesanan']) ?></div>
                        <small class="text-secondary"><?= htmlspecialchars($order['nama'] ?? 'Pelanggan') ?></small>
                    </div>
                    <div class="text-end">
                        <span class="timeline-badge status-<?= htmlspecialchars($order['status_pesanan']) ?>"><?= htmlspecialchars(ucfirst($order['status_pesanan'])) ?></span>
                        <div class="small mt-2 fw-semibold"><?= htmlspecialchars(money((float) $order['total'])) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
