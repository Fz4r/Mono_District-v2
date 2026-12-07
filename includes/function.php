<?php 
// FUngsi helper untuk tampilan halaman


// Sanitasi untuk output agar aman dari script yang disisipkan
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 
 * Mengubah format angka float menjadi Rupiah
 * contoh 15000 -> Rp 15.000
*/  

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Mengubah nama file gambar dari database menjadi URL lengkap.
 * Urutan cari: assets/img/products/ -> uploads/products/ -> placeholder
 */
function gambar_produk($nama_file): string
{
    $placeholder = BASE_URL . 'assets/img/placeholder.png';

    // Buang folder dari nama file ("../../config" menjadi "config")
    $nama_file = basename((string) $nama_file);

    // 1. Nama kosong: langsung placeholder
    if ($nama_file == '') {
        return $placeholder;
    }

    // Lokasi file di komputer server (dipakai untuk file_exists)
    $path_assets  = __DIR__ . '/../assets/img/products/' . $nama_file;
    $path_uploads = __DIR__ . '/../uploads/products/' . $nama_file;

    // 2. Ada di assets? Kembalikan URL-nya
    if (file_exists($path_assets)) {
        return BASE_URL . 'assets/img/products/' . $nama_file;
    }

    // 3. Ada di uploads? Kembalikan URL-nya
    if (file_exists($path_uploads)) {
        return BASE_URL . 'uploads/products/' . $nama_file;
    }

    // 4. Tidak ada di mana pun: placeholder
    return $placeholder;
}

/**
 * Mengambil semua kategori, diurutkan berdasarkan nama.
 * Mengembalikan array, tiap isinya satu kategori (id, name, slug).
 */
function ambil_kategori($conn): array
{
    // Ambil queri dari SQL pada tabel categories
    $hasil = $conn->query("SELECT id, name, slug FROM categories ORDER BY name ASC");

    // Menyiapkan array kosong untuk menampung hasil looping
    $daftar = [];

    // mengambil satu persatu baris sampai habis lalu taruh di array daftar
    while ($baris = $hasil->fetch_assoc()) {
        $daftar[] = $baris;
    }

    // Mengembalikan value yang sudah masuk di array
    return $daftar;
}

?>