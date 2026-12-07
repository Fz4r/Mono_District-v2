<?php
// Salin file ini menjadi `database.php`, lalu sesuaikan.

// Mulai session hanya jika belum aktif (aman jika di-include berkali-kali)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Variabel koneksi database (nilai bawaan Laragon)
$host = "localhost";
$db   = "toko_baju";
$user = "root";
$pass = "";

// Buat koneksi. try/catch dipakai karena PHP 8.1+ melempar exception saat gagal.
try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal.");
}

// BASE URL untuk link file laragon root.test
define('BASE_URL', '/');

// BASE URL untuk localhost root project
// define('BASE_URL', '/toko-baju.v1/');