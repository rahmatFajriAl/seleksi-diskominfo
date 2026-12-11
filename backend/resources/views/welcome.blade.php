<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Selamat Datang | Permintaan Aplikasi Diskominfo</title>
    <meta name="description" content="Sistem pengelolaan permintaan pengembangan aplikasi perangkat daerah, Diskominfo Kabupaten Lampung Utara.">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>

{{-- ================= NAVBAR ================= --}}
<nav class="navbar navbar-expand-lg land-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
            <span class="brand-mark" style="background: rgba(255,255,255,.2); box-shadow: none;"><i class="bi bi-clipboard-check"></i></span>
            Permintaan Aplikasi
        </a>
        <div class="d-flex align-items-center gap-2 order-lg-last">
            @include('partials.tombol-tema')
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuLanding"
                    aria-controls="menuLanding" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-2 text-white"></i>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="menuLanding">
            <ul class="navbar-nav mx-lg-auto mt-3 mt-lg-0 gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#alur">Alur</a></li>
                <li class="nav-item"><a class="nav-link" href="#peran">Peran</a></li>
            </ul>
            <div class="mt-3 mt-lg-0 me-lg-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm px-3">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm px-3">Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ================= HERO ================= --}}
<header class="hero">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-chip"><i class="bi bi-building"></i> Dinas Komunikasi dan Informatika &middot; Kabupaten Lampung Utara</span>
                <h1>Selamat Datang di <span class="hero-hl">Sistem Permintaan Aplikasi</span> Perangkat Daerah</h1>
                <p class="lead mb-4">Ajukan, verifikasi, dan pantau pengembangan aplikasi perangkat daerah dalam satu tempat. Semua tercatat rapi, dari pengajuan sampai selesai, dan bisa dipantau lewat web maupun ponsel.</p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-hero btn-lg">Buka Dashboard <i class="bi bi-arrow-right ms-1"></i></a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-hero btn-lg">Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i></a>
                    @endauth
                    <a href="#alur" class="btn btn-ghost btn-lg">Lihat alur kerja</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="mock">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small opacity-75">REQ-2026-0012</span>
                        <span class="badge text-bg-warning">Dikerjakan</span>
                    </div>
                    <div class="fw-bold fs-5">Aplikasi antrean layanan kecamatan</div>
                    <div class="small opacity-75">Kecamatan Contoh &middot; Prioritas Tinggi</div>

                    <div class="mock-steps">
                        <span class="done"></span><i class="fill"></i>
                        <span class="done"></span><i class="fill"></i>
                        <span class="done"></span><i class="fill"></i>
                        <span class="now"></span><i></i>
                        <span></span>
                    </div>

                    <div class="mock-row"><i class="bi bi-check-circle-fill text-success"></i> Diverifikasi oleh Admin Diskominfo</div>
                    <div class="mock-row"><i class="bi bi-person-badge"></i> Ditugaskan ke Developer Satu</div>
                    <div class="mock-row"><i class="bi bi-journal-text"></i> Catatan progres: rancangan selesai</div>

                    <div class="mock-float"><i class="bi bi-phone text-primary"></i> Terpantau di aplikasi Android</div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ================= STATISTIK RINGKAS (fakta sistem, bukan data) ================= --}}
<section class="stats-strip">
    <div class="container">
        <div class="row g-3">
            @foreach ([['3', 'Peran pengguna'], ['6', 'Status permintaan'], ['2', 'Platform: Web & Android'], ['100%', 'Perubahan status tercatat']] as $i => [$n, $t])
                <div class="col-6 col-lg-3 reveal" style="--d: {{ $i * 90 }}ms">
                    <div class="mini-stat">
                        <div class="n">{{ $n }}</div>
                        <div class="t">{{ $t }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= FITUR ================= --}}
<section class="section" id="fitur">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="eyebrow mb-2">Fitur</div>
            <h2 class="section-title">Semua yang dibutuhkan untuk mengelola permintaan</h2>
        </div>
        <div class="row g-4">
            @foreach ([
                ['send', 'Pengajuan terpusat', 'Operator mengisi formulir lengkap dengan jenis, deskripsi, target waktu, dan lampiran. Nomor permintaan dibuat otomatis.'],
                ['patch-check', 'Verifikasi dan prioritas', 'Admin memeriksa, menolak dengan alasan, atau menyetujui lengkap dengan prioritas rendah, sedang, atau tinggi.'],
                ['person-badge', 'Penugasan developer', 'Setiap permintaan yang disetujui ditugaskan ke satu developer yang bertanggung jawab sampai selesai.'],
                ['clock-history', 'Riwayat lengkap', 'Siapa, kapan, dari status apa ke status apa, dan catatannya. Semua jejak tersimpan dan tidak bisa dihapus.'],
                ['shield-lock', 'Akses sesuai peran', 'Aturan ditegakkan di server. Operator tidak bisa melihat data perangkat daerah lain.'],
                ['phone', 'Pantau dari ponsel', 'Aplikasi Android menampilkan daftar, status berwarna, dan riwayat permintaan secara langsung.'],
            ] as $i => [$ikon, $judul, $isi])
                <div class="col-md-6 col-lg-4 reveal" style="--d: {{ ($i % 3) * 90 }}ms">
                    <div class="feat">
                        <div class="feat-icon"><i class="bi bi-{{ $ikon }}"></i></div>
                        <h3>{{ $judul }}</h3>
                        <p>{{ $isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= ALUR ================= --}}
<section class="section pt-0" id="alur">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="eyebrow mb-2">Alur kerja</div>
            <h2 class="section-title">Dari pengajuan sampai selesai</h2>
        </div>
        <div class="flow">
            @foreach ([
                ['diajukan', 'send', 'Diajukan', 'Operator perangkat daerah mengajukan permintaan.'],
                ['diverifikasi', 'patch-check', 'Diverifikasi', 'Admin Diskominfo memeriksa. Bila tidak sesuai, ditolak dengan alasan.'],
                ['disetujui', 'hand-thumbs-up', 'Disetujui', 'Prioritas ditetapkan dan developer ditugaskan.'],
                ['dikerjakan', 'tools', 'Dikerjakan', 'Developer mengerjakan dan menulis catatan progres.'],
                ['selesai', 'check2-all', 'Selesai', 'Pekerjaan diserahkan dengan catatan penyelesaian.'],
            ] as $i => [$kelas, $ikon, $judul, $isi])
                <div class="flow-step reveal" style="--d: {{ $i * 110 }}ms">
                    <div class="flow-dot stat-{{ $kelas }}"><i class="bi bi-{{ $ikon }}"></i></div>
                    <div>
                        <h3>{{ $judul }}</h3>
                        <p>{{ $isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PERAN ================= --}}
<section class="section pt-0" id="peran">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="eyebrow mb-2">Peran</div>
            <h2 class="section-title">Tiga peran, tugas yang jelas</h2>
        </div>
        <div class="row g-4">
            @foreach ([
                ['Operator perangkat daerah', 'building', ['Mengajukan dan mengubah permintaan miliknya', 'Memantau status dan riwayat', 'Hanya melihat data perangkat daerahnya']],
                ['Admin Diskominfo', 'person-gear', ['Memverifikasi atau menolak permintaan', 'Menetapkan prioritas dan menugaskan developer', 'Mengelola pengguna dan perangkat daerah']],
                ['Developer', 'kanban', ['Melihat permintaan yang ditugaskan', 'Mengerjakan, menulis catatan progres', 'Menyelesaikan dengan catatan penyelesaian']],
            ] as $i => [$nama, $ikon, $daftar])
                <div class="col-md-4 reveal" style="--d: {{ $i * 100 }}ms">
                    <div class="role-card">
                        <div class="feat-icon"><i class="bi bi-{{ $ikon }}"></i></div>
                        <h3 class="h5 fw-bold">{{ $nama }}</h3>
                        <ul>
                            @foreach ($daftar as $butir)
                                <li>{{ $butir }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= AJAKAN ================= --}}
<section class="pb-5">
    <div class="container">
        <div class="cta-band reveal">
            <div class="blob blob-1" style="opacity:.3"></div>
            <div class="position-relative">
                <h2 class="mb-2">Siap mengelola permintaan dengan lebih rapi?</h2>
                <p class="opacity-90 mb-4">Masuk dengan akun Anda untuk mulai mengajukan atau memantau permintaan.</p>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-hero btn-lg">Buka Dashboard <i class="bi bi-arrow-right ms-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-hero btn-lg">Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i></a>
                @endauth
            </div>
        </div>
    </div>
</section>

<footer class="land-footer">
    <div class="container">&copy; {{ date('Y') }} Diskominfo Kabupaten Lampung Utara &middot; Prototipe untuk keperluan seleksi, seluruh data bersifat fiktif.</div>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>
