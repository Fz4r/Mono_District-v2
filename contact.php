<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/function.php';

$page_title = 'Kontak';
include __DIR__ . '/includes/header.php';

?>

<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Hubungi Kami</h1>
            <p class="lead fw-normal text-white-50 mb-0">Punya pertanyaan seputar ukuran, stok, atau pesananmu? Tim Mono District siap membantu.</p>
        </div>
    </div>
</header>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">

            <!-- Form kontak-->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="card h-100">
                    <div class="card-body p-4 p-lg-5">
                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="whatsapp" class="form-label fw-bold">Nomor WhatsApp</label>
                                <input type="tel" class="form-control" id="whatsapp" name="whatsapp" required>
                            </div>
                            <div class="mb-4">
                                <label for="pesan" class="form-label fw-bold">Pesan</label>
                                <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-lg">Kirim Pesan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Info kontak-->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body p-4 p-lg-5">
                        <h5 class="fw-bolder mb-4">Info Kontak</h5>

                        <div class="d-flex mb-4">
                            <i class="bi-envelope-fill fs-4 me-3"></i>
                            <div>
                                <div class="fw-bold">Email</div>
                                <a class="text-decoration-none text-muted" href="mailto:mono_district@gmail.com">mono_district@gmail.com</a>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <i class="bi-whatsapp fs-4 me-3"></i>
                            <div>
                                <div class="fw-bold">WhatsApp</div>
                                <span class="text-muted">+62 822 6059 2758</span>
                            </div>
                        </div>

                        <div class="d-flex">
                            <i class="bi-clock-fill fs-4 me-3"></i>
                            <div>
                                <div class="fw-bold">Jam Operasional</div>
                                <span class="text-muted">Senin – Jum'at, 09.00 – 18.00 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>