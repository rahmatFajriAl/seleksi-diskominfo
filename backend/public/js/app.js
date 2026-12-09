(function () {
    'use strict';

    var meta = document.querySelector('meta[name="csrf-token"]');
    var csrf = meta ? meta.content : '';

    // ---- Pesan sukses setelah aksi AJAX (halaman dimuat ulang untuk menyegarkan riwayat) ----
    try {
        var pesan = sessionStorage.getItem('flash');
        var wadah = document.getElementById('flash-js');
        if (pesan && wadah) {
            var el = document.createElement('div');
            el.className = 'alert alert-success alert-dismissible fade show';
            el.setAttribute('role', 'alert');
            el.textContent = pesan;
            var x = document.createElement('button');
            x.type = 'button';
            x.className = 'btn-close';
            x.setAttribute('data-bs-dismiss', 'alert');
            x.setAttribute('aria-label', 'Tutup');
            el.appendChild(x);
            wadah.appendChild(el);
        }
        sessionStorage.removeItem('flash');
    } catch (e) { /* sessionStorage tidak tersedia: abaikan */ }

    // ---- Validasi sisi klien (Bootstrap) ----
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ---- Validasi tipe & ukuran lampiran di sisi klien (server tetap memvalidasi ulang) ----
    document.querySelectorAll('input[type=file][data-maks-mb]').forEach(function (input) {
        var fb = input.parentElement.querySelector('.invalid-feedback');
        if (fb) { fb.dataset.awal = fb.textContent; }

        input.addEventListener('change', function () {
            input.setCustomValidity('');
            input.classList.remove('is-invalid');
            if (fb && fb.dataset.awal !== undefined) { fb.textContent = fb.dataset.awal; }

            var f = input.files && input.files[0];
            if (!f) { return; }

            var maks = parseFloat(input.dataset.maksMb) * 1024 * 1024;
            var msg = '';
            if (!/\.(pdf|jpe?g|png)$/i.test(f.name)) {
                msg = 'Lampiran harus berupa file PDF, JPG, atau PNG.';
            } else if (f.size > maks) {
                msg = 'Ukuran lampiran maksimal ' + input.dataset.maksMb + ' MB.';
            }

            if (msg) {
                input.setCustomValidity(msg);
                input.classList.add('is-invalid');
                if (fb) { fb.textContent = msg; }
            }
        });
    });

    // ---- Aksi status lewat AJAX/Fetch (form.form-status) ----
    function bersihkan(form) {
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
        form.querySelectorAll('[data-galat]').forEach(function (el) { el.classList.remove('d-block'); });
        var um = form.querySelector('.galat-umum');
        if (um) { um.classList.add('d-none'); um.textContent = ''; }
    }

    function tampilkanGalat(form, j) {
        var um = form.querySelector('.galat-umum');
        if (um) {
            um.textContent = (j && j.message) ? j.message : 'Terjadi kesalahan. Coba lagi.';
            um.classList.remove('d-none');
        }
        if (j && j.errors) {
            Object.keys(j.errors).forEach(function (field) {
                var input = form.querySelector('[name="' + field + '"]');
                var fb = form.querySelector('[data-galat="' + field + '"]');
                if (input) { input.classList.add('is-invalid'); }
                if (fb) { fb.textContent = j.errors[field][0]; fb.classList.add('d-block'); }
            });
        }
    }

    document.querySelectorAll('form.form-status').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            bersihkan(form);

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            var tombol = form.querySelector('button[type=submit]');
            if (tombol) { tombol.disabled = true; }

            var body = {};
            new FormData(form).forEach(function (v, k) { body[k] = v; });
            if (form.dataset.status) { body.status = form.dataset.status; }

            fetch(form.getAttribute('action'), {
                method: form.dataset.method || 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(body)
            }).then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (j) {
                    return { ok: res.ok, data: j };
                });
            }).then(function (hasil) {
                if (hasil.ok) {
                    try { sessionStorage.setItem('flash', hasil.data.message || 'Berhasil.'); } catch (e) { /* abaikan */ }
                    window.location.reload();
                    return;
                }
                tampilkanGalat(form, hasil.data);
                if (tombol) { tombol.disabled = false; }
            }).catch(function () {
                tampilkanGalat(form, { message: 'Tidak dapat terhubung ke server.' });
                if (tombol) { tombol.disabled = false; }
            });
        });
    });
})();
