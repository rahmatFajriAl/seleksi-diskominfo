<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') | Permintaan Aplikasi Diskominfo</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container text-center py-5">
    <div class="display-1 fw-bold text-primary">@yield('kode')</div>
    <h1 class="h4 mb-3">@yield('judul')</h1>
    <p class="text-muted">@yield('pesan')</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
</div>
</body>
</html>
