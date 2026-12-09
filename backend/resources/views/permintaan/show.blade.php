@extends('layouts.app')

@section('judul', $permintaan->nomor)

@section('content')
    @php
        $me = auth()->user();
        $s = $permintaan->status;
        $urlStatus = route('permintaan.status', $permintaan);
        $adminDiajukan = $me->isAdmin() && $s === 'diajukan';
        $adminDiverifikasi = $me->isAdmin() && $s === 'diverifikasi';
        $devTugas = $me->isDeveloper() && $permintaan->developer_id === $me->id;
        $devMulai = $devTugas && $s === 'disetujui';
        $devKerja = $devTugas && $s === 'dikerjakan';
        $adaAksi = $adminDiajukan || $adminDiverifikasi || $devMulai || $devKerja;
        $alasanTolak = $permintaan->riwayat->where('status_ke', 'ditolak')->last()?->catatan;
    @endphp

    <div class="mb-3">
        <a href="{{ route('permintaan.index') }}" class="text-decoration-none">&larr; Daftar permintaan</a>
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2">
            <div>
                <div class="text-muted small">{{ $permintaan->nomor }}</div>
                <h1 class="h4 mb-1">{{ $permintaan->judul }}</h1>
                @include('partials.badge-status', ['status' => $s])
            </div>
            <div class="d-flex gap-2">
                @can('update', $permintaan)
                    <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                @endcan
                @can('delete', $permintaan)
                    <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}"
                          onsubmit="return confirm('Hapus permintaan ini? Tindakan tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    @if($s === 'ditolak' && $alasanTolak)
        <div class="alert alert-danger"><strong>Alasan penolakan:</strong> {{ $alasanTolak }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Data Permintaan</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Jenis</dt>
                        <dd class="col-sm-8">{{ \App\Support\Tampilan::jenis($permintaan->jenis) }}</dd>

                        <dt class="col-sm-4">Perangkat daerah</dt>
                        <dd class="col-sm-8">{{ $permintaan->perangkatDaerah->nama }}</dd>

                        <dt class="col-sm-4">Pemohon</dt>
                        <dd class="col-sm-8">{{ $permintaan->pemohon->nama }}</dd>

                        <dt class="col-sm-4">Prioritas</dt>
                        <dd class="col-sm-8">@include('partials.badge-prioritas', ['prioritas' => $permintaan->prioritas])</dd>

                        <dt class="col-sm-4">Developer</dt>
                        <dd class="col-sm-8">{{ $permintaan->developer?->nama ?? '-' }}</dd>

                        <dt class="col-sm-4">Target tanggal</dt>
                        <dd class="col-sm-8">{{ $permintaan->target_tanggal->translatedFormat('d M Y') }}</dd>

                        <dt class="col-sm-4">Diajukan</dt>
                        <dd class="col-sm-8">{{ $permintaan->created_at->translatedFormat('d M Y H:i') }}</dd>

                        <dt class="col-sm-4">Deskripsi</dt>
                        <dd class="col-sm-8">{!! nl2br(e($permintaan->deskripsi)) !!}</dd>

                        <dt class="col-sm-4">Lampiran</dt>
                        <dd class="col-sm-8">
                            @forelse($permintaan->lampiran as $l)
                                <div>
                                    <a href="{{ route('lampiran.unduh', $l) }}">{{ $l->nama_file }}</a>
                                    <span class="text-muted small">({{ number_format($l->ukuran / 1024, 1) }} KB)</span>
                                </div>
                            @empty
                                <span class="text-muted">Tidak ada lampiran</span>
                            @endforelse
                        </dd>
                    </dl>
                </div>
            </div>

            @if($adaAksi)
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Tindakan</div>
                    <div class="card-body">
                        @if($adminDiajukan)
                            <form class="form-status mb-4" action="{{ $urlStatus }}" data-status="diverifikasi" novalidate>
                                <div class="galat-umum alert alert-danger d-none"></div>
                                <button type="submit" class="btn btn-info">Verifikasi permintaan</button>
                            </form>
                            <hr>
                            <form class="form-status" action="{{ $urlStatus }}" data-status="ditolak" novalidate>
                                <label for="alasan" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                                <textarea id="alasan" name="catatan" rows="3" class="form-control" required></textarea>
                                <div class="invalid-feedback" data-galat="catatan">Alasan penolakan wajib diisi.</div>
                                <div class="galat-umum alert alert-danger d-none mt-2"></div>
                                <button type="submit" class="btn btn-danger mt-2">Tolak permintaan</button>
                            </form>
                        @endif

                        @if($adminDiverifikasi)
                            <form class="form-status" action="{{ $urlStatus }}" data-status="disetujui" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="prioritas" class="form-label">Prioritas <span class="text-danger">*</span></label>
                                        <select id="prioritas" name="prioritas" class="form-select" required>
                                            <option value="">Pilih prioritas</option>
                                            @foreach(\App\Support\Tampilan::PRIORITAS as $kode => $info)
                                                <option value="{{ $kode }}" @selected($permintaan->prioritas === $kode)>{{ $info[0] }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" data-galat="prioritas">Prioritas wajib dipilih.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="developer_id" class="form-label">Developer <span class="text-danger">*</span></label>
                                        <select id="developer_id" name="developer_id" class="form-select" required>
                                            <option value="">Pilih developer</option>
                                            @foreach($developers as $d)
                                                <option value="{{ $d->id }}" @selected($permintaan->developer_id === $d->id)>{{ $d->nama }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" data-galat="developer_id">Developer wajib dipilih.</div>
                                    </div>
                                </div>
                                <div class="galat-umum alert alert-danger d-none"></div>
                                <button type="submit" class="btn btn-warning">Setujui dan tugaskan</button>
                            </form>
                        @endif

                        @if($devMulai)
                            <form class="form-status" action="{{ $urlStatus }}" data-status="dikerjakan" novalidate>
                                <div class="galat-umum alert alert-danger d-none"></div>
                                <button type="submit" class="btn btn-primary">Mulai dikerjakan</button>
                            </form>
                        @endif

                        @if($devKerja)
                            <form class="form-status mb-4" action="{{ route('permintaan.catatan', $permintaan) }}" data-method="POST" novalidate>
                                <label for="progres" class="form-label">Catatan progres</label>
                                <textarea id="progres" name="catatan" rows="2" class="form-control" required></textarea>
                                <div class="invalid-feedback" data-galat="catatan">Catatan progres wajib diisi.</div>
                                <div class="galat-umum alert alert-danger d-none mt-2"></div>
                                <button type="submit" class="btn btn-outline-primary mt-2">Tambah catatan</button>
                            </form>
                            <hr>
                            <form class="form-status" action="{{ $urlStatus }}" data-status="selesai" novalidate>
                                <label for="selesai" class="form-label">Catatan penyelesaian <span class="text-danger">*</span></label>
                                <textarea id="selesai" name="catatan" rows="3" class="form-control" required></textarea>
                                <div class="invalid-feedback" data-galat="catatan">Catatan penyelesaian wajib diisi.</div>
                                <div class="galat-umum alert alert-danger d-none mt-2"></div>
                                <button type="submit" class="btn btn-success mt-2">Tandai selesai</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">Riwayat Status</div>
                <div class="card-body">
                    <ul class="timeline mb-0">
                        @foreach($permintaan->riwayat as $r)
                            <li>
                                <div class="small text-muted">{{ $r->waktu->translatedFormat('d M Y H:i') }} &middot; {{ $r->user->nama }}</div>
                                <div>
                                    @if($r->status_dari === $r->status_ke)
                                        <span class="badge text-bg-light border">Catatan progres</span>
                                    @else
                                        @if($r->status_dari)
                                            @include('partials.badge-status', ['status' => $r->status_dari])
                                            <span class="text-muted">&rarr;</span>
                                        @endif
                                        @include('partials.badge-status', ['status' => $r->status_ke])
                                    @endif
                                </div>
                                @if($r->catatan)
                                    <div class="mt-1">{{ $r->catatan }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
