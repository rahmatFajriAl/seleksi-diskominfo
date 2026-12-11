// JavaScript bersama:
//  1. mode terang/gelap
//  2. validasi client-side (Bootstrap) dan cek file unggahan
//  3. kirim form via Fetch API (class "form-ajax")
//  4. animasi halus: hitung naik angka, muncul saat digulir, bayangan navbar
(function () {
    'use strict';

    const BATAS_BYTE = 2 * 1024 * 1024; // 2 MB, sama dengan aturan server
    const kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- 1. Mode terang / gelap ----------
    // Tema awal dipasang oleh skrip kecil di <head> (agar tidak berkedip).
    document.addEventListener('click', function (e) {
        const tombol = e.target.closest('[data-theme-toggle]');
        if (!tombol) {
            return;
        }
        const sekarang = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', sekarang);
        try {
            localStorage.setItem('tema', sekarang);
        } catch (err) {
            // penyimpanan diblokir: tema tetap berubah untuk sesi ini
        }
    });

    // ---------- 2. Cek file saat dipilih ----------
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

    // ---------- 3. Fetch API untuk form ber-class form-ajax ----------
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
            const data = await res.json().catch(function () { return {}; });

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

    // ---------- 4. Animasi halus ----------
    function hitungNaik() {
        document.querySelectorAll('[data-count]').forEach(function (el) {
            const target = parseInt(el.getAttribute('data-count'), 10) || 0;
            if (kurangiGerak || target === 0) {
                el.textContent = target;
                return;
            }
            const durasi = 900;
            const mulai = performance.now();
            function langkah(t) {
                const p = Math.min(1, (t - mulai) / durasi);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) {
                    requestAnimationFrame(langkah);
                }
            }
            requestAnimationFrame(langkah);
        });
    }

    function munculSaatDigulir() {
        const daftar = document.querySelectorAll('.reveal');
        if (!daftar.length) {
            return;
        }
        if (!('IntersectionObserver' in window) || kurangiGerak) {
            daftar.forEach(function (el) { el.classList.add('show'); });
            return;
        }
        const pengamat = new IntersectionObserver(function (entri) {
            entri.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('show');
                    pengamat.unobserve(en.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        daftar.forEach(function (el) { pengamat.observe(el); });
    }

    function bayanganNavbar() {
        const nav = document.querySelector('.app-nav');
        if (!nav) {
            return;
        }
        const atur = function () { nav.classList.toggle('scrolled', window.scrollY > 6); };
        window.addEventListener('scroll', atur, { passive: true });
        atur();
    }

    document.addEventListener('DOMContentLoaded', function () {
        // pesan sukses dari aksi AJAX sebelum halaman dimuat ulang
        const pesan = sessionStorage.getItem('flash');
        const main = document.querySelector('main');
        if (pesan && main) {
            sessionStorage.removeItem('flash');
            const div = document.createElement('div');
            div.className = 'alert alert-success';
            div.textContent = pesan;
            main.prepend(div);
        }

        hitungNaik();
        munculSaatDigulir();
        bayanganNavbar();
    });
})();
