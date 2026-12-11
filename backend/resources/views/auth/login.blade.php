<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Masuk | Permintaan Aplikasi Diskominfo</title>
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
<div class="auth-grid">
    <aside class="auth-side">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold position-relative">
            <span class="brand-mark" style="background: rgba(255,255,255,.2); box-shadow: none;"><i class="bi bi-clipboard-check"></i></span>
            Permintaan Aplikasi
        </a>
        <div class="position-relative">
            <h2 class="fw-bold mb-3" style="font-size: 2.1rem; letter-spacing: -.02em;">Satu tempat untuk semua permintaan aplikasi perangkat daerah.</h2>
            <ul class="auth-points">
                <li><i class="bi bi-send"></i><span>Ajukan permintaan dari web, pantau dari ponsel.</span></li>
                <li><i class="bi bi-shield-check"></i><span>Hak akses ketat: setiap peran hanya melihat yang menjadi haknya.</span></li>
                <li><i class="bi bi-clock-history"></i><span>Setiap perubahan status tercatat lengkap di riwayat.</span></li>
            </ul>
        </div>
        <div class="small opacity-75 position-relative">Dinas Komunikasi dan Informatika &middot; Kabupaten Lampung Utara</div>
    </aside>

    <section class="auth-form-wrap">
        <div class="auth-theme">@include('partials.tombol-tema')</div>

        <div class="auth-card">
            <div class="text-center d-lg-none mb-4">
                <span class="brand-mark mx-auto mb-2" style="width:52px;height:52px;font-size:1.6rem;"><i class="bi bi-clipboard-check"></i></span>
                <div class="fw-bold">Permintaan Aplikasi</div>
                <div class="small text-muted">Dinas Komunikasi dan Informatika</div>
            </div>

            <h1 class="h3 fw-bold mb-1">Masuk</h1>
            <p class="text-muted mb-4">Gunakan akun yang diberikan oleh admin Diskominfo.</p>

            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="username" name="username" value="{{ old('username') }}"
                                       class="form-control @error('username') is-invalid @enderror"
                                       required maxlength="150" autocomplete="username" autofocus>
                                <div class="invalid-feedback">{{ $errors->first('username') ?: 'Username wajib diisi.' }}</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required autocomplete="current-password">
                                <div class="invalid-feedback">{{ $errors->first('password') ?: 'Password wajib diisi.' }}</div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                            <label class="form-check-label" for="ingat">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke halaman utama</a>
            </div>
        </div>
    </section>
</div>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
