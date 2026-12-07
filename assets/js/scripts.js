/*!
* Start Bootstrap - Shop Homepage v5.0.6 (https://startbootstrap.com/template/shop-homepage)
* Copyright 2013-2023 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-shop-homepage/blob/master/LICENSE)
*/
// This file is intentionally blank
// Use this file to add JavaScript to your project


/*
 * Validasi form registrasi dan login (sisi browser).
 *
 * Dipanggil dari HTML:  <form onsubmit="return validateForm(this)">
 *   - return true  -> form dikirim ke server
 *   - return false -> form tidak dikirim, pesan error ditampilkan
 *
 * PENTING: validasi JavaScript hanya kemudahan pengguna, BUKAN keamanan.
 * Pengunjung bisa mematikannya lewat DevTools, jadi validasi yang sebenarnya
 * tetap ada di PHP (auth/register.php dan auth/login.php).
 */
function validateForm(form) {
    var errors = [];

    // 1. Semua kolom yang wajib harus terisi
    var fields = form.querySelectorAll('input[required]');
    for (var i = 0; i < fields.length; i++) {
        var nilai = fields[i].value;

        // Password tidak di-trim (sama seperti di PHP), kolom lain di-trim
        if (fields[i].type !== 'password') {
            nilai = nilai.trim();
        }

        if (nilai === '') {
            errors.push('Kolom ' + getLabel(form, fields[i]) + ' wajib diisi.');
        }
    }

    // 2. Khusus form registrasi (yang punya kolom konfirmasi password)
    var konfirmasi = form.elements['password_confirm'];
    if (konfirmasi) {
        var password = form.elements['password'].value;

        if (password !== '' && password.length < 8) {
            errors.push('Password minimal 8 karakter.');
        }
        if (password !== konfirmasi.value) {
            errors.push('Konfirmasi password tidak sama.');
        }
    }

    // 3. Tampilkan hasil
    var kotak = form.querySelector('.js-errors');

    if (errors.length > 0) {
        if (kotak) {
            kotak.innerHTML = '';                       // kosongkan pesan lama
            var daftar = document.createElement('ul');
            daftar.className = 'mb-0';

            for (var j = 0; j < errors.length; j++) {
                var item = document.createElement('li');
                item.textContent = errors[j];           // textContent: aman dari HTML yang disisipkan
                daftar.appendChild(item);
            }

            kotak.appendChild(daftar);
            kotak.classList.remove('d-none');           // munculkan kotak alert Bootstrap
        }
        return false;                                   // batalkan pengiriman form
    }

    if (kotak) {
        kotak.classList.add('d-none');                  // tidak ada error: sembunyikan kotak
    }
    return true;                                        // lanjut kirim ke server
}

// Ambil teks <label> milik sebuah kolom (untuk pesan error). Kalau tidak ada, pakai name-nya.
function getLabel(form, field) {
    var label = form.querySelector('label[for="' + field.id + '"]');

    if (label) {
        return label.textContent.trim();
    }
    return field.name;
}