<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

$productModel = new Product();
$categories = $productModel->getCategories();
$editing = isset($_GET['edit']) ? $productModel->find((int) $_GET['edit']) : null;

if (request_method() === 'POST') {
    $action = clean_input($_POST['action'] ?? '');
    if ($action === 'save') {
        // Logika perbaikan: 
        // Kita kirimkan array kosong agar fungsi save() tidak error (menerima argumen kedua sebagai array)
        // Kita gunakan logika penanganan URL setelah fungsi save() dipanggil
        $gambar_input = (!empty($_FILES['gambar_upload']['name'])) ? $_FILES['gambar_upload'] : null;
        
        $productModel->save($_POST, $gambar_input);
        
        // Jika ada URL yang diisi, kita update secara manual ke database agar tidak merusak fungsi save
        if (!empty($_POST['gambar_url'])) {
            global $db;
            $stmt = $db->prepare("UPDATE produk SET gambar = ? WHERE nama_produk = ?");
            $stmt->execute([$_POST['gambar_url'], $_POST['nama_produk']]);
        }
        
        set_flash('success', 'Data produk berhasil disimpan.');
    }
    if ($action === 'delete') {
        $productModel->delete((int) ($_POST['id_produk'] ?? 0));
        set_flash('success', 'Produk berhasil dihapus.');
    }
    header('Location: ' . base_url('admin/produk.php'));
    exit;
}

$products = $productModel->getAll();
$pageTitle = 'Manajemen Produk';
require __DIR__ . '/../templates/admin-header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="form-card">
            <h2 class="h4 mb-4"><?= $editing ? 'Edit Produk' : 'Tambah Produk' ?></h2>
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_produk" value="<?= (int) ($editing['id_produk'] ?? 0) ?>">
                <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($editing['gambar'] ?? '') ?>">
                <div class="col-12">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($editing['nama_produk'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id_kategori'] ?>" <?= isset($editing['id_kategori']) && (int) $editing['id_kategori'] === (int) $category['id_kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars((string) ($editing['harga'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= htmlspecialchars((string) ($editing['stok'] ?? '')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ukuran</label>
                    <input type="text" name="ukuran_tersedia" class="form-control" value="<?= htmlspecialchars($editing['ukuran_tersedia'] ?? '') ?>" placeholder="39,40,41">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna_tersedia" class="form-control" value="<?= htmlspecialchars($editing['warna_tersedia'] ?? '') ?>" placeholder="Hitam,Coklat">
                </div>
                <div class="col-12">
                    <label class="form-label">Upload Gambar</label>
                    <input type="file" name="gambar_upload" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label">Atau URL Gambar</label>
                    <input type="text" name="gambar_url" class="form-control" value="<?= htmlspecialchars((strpos($editing['gambar'] ?? '', 'http') === 0) ? ($editing['gambar'] ?? '') : '') ?>" placeholder="https://contoh.com/gambar.jpg">
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($editing['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="unggulan" id="unggulan" <?= !empty($editing['unggulan']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="unggulan">Jadikan produk unggulan</label>
                    </div>
                </div>
                <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-gold">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="table-card p-4">
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php $imgSrc = (strpos($product['gambar'], 'http') === 0) ? $product['gambar'] : base_url($product['gambar']); ?>
                                        <img src="<?= htmlspecialchars($imgSrc) ?>" alt="produk" style="width:60px;height:60px;object-fit:cover;border-radius:16px;">
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($product['nama_produk']) ?></div>
                                            <small class="text-secondary"><?= !empty($product['unggulan']) ? 'Unggulan' : 'Reguler' ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($product['nama_kategori'] ?? '-') ?></td>
                                <td><?= htmlspecialchars(money((float) $product['harga'])) ?></td>
                                <td><?= (int) $product['stok'] ?></td>
                                <td class="text-end">
                                    <a href="<?= htmlspecialchars(base_url('admin/produk.php?edit=' . (int) $product['id_produk'])) ?>" class="btn btn-sm btn-outline-dark rounded-pill">Edit</a>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_produk" value="<?= (int) $product['id_produk'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>