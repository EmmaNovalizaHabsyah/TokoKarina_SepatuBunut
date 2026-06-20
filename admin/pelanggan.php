<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

$auth = new Auth();
$customers = $auth->customers();
$pageTitle = 'Manajemen Pelanggan';
require __DIR__ . '/../templates/admin-header.php';
?>
<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($customer['nama']) ?></td>
                        <td><?= htmlspecialchars($customer['email']) ?></td>
                        <td><?= htmlspecialchars($customer['telepon'] ?? '-') ?></td>
                        <td class="text-secondary"><?= htmlspecialchars($customer['alamat'] ?? '-') ?></td>
                        <td><?= htmlspecialchars(date('d-m-Y', strtotime($customer['dibuat_pada'] ?? 'now'))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
