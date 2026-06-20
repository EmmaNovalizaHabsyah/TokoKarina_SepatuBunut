<?php
require_once __DIR__ . '/config/app.php';

if (current_customer()) {
    header('Location: ' . base_url('riwayat.php'));
    exit;
}

$auth = new Auth();
if (request_method() === 'POST') {
    $success = $auth->register($_POST);
    if ($success) {
        set_flash('success', 'Registrasi berhasil. Silakan login untuk melanjutkan.');
        header('Location: ' . base_url('login.php'));
        exit;
    }

    set_flash('danger', 'Registrasi gagal. Email mungkin sudah digunakan atau data belum lengkap.');
    header('Location: ' . base_url('register.php'));
    exit;
}

// Mengambil URL gambar yang sama dengan halaman login
$bannerImageUrl = generated_image_url('luxury handcrafted leather shoes displayed in a sophisticated Indonesian boutique, warm brown gold lighting, elegant editorial e-commerce hero, realistic', 'portrait_16_9');

$pageTitle = 'Registrasi Pelanggan';
require __DIR__ . '/templates/header.php';
?>
<section class="section-block">
    <div class="container">
        <div class="product-card auth-card">
            <div class="row g-0">
                <div class="col-lg-5 auth-cover d-none d-lg-block" 
                     style="background: linear-gradient(160deg, rgba(17,17,17,0.3), rgba(17,17,17,0.7)), url('<?= $bannerImageUrl ?>') center/cover no-repeat; min-height: 500px;">
                </div>
                
                <div class="col-lg-7 auth-panel bg-white">
                    <span class="eyebrow text-dark bg-warning-subtle">Daftar Akun</span>
                    <h1 class="section-title mt-3">Buat akun pelanggan baru</h1>
                    <p class="section-subtitle mb-4">Akun pelanggan memudahkan checkout, pemantauan status pesanan, dan pengalaman belanja yang lebih personal.</p>
                    <form method="post" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control form-control-lg" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control form-control-lg" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-gold btn-lg">Daftar Sekarang</button>
                        </div>
                    </form>
                    <p class="mt-4 mb-0 text-secondary">Sudah punya akun? <a href="<?= htmlspecialchars(base_url('login.php')) ?>" class="text-decoration-none">Masuk sekarang</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>