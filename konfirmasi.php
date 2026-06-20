<?php
require_once __DIR__ . '/config/app.php';
require_customer();

$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = "assets/images/bukti/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_name = time() . '_' . basename($_FILES["bukti"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
        $db = DatabaseConnection::getConnection();
        
        if ($db) {
            // Menggunakan ON DUPLICATE KEY UPDATE agar update bukti jika sudah pernah input
            $sql = "INSERT INTO pembayaran (id_pesanan, bukti_bayar, status_verifikasi) 
                    VALUES (?, ?, 'menunggu') 
                    ON DUPLICATE KEY UPDATE bukti_bayar = ?, status_verifikasi = 'menunggu'";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([$id_pesanan, $file_name, $file_name]);
            
            $db->prepare("UPDATE pesanan SET status_pembayaran = 'menunggu verifikasi' WHERE id_pesanan = ?")
               ->execute([$id_pesanan]);
            
            header("Location: riwayat.php");
            exit;
        } else {
            die("Error: Tidak dapat terhubung ke database.");
        }
    }
}

require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <span class="eyebrow" style="color: #fdc2b0;"><i class="fa-solid fa-star"></i> Konfirmasi</span>
        <h1 class="section-title text-white mt-3">Upload Bukti Pembayaran</h1>
        
        <div class="feature-card p-4 text-white">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label fw-semibold">Pilih File Bukti Transfer</label>
                    <input type="file" name="bukti" class="form-control" required 
                           style="background: rgba(255,255,255,0.05); border: 1px solid #444; color: white;">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn rounded-pill px-4" style="background-color: #c5a059; color: black; font-weight: 600;">
                        Kirim Konfirmasi
                    </button>
                    <a href="riwayat.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>