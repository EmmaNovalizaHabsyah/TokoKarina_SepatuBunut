<?php
session_start();
require_once __DIR__ . '/config/app.php';

// Cek apakah sudah login
if (current_customer()) {
    header('Location: ' . base_url('riwayat.php'));
    exit;
}
if (current_admin()) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$auth = new Auth();
if (request_method() === 'POST') {
    $result = $auth->loginUnified(clean_input($_POST['email'] ?? ''), $_POST['password'] ?? '');
    
    if ($result === 'admin') {
        set_flash('success', 'Login admin berhasil.');
        header('Location: ' . base_url('admin/index.php'));
        exit;
    } elseif ($result === 'customer') {
        set_flash('success', 'Login berhasil. Selamat datang kembali.');
        header('Location: ' . base_url());
        exit;
    } else {
        set_flash('danger', 'Email atau password tidak sesuai.');
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

$pageTitle = 'Login Pelanggan';
require __DIR__ . '/templates/header.php';

// URL Foto yang sama dengan banner di index.php
$bannerImageUrl = generated_image_url('luxury handcrafted leather shoes displayed in a sophisticated Indonesian boutique, warm brown gold lighting, elegant editorial e-commerce hero, realistic', 'portrait_16_9');
?>
<section class="section-block">
    <div class="container">
        <div class="product-card auth-card">
            <div class="row g-0">
                <div class="col-lg-5 auth-cover d-none d-lg-block" 
                     style="background: linear-gradient(160deg, rgba(17,17,17,0.3), rgba(17,17,17,0.7)), url('<?= $bannerImageUrl ?>') center/cover no-repeat;">
                </div>
                <div class="col-lg-7 auth-panel bg-white">
                    <span class="eyebrow text-dark bg-warning-subtle">Login</span>
                    <h1 class="section-title mt-3">Masuk untuk melanjutkan</h1>
                    <p class="section-subtitle mb-4">Gunakan akun Anda untuk akses ke dashboard atau belanja.</p>
                    <form method="post" class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="nama@email.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button type="submit" class="btn btn-gold btn-lg">Login</button>
                        </div>
                    </form>
                    <p class="mt-4 mb-0 text-secondary">Belum punya akun? <a href="<?= htmlspecialchars(base_url('register.php')) ?>" class="text-decoration-none">Daftar di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>