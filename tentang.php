<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Tentang Kami';
require __DIR__ . '/templates/header.php';
?>
<section class="section-block pt-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 style=color: #495057">
                <span class="eyebrow" style="color: #fdc2b0;"><i class="fa-solid fa-star"></i>Tentang Kami</span>
                <h1 class="section-title mt-3" style="color: #ffffff;">Sejarah Sepatu Bunut...</h1>
                <p class="section-subtitle mb-4" >Usaha Sepatu Bunut di Kabupaten Asahan berkembang dari sentra kerajinan keluarga yang fokus pada pembuatan alas kaki berkualitas. Dengan semangat menjaga identitas lokal, usaha ini terus berinovasi agar produk tradisional tampil relevan di pasar digital.</p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="info-card h-100">
                            <h3 class="h5">Visi</h3>
                            <p class="text-secondary mb-0">Menjadi pusat promosi dan penjualan sepatu lokal Asahan yang dikenal luas karena kualitas, keaslian, dan pelayanan modern.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-card h-100">
                            <h3 class="h5">Misi</h3>
                            <p class="text-secondary mb-0">Memperluas pasar produk pengrajin, menjaga mutu produksi, serta menghadirkan pengalaman belanja online yang profesional.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?= htmlspecialchars(generated_image_url('local Indonesian shoemaker workshop with handcrafted leather shoes, warm documentary photography, authentic artisan scene, realistic', 'landscape_4_3')) ?>" alt="Pengrajin Sepatu Bunut" class="detail-image">
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-landmark"></i></span>
                    <h3 class="h4">Warisan Usaha</h3>
                    <p class="text-secondary mb-0">Dimulai dari produksi skala rumahan, Sepatu Bunut terus berkembang berkat kualitas dan kepercayaan pelanggan setia.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                    <h3 class="h4">Pengrajin Lokal</h3>
                    <p class="text-secondary mb-0">Pengerjaan dilakukan oleh pengrajin terampil yang memahami standar kerapian, ketahanan, dan kenyamanan bahan.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="feature-card h-100">
                    <span class="feature-icon mb-3"><i class="fa-solid fa-chart-column"></i></span>
                    <h3 class="h4">Arah Pengembangan</h3>
                    <p class="text-secondary mb-0">Digitalisasi penjualan membantu memperluas jangkauan pasar sekaligus memperkuat branding produk lokal Kabupaten Asahan.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/templates/footer.php'; ?>
