<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#2563eb">
{{-- Pasang tema lebih awal supaya halaman tidak berkedip saat dimuat --}}
<script>
    (function () {
        var tema = null;
        try { tema = localStorage.getItem('tema'); } catch (e) {}
        if (!tema) {
            tema = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        document.documentElement.setAttribute('data-bs-theme', tema);
        document.documentElement.classList.add('js');
    })();
</script>
<link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
