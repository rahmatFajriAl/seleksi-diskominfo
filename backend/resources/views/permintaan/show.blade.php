@extends('layouts.app')
@section('judul', $permintaan->nomor)

@php
    $u = auth()->user();
    $milikDeveloper = $u->isDeveloper() && $permintaan->developer_id === $u->id;
@endphp

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <div class="text-muted small">{{ $permintaan->nomor }}</div>
        <h1 class="h4 mb-1">{{ $permintaan->judul }}</h1>
        <x-status-badge :status="$permintaan->status" />
        <x-prioritas-badge :prioritas="$permintaan->prioritas" />
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('permintaan.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        @can('update', $permintaan)
            <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Ubah</a>
        @endcan
        @can('delete', $permintaan)
            <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}"
                  onsubmit="return confirm('Hapus permintaan ini? Tindakan tidak dapat dibatalkan.')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i> Hapus</button>
            </form>
        @endcan
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach</ul>
    </div>
@endif
<div id="pesan-ajax" class="alert alert-danger d-none"></div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Data permintaan</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Jenis</dt><dd class="col-sm-8">{{ \App\Support\Label::jenis($permintaan->jenis) }}</dd>
                    <dt class="col-sm-4">Perangkat daerah</dt><dd class="col-sm-8">{{ $permintaan->perangkatDaerah?->nama }}</dd>
                    <dt class="col-sm-4">Pemohon</dt><dd class="col-sm-8">{{ $permintaan->pemohon?->nama }}</dd>
                    <dt class="col-sm-4">Developer</dt><dd class="col-sm-8">{{ $permintaan->developer?->nama ?? 'Belum ditugaskan' }}</dd>
                    <dt class="col-sm-4">Target tanggal</dt><dd class="col-sm-8">{{ $permintaan->target_tanggal?->format('d/m/Y') }}</dd>
                    <dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8" style="white-space: pre-line;">{{ $permintaan->deskripsi }}</dd>
                </dl>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Lampiran</div>
            <ul class="list-group list-group-flush">
                @forelse ($permintaan->lampiran as $l)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-paperclip"></i> {{ $l->nama_file }} <span class="text-muted small">({{ number_format($l->ukuran / 1024, 0) }} KB)</span></span>
                        <a href="{{ route('lampiran.unduh', $l) }}" class="btn btn-sm btn-outline-primary">Unduh</a>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada lampiran.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Panel aksi: hanya tampilan. Penegakan aturan tetap di server (PermintaanWorkflow). --}}
        @if ($u->isAdmin() && $permintaan->status === 'diajukan')
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Verifikasi permintaan</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan.status', $permintaan) }}" class="form-ajax">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diverifikasi">
                        <button class="btn btn-info w-100" type="submit">Verifikasi</button>
                    </form>
                    <hr>
                    <form method="POST" action="{{ route('permintaan.status', $permintaan) }}" class="form-ajax needs-validation" novalidate>
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="ditolak">
                        <label for="alasan" class="form-label">Alasan penolakan</label>
                        <textarea id="alasan" name="catatan" rows="3" maxlength="1000" required class="form-control mb-2"></textarea>
                        <div class="invalid-feedback">Alasan penolakan wajib diisi.</div>
                        <button class="btn btn-danger w-100" type="submit">Tolak</button>
                    </form>
                </div>
            </div>
        @elseif ($u->isAdmin() && $permintaan->status === 'diverifikasi')
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Tetapkan prioritas dan developer</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan.status', $permintaan) }}" class="form-ajax needs-validation" novalidate>
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="disetujui">
                        <div class="mb-3">
                            <label for="prioritas" class="form-label">Prioritas</label>
                            <select id="prioritas" name="prioritas" required class="form-select">
                                <option value="">Pilih prioritas...</option>
                                @foreach (\App\Support\Label::PRIORITAS as $kode => [$label])
                                    <option value="{{ $kode }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Prioritas wajib dipilih.</div>
                        </div>
                        <div class="mb-3">
                            <label for="developer_id" class="form-label">Developer</label>
                            <select id="developer_id" name="developer_id" required class="form-select">
                                <option value="">Pilih developer...</option>
                                @foreach ($developers as $dev)
                                    <option value="{{ $dev->id }}">{{ $dev->nama }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Developer wajib dipilih.</div>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Setujui</button>
                    </form>
                </div>
            </div>
        @elseif ($milikDeveloper && $permintaan->status === 'disetujui')
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Mulai pengerjaan</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan.status', $permintaan) }}" class="form-ajax">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="dikerjakan">
                        <button class="btn btn-warning w-100" type="submit">Mulai Dikerjakan</button>
                    </form>
                </div>
            </div>
        @elseif ($milikDeveloper && $permintaan->status === 'dikerjakan')
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Catatan progres</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan.catatan', $permintaan) }}" class="form-ajax needs-validation" novalidate>
                        @csrf
                        <textarea name="catatan" rows="3" maxlength="1000" required class="form-control mb-2" placeholder="Tulis perkembangan pekerjaan..."></textarea>
                        <div class="invalid-feedback">Catatan progres wajib diisi.</div>
                        <button class="btn btn-outline-primary w-100" type="submit">Tambah Catatan</button>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold">Selesaikan pekerjaan</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permintaan.status', $permintaan) }}" class="form-ajax needs-validation" novalidate>
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <label for="catatan-selesai" class="form-label">Catatan penyelesaian</label>
                        <textarea id="catatan-selesai" name="catatan" rows="3" maxlength="1000" required class="form-control mb-2"></textarea>
                        <div class="invalid-feedback">Catatan penyelesaian wajib diisi.</div>
                        <button class="btn btn-success w-100" type="submit">Tandai Selesai</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat status</div>
            <div class="card-body">
                <ul class="timeline list-unstyled mb-0">
                    @foreach ($permintaan->riwayat as $r)
                        <li>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                @if ($r->status_dari === $r->status_ke)
                                    <span class="badge bg-light text-dark border">Catatan progres</span>
                                @else
                                    @if ($r->status_dari) <x-status-badge :status="$r->status_dari" /> <i class="bi bi-arrow-right small"></i> @endif
                                    <x-status-badge :status="$r->status_ke" />
                                @endif
                            </div>
                            @if ($r->catatan) <div class="mt-1">{{ $r->catatan }}</div> @endif
                            <div class="small text-muted">{{ $r->user?->nama }} &middot; {{ $r->waktu?->format('d/m/Y H:i') }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
