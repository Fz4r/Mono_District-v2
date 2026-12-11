<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/function.php';

// Ambil produk unggulan menggunakan query
$sql = "SELECT * 
        FROM products
        WHERE is_featured = 1
        ORDER BY is_featured DESC, created_at DESC";

$hasil = $conn->query($sql);

// Pindahkan hasil query ke array 
$daftar_produk = [];
while ($baris = $hasil->fetch_assoc()) {
    $daftar_produk[] = $baris;
}
$jumlah_produk = count($daftar_produk);

$page_title = 'Beranda';
include __DIR__ . '/includes/header.php';

?>

<!-- Hero banner -->
<header class="hero-banner">
    <div class="container px-4 px-lg-5">
        <div class="hero-card">

            <div class="hero-text">
                <p class="hero-brand">Mono District</p>
                <h1 class="hero-title">Esensi Gaya<br>Dalam Kesederhanaan</h1>
                <p class="hero-desc">
                    Temukan koleksi pakaian monokrom dan esensial harian untuk tampilan bersih setiap saat.
                    <em>Jelajahi koleksi terbaru kami.</em>
                </p>
                <a href="<?= BASE_URL ?>products/allProduct.php" class="btn-hero">Lihat Koleksi</a>
            </div>

            <div class="hero-img">
                <img src="<?= BASE_URL ?>assets/img/banner/hero.jpg" alt="Koleksi Mono District">
            </div>

        </div>
    </div>
</header>

<!-- Section-->
<section class="py-5" id="produk">
    <div class="container px-4 px-lg-5 mt-5">

        <h2 class="fw-bolder text-center mb-5">Produk Unggulan Kami</h2>

        <?php if ($jumlah_produk == 0): ?>

            <!-- Tampilan kosong -->
            <div class="text-center py-5">
                <p class="lead text-muted">Belum ada produk.</p>
            </div>

        <?php else: ?>

            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

                <?php foreach ($daftar_produk as $produk): ?>
                    <?php include __DIR__ . '/includes/kartu_produk.php'; ?>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>