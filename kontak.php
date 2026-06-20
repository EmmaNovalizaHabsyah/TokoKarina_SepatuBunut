<?php
require_once __DIR__ . '/config/app.php';

try {
    $db = new PDO("mysql:host=localhost;dbname=sepatu_bunut", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    $db = null;
}

if (request_method() === 'POST') {
    if ($db) {
        $stmt = $db->prepare("INSERT INTO pesan (nama, email, pesan, dibuat_pada) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            clean_input($_POST['nama'] ?? ''),
            clean_input($_POST['email'] ?? ''),
            clean_input($_POST['pesan'] ?? ''),
            date('Y-m-d H:i:s')
        ]);
        set_flash('success', 'Pesan Anda berhasil dikirim ke Admin.');
    } else {
        set_flash('danger', 'Gagal terhubung ke database. Pastikan database sudah ada.');
    }
    
    header('Location: ' . base_url('kontak.php'));
    exit;
}

$pageTitle = 'Kontak';
require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="form-card h-100">
                    <span class="eyebrow text-dark bg-warning-subtle">Kontak Kami</span>
                    <h1 class="section-title mt-3">Hubungi toko Sepatu Bunut</h1>
                    <form method="post" class="row g-3">
                        <div class="col-12"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control form-control-lg" required></div>
                        <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control form-control-lg" required></div>
                        <div class="col-12"><label class="form-label">Pesan</label><textarea name="pesan" class="form-control" rows="6" required></textarea></div>
                        <div class="col-12 d-grid"><button type="submit" class="btn btn-gold btn-lg">Kirim Pesan</button></div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-card h-100">
                    <h2 class="h3 mb-4">Informasi Toko</h2>
                    <div class="d-flex flex-column gap-3 mb-4">
                        <div><i class="fa-solid fa-location-dot me-2 text-warning"></i>Bunut, Kec. Kota Kisaran Barat, Asahan</div>
                        <div><i class="fa-brands fa-whatsapp me-2 text-warning"></i>0853-7111-1515</div>
                        <div><i class="fa-solid fa-envelope me-2 text-warning"></i>halo@sepatubunutasahan.id</div>
                    </div>
                    <div class="contact-map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.1772635399587!2d99.4599581!3d3.0116049!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031f01639d6756d%3A0x8085437190f8482!2sTOKO%20SEPATU%20KARINA!5e0!3m2!1sid!2sid!4v1718465600000!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>