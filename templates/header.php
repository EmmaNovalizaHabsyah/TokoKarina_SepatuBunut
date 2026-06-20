<?php 
$flash = pull_flash();
$config = site_config();

// PERBAIKAN: Menghitung total jumlah dari properti 'jumlah' di dalam array produk
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (is_array($item) && isset($item['jumlah'])) {
            $cartCount += (int)$item['jumlah'];
        }
    }
}

$pageTitle = $pageTitle ?? 'Sepatu Bunut Asahan';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Sepatu Bunut</title>
    <meta name="description" content="Website e-commerce modern Sepatu Bunut Kabupaten Asahan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars(asset_url('css/style.css')) ?>" rel="stylesheet">
    
    <style>
        /* Agar badge keranjang terlihat seperti di marketplace */
        .cart-badge-wrapper { position: relative; }
        #cart-badge { 
            position: absolute; 
            top: -5px; 
            right: -10px; 
            font-size: 0.7rem; 
            padding: 0.25rem 0.5rem; 
            border-radius: 50%; 
        }
    </style>
</head>
<body class="site-body">

<?php 
require __DIR__ . '/navbar.php'; 
?>

<?php if ($flash): ?>
    <div class="container mt-4">
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show shadow-sm border-0" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif; ?>