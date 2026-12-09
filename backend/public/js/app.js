// JavaScript bersama: validasi client-side (Bootstrap), cek file unggahan, dan kirim form via Fetch API.
(function () {
    'use strict';

    const BATAS_BYTE = 2 * 1024 * 1024; // 2 MB, sama dengan aturan server

    // Cek file saat dipilih: tipe PDF/JPG/PNG dan ukuran <= 2 MB
    document.addEventListener('change', function (e) {
        const el = e.target;
        if (el.type !== 'file' || !el.files.length) {
            return;
        }
        const f = el.files[0];
        const sah = /\.(pdf|jpe?g|png)$/i.test(f.name) && f.size <= BATAS_BYTE;
        el.setCustomValidity(sah ? '' : 'File tidak valid');
        el.classList.toggle('is-invalid', !sah);
    });

    function tampilkanGalat(pesan) {
        const kotak = document.getElementById('pesan-ajax');
        if (!kotak) {
            alert(pesan);
            return;
        }
        kotak.textContent = pesan; // textContent, bukan innerHTML (cegah XSS)
        kotak.classList.remove('d-none');
        kotak.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function kirimAjax(form) {
        const tombol = form.querySelector('[type=submit]');
        const kotak = document.getElementById('pesan-ajax');
        if (kotak) {
            kotak.classList.add('d-none');
        }
        tombol.disabled = true;

        try {
            const res = await fetch(form.action, {
                method: 'POST', // _method=PATCH sudah ada di FormData (method spoofing Laravel)
                body: new FormData(form), // sudah memuat _token CSRF
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json().catch(() => ({}));

            if (res.ok) {
                sessionStorage.setItem('flash', data.message || 'Berhasil disimpan.');
                window.location.reload(); // muat ulang agar riwayat dan tombol aksi ikut berubah
                return;
            }

            let pesan = data.message || 'Terjadi kesalahan pada server.';
            if (data.errors) {
                pesan = Object.values(data.errors).flat().join(' ');
            }
            tampilkanGalat(pesan);
        } catch (err) {
            tampilkanGalat('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
        } finally {
            tombol.disabled = false;
        }
    }

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.classList.contains('needs-validation')) {
            form.classList.add('was-validated');
            if (!form.checkValidity()) {
                e.preventDefault();
                return;
            }
        }

        if (form.classList.contains('form-ajax')) {
            e.preventDefault();
            kirimAjax(form);
        }
    });

    // pesan sukses dari aksi AJAX sebelum halaman dimuat ulang
    document.addEventListener('DOMContentLoaded', function () {
        const pesan = sessionStorage.getItem('flash');
        const main = document.querySelector('main');
        if (pesan && main) {
            sessionStorage.removeItem('flash');
            const div = document.createElement('div');
            div.className = 'alert alert-success';
            div.textContent = pesan;
            main.prepend(div);
        }
    });
})();
