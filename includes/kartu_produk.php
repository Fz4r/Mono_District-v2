<?php
// Design kartu produk dinamis agar tidak mengubah per halaman produk

/** @var array $produk Satu baris dari tabel products, dikirim oleh halaman pemanggil */

// Variable awal untuk index.php
$url_gambar = gambar_produk($produk['image']);
$unggulan   = ($produk['is_featured'] == 1);
$stok_habis = ($produk['stock'] == 0);
?>

<div class="col mb-5">
    <div class="card h-100">

        <!-- Cek apakah produk yang ditampilkan, $unggulan bernilai true -->
        <?php if ($unggulan): ?>
            <!-- Featured badge-->
            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Unggulan</div>
        <?php endif; ?>

        <!-- Cek apakah produk yang ditampilkan, stoknya masih ada atau tidak -->        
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

    </div>
</div>