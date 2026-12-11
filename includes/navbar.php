<?php 
require_once __DIR__ . '/function.php';

// Variable kosong untuk mengecek menu
$halaman = basename($_SERVER['SCRIPT_NAME']);

// Variable untuk menu aktif atau belum
$nav_home = ($_SERVER['SCRIPT_NAME'] == BASE_URL . 'index.php');
$nav_contact = ($halaman == 'contact.php');
$nav_about = ($halaman == 'about.php');

// URL Untuk ke halaman tertuju
$url_shop = BASE_URL . 'products/allProduct.php';
$url_contact = BASE_URL . 'contact.php';
$url_about = BASE_URL . 'about.php';



// Database untuk daftar kategori di tabel categories
$daftar_kategori = ambil_kategori($conn);
?>
<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand primary-color" href="<?= BASE_URL ?>">Mono District</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">

            <!-- Menu NAV -->
                <li class="nav-item">
                    <a class="nav-link <?= $nav_home ? ' active' : '' ?>" aria-current="page" href="<?= BASE_URL ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $nav_about ? ' active' : '' ?>" aria-current="page" href="<?= $url_about ?>">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $nav_contact ? ' active' : '' ?>" href="<?= $url_contact ?>">Kontak</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Toko</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="<?=$url_shop?>">Semua Produk</a>
                        </li>
                        <li><hr class="dropdown-divider" /></li>

                        <!-- Daftar Katergori Dinamis -->
                        <?php foreach ($daftar_kategori as $item_kategori): ?>
                            <?php

                            // membuat variable untuk sintaks link agar dinamis 
                            // Contoh hasil: /products/pria.php
                            $url_kategori = BASE_URL .'products/' . urlencode($item_kategori['slug']) . '.php';
                            ?>

                            <!-- List item yang ada di array kategori -->
                            <li>
                                <a class="dropdown-item" href="<?= e($url_kategori) ?>">
                                    <?= e($item_kategori['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            
        </div>
    </div>
</nav>