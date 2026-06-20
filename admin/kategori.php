<?php
require_once __DIR__ . '/../config/app.php';

require_admin();

$productModel = new Product();
$categories = $productModel->getCategories();
$editing = null;
foreach ($categories as $category) {
    if ((int) ($category['id_kategori'] ?? 0) === (int) ($_GET['edit'] ?? 0)) {
        $editing = $category;
    }
}

if (request_method() === 'POST') {
    $action = clean_input($_POST['action'] ?? '');
    if ($action === 'save') {
        $productModel->saveCategory($_POST);
        set_flash('success', 'Kategori berhasil disimpan.');
    }
    if ($action === 'delete') {
        $productModel->deleteCategory((int) ($_POST['id_kategori'] ?? 0));
        set_flash('success', 'Kategori berhasil dihapus.');
    }
    header('Location: ' . base_url('admin/kategori.php'));
    exit;
}

$categories = $productModel->getCategories();
$pageTitle = 'Manajemen Kategori';
require __DIR__ . '/../templates/admin-header.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="form-card">
            <h2 class="h4 mb-4"><?= $editing ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id_kategori" value="<?= (int) ($editing['id_kategori'] ?? 0) ?>">
                <div class="col-12">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($editing['nama_kategori'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($editing['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="col-12 d-grid">
                    <button type="submit" class="btn btn-gold">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card p-4">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($category['nama_kategori']) ?></td>
                            <td><?= htmlspecialchars($category['slug']) ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($category['deskripsi']) ?></td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars(base_url('admin/kategori.php?edit=' . (int) $category['id_kategori'])) ?>" class="btn btn-sm btn-outline-dark rounded-pill">Edit</a>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_kategori" value="<?= (int) $category['id_kategori'] ?>">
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
<?php require __DIR__ . '/../templates/admin-footer.php'; ?>
