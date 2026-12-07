<?php 
require_once __DIR__ . '/function.php';

// Variable kosong untuk mengecek menu
$halaman = basename($_SERVER['SCRIPT_NAME']);

// Variable untuk menu aktif atau belum
$nav_home = ($_SERVER['SCRIPT_NAME'] == BASE_URL . 'index.php');
$nav_contact = ($halaman == 'contact.php');
$nav_shop = ($halaman == 'detail.php');

// URL Untuk ke halaman tertuju
$url_shop = BASE_URL . 'index.php#produk';
$url_contact = BASE_URL . 'contact.php';
$url_cart = BASE_URL . 'cart/index.php';

// Status Login untuk auth/login.php
$nav_login = isset($_SESSION['id']);
$nav_nama = isset($_SESSION['name']) ? $_SESSION['name'] : '';
$nav_admin = ($nav_login && isset($_SESSION['role']) && $_SESSION['role'] =='admin');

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
                    <a class="nav-link <?= $nav_home ? ' active' : '' ?>" aria-current="page" href="<?= BASE_URL ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $nav_contact ? ' active' : '' ?>" href="<?= $url_contact ?>">Contact</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?= $nav_shop ? ' active' : '' ?>" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Shop</a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="<?=$url_shop?>">All Products</a>
                        </li>
                        <li><hr class="dropdown-divider" /></li>

                        <!-- Daftar Katergori Dinamis -->
                        <?php foreach ($daftar_kategori as $item_kategori): ?>
                            <?php

                            // Contoh hasil: /index.php?kategori=pria#produk
                            $url_kategori = BASE_URL . 'index.php?kategori=' . urlencode($item_kategori['slug']) . '#produk';
                            ?>
                            <li>
                                <a class="dropdown-item" href="<?= e($url_kategori) ?>">
                                    <?= e($item_kategori['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
            <!-- Menu Cart -->
            <div class="d-flex">
                <a class="btn btn-outline-dark" href="<?= $url_cart ?>">
                    <i class="bi-cart-fill me-1"></i>
                    Cart
                    <span class="badge bg-dark text-white ms-1 rounded-pill">0</span>
                </a>
            </div>
            
            <!-- Tombol Login -->
            <?php if ($nav_login): ?>
                    <?php if ($nav_admin): ?>
                        <a class="btn btn-brown" href="<?= BASE_URL ?>admin/index.php">Dashboard Admin</a>
                    <?php endif; ?>
                    <span class="navbar-text px-lg-2">
                        <i class="bi-person-circle me-1"></i><?= e($nav_nama) ?>
                    </span>
                    <a class="btn btn-outline-danger" href="<?= BASE_URL ?>auth/logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-dark" href="<?= BASE_URL ?>auth/login.php">Sign In</a>
                    <a class="btn btn-dark" href="<?= BASE_URL ?>auth/register.php">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>