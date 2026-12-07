<?php
// File ini ada di subfolder product/, jadi semua path naik satu tingkat dengan '/../'
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';

/**
 * Halaman Detail Produk (product/detail.php?id=1)
 *
 * Alur:
 *   1. Cek id di URL (harus ada dan berupa angka), kalau tidak valid kembali ke beranda
 *   2. Ambil produk + nama kategorinya dari database
 *   3. Siapkan nilai untuk tampilan (gambar, deskripsi, stok)
 */


// ---------- 1. Cek id di URL ----------
$id_valid = false;

// is_string() mencegah error kalau URL-nya ?id[]=1
if (isset($_GET['id']) && is_string($_GET['id']) && ctype_digit($_GET['id'])) {
    $id_valid = true;
}

if (!$id_valid) {
    header('Location: ' . BASE_URL);   // id tidak ada / bukan angka: kembali ke beranda
    exit;
}

$id_produk = (int) $_GET['id'];


// ---------- 2. Ambil produk dari database ----------
// id berasal dari URL (input user), jadi WAJIB prepared statement
$sql = "SELECT p.*, c.name AS nama_kategori, c.slug AS slug_kategori
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_produk);
$stmt->execute();
$hasil = $stmt->get_result();

$produk = $hasil->fetch_assoc();       // satu baris, atau null kalau id tidak ada
$produk_ada = ($produk !== null);


// ---------- 3. Siapkan nilai untuk tampilan ----------
$url_kembali = BASE_URL . 'index.php#produk';           // link "Kembali ke Shop"
$daftar_ukuran = ['S', 'M', 'L', 'XL'];

// Nilai awal (default). Diisi dulu di sini supaya variabel SELALU terdefinisi,
// walaupun produk tidak ditemukan. Kalau produk ada, nilainya ditimpa di bawah.
$url_gambar          = '';
$url_kategori_produk = '';    // bukan $url_kategori: nama itu sudah dipakai navbar.php
$deskripsi           = '';
$stok                = 0;
$stok_habis          = true;

if ($produk_ada) {
    $page_title = $produk['name'];

    $url_gambar = gambar_produk($produk['image']);
    $url_kategori_produk = BASE_URL . 'index.php?kategori=' . urlencode($produk['slug_kategori']) . '#produk';

    // Deskripsi kosong diganti teks cadangan
    $deskripsi = trim((string) $produk['description']);
    if ($deskripsi == '') {
        $deskripsi = 'Belum ada deskripsi.';
    }

    $stok = (int) $produk['stock'];
    $stok_habis = ($stok == 0);
} else {
    http_response_code(404);                             // beri tahu browser: halaman tidak ada
    $page_title = 'Produk tidak ditemukan';
}


// ---------- Alat bantu debugging ----------
// Hapus tanda // di bawah untuk melihat isi variabel (halaman berhenti di sini)
// echo '<pre>'; var_dump($id_produk, $sql, $produk); echo '</pre>'; exit;


include __DIR__ . '/../includes/header.php';
?>

<!-- Product section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">

        <?php if (!$produk_ada): ?>

            <!-- Tampilan produk tidak ditemukan (404) -->
            <div class="text-center py-5">
                <h1 class="fw-bolder mb-3">Produk tidak ditemukan</h1>
                <p class="lead text-muted">Produk yang Anda cari tidak ada atau sudah dihapus.</p>
                <a class="btn btn-dark" href="<?= $url_kembali ?>">Kembali ke Shop</a>
            </div>

        <?php else: ?>

            <div class="row gx-4 gx-lg-5 align-items-center">

                <!-- Kolom kiri: gambar -->
                <div class="col-md-6">
                    <img class="card-img-top mb-5 mb-md-0" src="<?= e($url_gambar) ?>" alt="<?= e($produk['name']) ?>" />
                </div>

                <!-- Kolom kanan: informasi -->
                <div class="col-md-6">

                    <!-- Kategori -->
                    <div class="small mb-1">
                        <a class="text-decoration-none text-muted" href="<?= e($url_kategori_produk) ?>"><?= e($produk['nama_kategori']) ?></a>
                    </div>

                    <!-- Nama dan harga -->
                    <h1 class="display-5 fw-bolder"><?= e($produk['name']) ?></h1>
                    <div class="fs-5 mb-3">
                        <span><?= rupiah($produk['price']) ?></span>
                    </div>

                    <!-- Status stok -->
                    <div class="mb-4">
                        <?php if ($stok_habis): ?>
                            <span class="badge bg-danger">Stok habis</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tersedia</span>
                            <span class="text-muted ms-2">Stok: <?= $stok ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Deskripsi (nl2br: baris baru di deskripsi tampil sebagai baris baru) -->
                    <p class="lead"><?= nl2br(e($deskripsi)) ?></p>

                    <!-- Form tambah ke keranjang (prosesnya dikerjakan di Fase 5: cart/add.php) -->
                    <form method="post" action="<?= BASE_URL ?>cart/add.php">
                        <input type="hidden" name="product_id" value="<?= (int) $produk['id'] ?>">

                        <!-- fieldset disabled = semua isi form (ukuran, jumlah, tombol) nonaktif saat stok habis -->
                        <fieldset <?= $stok_habis ? 'disabled' : '' ?>>

                            <div class="mb-3">
                                <label for="size" class="form-label fw-bold">Ukuran</label>
                                <select class="form-select" id="size" name="size" required style="max-width: 10rem">
                                    <?php foreach ($daftar_ukuran as $ukuran): ?>
                                        <option value="<?= e($ukuran) ?>"><?= e($ukuran) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="quantity" class="form-label fw-bold">Jumlah</label>
                                <input type="number" class="form-control" id="quantity" name="quantity"
                                    value="1" min="1" max="<?= $stok ?>" required style="max-width: 10rem">
                            </div>

                            <button class="btn btn-outline-dark flex-shrink-0" type="submit">
                                <i class="bi-cart-fill me-1"></i>
                                Tambah ke Keranjang
                            </button>

                        </fieldset>
                    </form>

                    <!-- Kembali -->
                    <div class="mt-4">
                        <a class="btn btn-outline-dark" href="<?= $url_kembali ?>">
                            <i class="bi-arrow-left me-1"></i>
                            Kembali ke Shop
                        </a>
                    </div>

                </div>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>