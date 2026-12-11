<?php
// File ini ada di subfolder products/, jadi semua path naik satu tingkat dengan '/../'
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';

/**
 * Halaman Produk Aksesoris (products/aksesoris.php)
 *
 * Kategori ditulis TETAP di halaman ini (bukan dari URL), jadi tidak ada input user
 * dan tidak ada logika filter. Antar halaman di folder products/ hanya 2 baris ini yang berbeda.
 */
$slug_kategori = 'aksesoris';      // harus sama dengan kolom slug di tabel categories
$judul_bagian  = 'Aksesoris';

// ---------- Ambil produk ----------
$daftar_produk = ambil_produk_kategori($conn, $slug_kategori);
$jumlah_produk = count($daftar_produk);

$page_title = $judul_bagian;
include __DIR__ . '/../includes/header.php';
?>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">

        <h1 class="fw-bolder text-center mb-5"><?= e($judul_bagian) ?></h1>

        <?php if ($jumlah_produk == 0): ?>

            <!-- Tampilan kosong -->
            <div class="text-center py-5">
                <p class="lead text-muted">Belum ada produk di kategori ini.</p>
                <a class="btn btn-dark" href="<?= BASE_URL ?>index.php#produk">Lihat Semua Produk</a>
            </div>

        <?php else: ?>

            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                <?php foreach ($daftar_produk as $produk): ?>
                    <?php include __DIR__ . '/../includes/kartu_produk.php'; ?>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>