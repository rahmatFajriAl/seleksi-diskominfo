<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('judul', 'Beranda') | Permintaan Aplikasi Diskominfo</title>
    @stack('css')
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
@auth
    <nav class="navbar navbar-expand-lg app-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('dashboard') }}">
                <span class="brand-mark"><i class="bi bi-clipboard-check"></i></span>
                <span>Permintaan Aplikasi</span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-last">
                @include('partials.tombol-tema')
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                        aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto mt-3 mt-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}" href="{{ route('permintaan.index') }}"><i class="bi bi-list-check me-1"></i> Permintaan</a>
                    </li>
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}" href="{{ route('admin.pengguna.index') }}"><i class="bi bi-people me-1"></i> Pengguna</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.perangkat-daerah.*') ? 'active' : '' }}" href="{{ route('admin.perangkat-daerah.index') }}"><i class="bi bi-buildings me-1"></i> Perangkat Daerah</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-3 mt-3 mt-lg-0 me-lg-3">
                    <div class="user-chip">
                        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                        <div>
                            <div class="nama">{{ auth()->user()->nama }}</div>
                            <div class="peran">{{ \App\Support\Label::PERAN[auth()->user()->peran] ?? auth()->user()->peran }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth

<main class="container app-main">
    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @yield('isi')
</main>

<footer class="app-footer">
    <div class="container">&copy; {{ date('Y') }} Diskominfo Kabupaten Lampung Utara &middot; Prototipe seleksi, seluruh data fiktif</div>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('js')
</body>
</html>
