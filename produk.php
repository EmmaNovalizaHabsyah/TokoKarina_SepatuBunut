<?php
require_once __DIR__ . '/config/app.php';

$productModel = new Product();
$keyword = clean_input($_GET['q'] ?? '');
$categoryId = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int) $_GET['kategori'] : null;
$products = $productModel->getAll($keyword, $categoryId);
$categories = $productModel->getCategories();
$pageTitle = 'Produk';

require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
            <div>
                <span class="eyebrow" style="color: #fdc2b0;"><i class="fa-solid fa-star"></i>Katalog Produk</span>
                <h1 class="section-title mt-3" style="color: #ffffff;">Semua koleksi Sepatu Bunut</h1>
                <p class="section-subtitle mb-0">Pilih model yang sesuai dengan kebutuhan formal, kasual, hingga harian dengan stok dan harga yang transparan.</p>
            </div>
        </div>

        <div class="form-card mb-4">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-lg-6">
                    <label class="form-label">Cari Produk</label>
                    <input type="text" name="q" class="form-control form-control-lg" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari nama atau deskripsi produk">
                </div>
                <div class="col-lg-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select form-select-lg">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id_kategori'] ?>" <?= $categoryId === (int) $category['id_kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 d-grid">
                    <button type="submit" class="btn btn-gold btn-lg">Filter</button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="product-card h-100">
                        <img src="<?= htmlspecialchars($product['gambar']) ?>" alt="<?= htmlspecialchars($product['nama_produk']) ?>" class="product-image">
                        <div class="p-4">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge-soft"><?= htmlspecialchars($product['nama_kategori'] ?? 'Kategori') ?></span>
                                <span class="badge-soft">Stok <?= (int) $product['stok'] ?></span>
                            </div>
                            <h3 class="h4"><?= htmlspecialchars($product['nama_produk']) ?></h3>
                            <p class="text-secondary"><?= htmlspecialchars(mb_strimwidth($product['deskripsi'], 0, 120, '...')) ?></p>
                            <div class="small text-secondary mb-3">
                                <div>Ukuran: <?= htmlspecialchars($product['ukuran_tersedia']) ?></div>
                                <div>Warna: <?= htmlspecialchars($product['warna_tersedia']) ?></div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <span class="price-text"><?= htmlspecialchars(money((float) $product['harga'])) ?></span>
                                <div class="d-flex gap-2">
                                    <a href="<?= htmlspecialchars(base_url('detail-produk.php?id=' . (int) $product['id_produk'])) ?>" class="btn btn-outline-dark rounded-pill flex-grow-1">Lihat Detail</a>
                                    <button type="button" class="btn btn-dark rounded-pill" onclick="bukaModal(<?= (int)$product['id_produk'] ?>, '<?= addslashes($product['ukuran_tersedia']) ?>', '<?= addslashes($product['warna_tersedia']) ?>')">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="modal fade" id="modalVarian" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="selected-id">
                <div class="mb-3">
                    <label class="form-label">Pilih Ukuran:</label>
                    <select id="select-ukuran" class="form-control"></select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pilih Warna:</label>
                    <select id="select-warna" class="form-control"></select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah:</label>
                    <input type="number" id="select-jumlah" class="form-control" value="1" min="1">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark w-100" onclick="simpanKeKeranjang()">Masukkan ke Keranjang</button>
            </div>
        </div>
    </div>
</div>

<script>
function bukaModal(id, ukuranTersedia, warnaTersedia) {
    document.getElementById('selected-id').value = id;
    
    let selectUkuran = document.getElementById('select-ukuran');
    let selectWarna = document.getElementById('select-warna');
    
    selectUkuran.innerHTML = '';
    ukuranTersedia.split(',').forEach(u => {
        let opt = document.createElement('option');
        opt.value = u.trim();
        opt.innerHTML = u.trim();
        selectUkuran.appendChild(opt);
    });
    
    selectWarna.innerHTML = '';
    warnaTersedia.split(',').forEach(w => {
        let opt = document.createElement('option');
        opt.value = w.trim();
        opt.innerHTML = w.trim();
        selectWarna.appendChild(opt);
    });
    
    new bootstrap.Modal(document.getElementById('modalVarian')).show();
}

function simpanKeKeranjang() {
    let id = document.getElementById('selected-id').value;
    let ukuran = document.getElementById('select-ukuran').value;
    let warna = document.getElementById('select-warna').value;
    let jumlah = document.getElementById('select-jumlah').value;

    let formData = new FormData();
    formData.append('id', id);
    formData.append('ukuran', ukuran);
    formData.append('warna', warna);
    formData.append('jumlah', jumlah);

    fetch('add_to_cart.php', { method: 'POST', body: formData })
    .then(response => response.text())
    .then(total => {
        document.getElementById('cart-badge').innerText = total;
        bootstrap.Modal.getInstance(document.getElementById('modalVarian')).hide();
        alert("Produk berhasil ditambahkan!");
    });
}
</script>

<?php require __DIR__ . '/templates/footer.php'; ?>