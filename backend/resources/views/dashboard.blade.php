@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
<h1 class="h4 mb-3">Dashboard</h1>

<div class="row g-3 mb-4">
    @foreach (\App\Support\Label::STATUS as $kode => [$label, $warna])
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('permintaan.index', ['status' => $kode]) }}" class="text-decoration-none">
                <div class="card h-100 border-{{ $warna }} shadow-sm kartu-status">
                    <div class="card-body py-3">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fs-2 fw-semibold text-{{ $warna === 'warning' || $warna === 'info' ? 'dark' : $warna }}">{{ $perStatus[$kode] ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<p class="text-muted">
    Total permintaan
    @if (auth()->user()->isOperator()) perangkat daerah Anda @elseif (auth()->user()->isDeveloper()) yang ditugaskan kepada Anda @endif:
    <strong>{{ $total }}</strong>
</p>

@if (auth()->user()->isAdmin())
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Permintaan per perangkat daerah</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Perangkat daerah</th><th class="text-end">Jumlah</th><th style="width:35%"></th></tr></thead>
                        <tbody>
                        @php $maks = max(1, $perPerangkatDaerah->max('permintaan_count')); @endphp
                        @foreach ($perPerangkatDaerah as $pd)
                            <tr>
                                <td>{{ $pd->nama }}</td>
                                <td class="text-end">{{ $pd->permintaan_count }}</td>
                                <td>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ round($pd->permintaan_count / $maks * 100) }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Permintaan per prioritas</div>
                <ul class="list-group list-group-flush">
                    @foreach (\App\Support\Label::PRIORITAS as $kode => [$label, $warna])
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-{{ $warna }}">{{ $label }}</span>
                            <strong>{{ $perPrioritas[$kode] ?? 0 }}</strong>
                        </li>
                    @endforeach
                    <li class="list-group-item d-flex justify-content-between align-items-center text-muted">
                        <span>Belum diberi prioritas</span>
                        <strong>{{ $belumPrioritas }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Pembaruan terbaru</span>
        <a href="{{ route('permintaan.index') }}" class="small">Lihat semua</a>
    </div>
    <div class="list-group list-group-flush">
        @forelse ($terbaru as $p)
            <a href="{{ route('permintaan.show', $p) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="fw-semibold">{{ $p->judul }}</div>
                        <div class="small text-muted">{{ $p->nomor }} &middot; {{ $p->perangkatDaerah?->nama }}</div>
                    </div>
                    <x-status-badge :status="$p->status" />
                </div>
            </a>
        @empty
            <div class="list-group-item text-muted">Belum ada permintaan.</div>
        @endforelse
    </div>
</div>
@endsection
