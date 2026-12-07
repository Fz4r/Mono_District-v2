<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/function.php';

$page_title = 'Tentang Kami';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Bagian Header -->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-white text-white">
            <h1 class="display-4 fw-bolder">Tentang Mono District</h1>
            <p class="lead fw-normal text-white-50 mb-0">Esensi gaya dalam kesederhanaan</p>
        </div>
    </div>
</header>

<!-- Section -->
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <!-- Cerita brand -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bolder mb-3">Cerita Kami</h2>
                <p class="lead">
                    Mono District berdiri pada tahun 2021 di Bekasi, dari sebuah ide sederhana milik pendirinya, [Nama Pendiri]: berpakaian rapi dan keren tidak harus rumit. Lemari yang penuh warna sering membuat bingung memilih padu padan. Dari situlah lahir keyakinan bahwa hitam, putih, dan abu-abu sudah cukup untuk tampil percaya diri dalam setiap suasana. Konsep monokrom kami pilih karena sifatnya yang timeless, mudah dipadukan, dan tidak lekang oleh tren.
                </p>
                <p>
                    Di Mono District, kamu bisa menemukan pakaian untuk seluruh keluarga. Kami menyediakan koleksi pakaian pria dan wanita untuk gaya harian maupun semi-formal, pakaian anak yang nyaman untuk bergerak aktif, serta aksesori seperti topi, tas, dan ikat pinggang yang melengkapi penampilan. Semua hadir dalam palet warna yang konsisten, sehingga setiap item bisa kamu mix and match dengan mudah.
                </p>
            </div>
        </div>

        <!-- Visi dan misi -->
        <div class="row gx-4 gx-lg-5 mb-5">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bolder">Visi</h5>
                        <p class="mb-0">
                            Menjadi toko pakaian monokrom pilihan utama yang membuat setiap orang tampil percaya diri, sederhana, dan penuh karakter setiap hari.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bolder">Misi</h5>
                        <ul class="mb-0">
                            <li>
                                Menghadirkan koleksi pakaian monokrom yang stylish, serbaguna, dan mudah dipadukan untuk semua anggota keluarga.
                            </li>
                            <li>
                                Menjaga kualitas bahan dan jahitan di setiap produk agar nyaman dipakai dan tahan lama.
                            </li>
                            <li>
                                Menyediakan harga yang terjangkau serta pelayanan yang ramah, cepat, dan jujur kepada setiap pelanggan.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keunggulan -->
        <h2 class="fw-bolder text-center mb-4">Kenapa Mono District</h2>
        <div class="row gx-4 gx-lg-5 text-center">
            <div class="col-md-4 mb-4">
                <i class="bi-palette fs-1"></i>
                <h5 class="fw-bolder mt-2">Gaya Monokrom</h5>
                <p class="text-muted">
                    Hitam, putih, dan abu-abu adalah kombinasi yang tidak pernah salah. Tanpa perlu memikirkan kecocokan warna, kamu bisa tampil kompak dan elegan dari pagi sampai malam.    
                </p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi-patch-check fs-1"></i>
                <h5 class="fw-bolder mt-2">Bahan Berkualitas</h5>
                <p class="text-muted">
                    Kami memilih bahan yang lembut, adem, dan kuat, sehingga warna tetap tegas dan pakaian tetap nyaman meski dipakai dan dicuci berulang kali.
                </p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi-tag fs-1"></i>
                <h5 class="fw-bolder mt-2">Harga Terjangkau</h5>
                <p class="text-muted">
                    Gaya yang bagus tidak harus mahal. Kami menjaga harga tetap bersahabat agar semua kalangan bisa menikmati pakaian berkualitas dengan nyaman di kantong.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>