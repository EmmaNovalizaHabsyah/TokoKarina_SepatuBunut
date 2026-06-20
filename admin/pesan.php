<?php
require_once __DIR__ . '/../config/app.php';
require_admin();

$pageTitle = 'Pesan Pelanggan';
require __DIR__ . '/../templates/admin-header.php';

// Pastikan kita memiliki akses ke koneksi database
global $db;

// Jika $db tidak tersedia melalui sistem, coba buat koneksi manual (Fallback)
if (!isset($db) || $db === null) {
    try {
        // SESUAIKAN: Ganti 'sepatu_bunut' dengan nama database Anda yang sebenarnya
        $db = new PDO("mysql:host=localhost;dbname=sepatu_bunut", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        die('<div class="alert alert-danger">Koneksi database tidak dapat dibuat: ' . $e->getMessage() . '</div>');
    }
}

// Ambil data pesan dari database
try {
    $listPesan = $db->query("SELECT * FROM pesan ORDER BY dibuat_pada DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $listPesan = [];
    $errorMsg = "Gagal mengambil data pesan: " . $e->getMessage();
}
?>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h4 mb-4">Daftar Pesan Masuk</h2>
            
            <?php if (isset($errorMsg)): ?>
                <div class="alert alert-warning"><?= $errorMsg ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($listPesan)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada pesan masuk dari pelanggan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($listPesan as $p): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($p['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($p['pesan'] ?? '-') ?></td>
                                <td><small class="text-muted"><?= isset($p['dibuat_pada']) ? date('d M Y, H:i', strtotime($p['dibuat_pada'])) : '-' ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../templates/admin-footer.php'; ?>