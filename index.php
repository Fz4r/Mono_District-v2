<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/function.php';

/**
 * Fitur Kategori untuk menampilkan card produk menjadi dinamis
 * Alur:
 *   1. Baca slug kategori dari URL        (index.php?kategori=pria)
 *   2. Ambil produk dari database         (semua produk / per kategori)
 *   3. Siapkan teks untuk tampilan        (judul bagian, pesan kosong)   
 */

// 1. Baca slug kategori dari URL
$slug = '';

if (isset($_GET['kategori']) && is_string($_GET['kategori'])) {
    $slug = trim($_GET['kategori']);
}

$ada_filter = ($slug != '');

// 2. Ambil produk dari databse dengan mengecek apakah filter nya true atau false
if ($ada_filter) {
    $sql = "SELECT p.*, c.name AS nama_kategori
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE c.slug = ?
            ORDER BY p.is_featured DESC, p.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $hasil = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products
            ORDER BY is_featured DESC, created_at DESC";

    $hasil = $conn->query($sql);
}

// Pindahkan hasil query ke array biasa supaya mudah dicek dan dipakai ulang
$daftar_produk = [];
while ($baris = $hasil->fetch_assoc()) {
    $daftar_produk[] = $baris;
}
$jumlah_produk = count($daftar_produk);

// 3. Siapkan teks untuk tampilan produk
$judul_bagian = 'Semua Produk';
$pesan_kosong = 'Belum ada produk.';

if ($ada_filter) {
    $pesan_kosong = 'Belum ada produk di kategori ini.';

    if ($jumlah_produk > 0) {
        // Nama kategori diambil dari baris pertama hasil JOIN
        $judul_bagian = $daftar_produk[0]['nama_kategori'];
    } else {
        $judul_bagian = 'Produk';
    }
}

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
                    <em>Stok terbatas. Pilih yang paling kamu suka.</em>
                </p>
                <a href="#produk" class="btn-hero">Belanja Sekarang</a>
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

        <h2 class="fw-bolder text-center mb-5"><?= e($judul_bagian) ?></h2>

        <?php if ($jumlah_produk == 0): ?>

            <!-- Tampilan kosong -->
            <div class="text-center py-5">
                <p class="lead text-muted"><?= e($pesan_kosong) ?></p>
                <a class="btn btn-dark" href="<?= BASE_URL ?>">Lihat Semua Produk</a>
            </div>

        <?php else: ?>

            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

                <?php foreach ($daftar_produk as $produk): ?>
                    <?php
                    // Siapkan nilai per kartu di sini, supaya HTML di bawah tetap pendek
                    $url_gambar = gambar_produk($produk['image']);
                    $url_detail = BASE_URL . 'product/detail.php?id=' . (int) $produk['id'];
                    $unggulan   = ($produk['is_featured'] == 1);
                    $stok_habis = ($produk['stock'] == 0);
                    ?>

                    <div class="col mb-5">
                        <div class="card h-100">

                            <?php if ($unggulan): ?>
                                <!-- Featured badge-->
                                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Unggulan</div>
                            <?php endif; ?>

                            <?php if ($stok_habis): ?>
                                <!-- Out of stock badge-->
                                <div class="badge bg-danger text-white position-absolute" style="top: 0.5rem; left: 0.5rem">Stok habis</div>
                            <?php endif; ?>

                            <!-- Product image-->
                            <img class="card-img-top" src="<?= e($url_gambar) ?>" alt="<?= e($produk['name']) ?>" />

                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder"><?= e($produk['name']) ?></h5>
                                    <!-- Product price-->
                                    <?= rupiah($produk['price']) ?>
                                </div>
                            </div>

                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="<?= e($url_detail) ?>">Lihat Detail</a></div>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>