<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Informasi koleksi pakaian Mono District" />
        <meta name="author" content="Fzar" />

        <!-- Mengambil judul halaman dari setiap halaman yang dituju -->
        <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>Mono District</title>

        
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>assets/vendor/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="<?= BASE_URL ?>assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="<?= BASE_URL ?>assets/css/styles.css" rel="stylesheet" />
        <!-- Custom CSS untuk Front End -->
        <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/custom.css">
    </head>
    <body>

<?php include __DIR__ . '/navbar.php'; ?>