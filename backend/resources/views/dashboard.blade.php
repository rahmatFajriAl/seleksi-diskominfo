@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
@php
    $ikonStatus = ['diajukan' => 'send', 'diverifikasi' => 'patch-check', 'ditolak' => 'x-octagon', 'disetujui' => 'hand-thumbs-up', 'dikerjakan' => 'tools', 'selesai' => 'check2-all'];
@endphp

<div class="greeting">
    <div>
        <h1 class="h4 mb-1">Dashboard</h1>
        <div class="text-muted">Halo, {{ auth()->user()->nama }}. Berikut ringkasan permintaan
            @if (auth()->user()->isOperator()) perangkat daerah Anda @elseif (auth()->user()->isDeveloper()) yang ditugaskan kepada Anda @else seluruh perangkat daerah @endif.
        </div>
    </div>
    <div class="tanggal"><i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}</div>
</div>

<div class="row g-3 mb-4">
    @foreach (\App\Support\Label::STATUS as $kode => [$label, $warna])
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('permintaan.index', ['status' => $kode]) }}" class="stat-card stat-{{ $kode }}" style="--i: {{ $loop->index }}">
                <span class="stat-icon"><i class="bi bi-{{ $ikonStatus[$kode] }}"></i></span>
                <div class="stat-num" data-count="{{ $perStatus[$kode] ?? 0 }}">{{ $perStatus[$kode] ?? 0 }}</div>
                <div class="stat-label">{{ $label }}</div>
            </a>
        </div>
    @endforeach
</div>

<p class="text-muted">Total permintaan: <strong class="text-body">{{ $total }}</strong></p>

@if (auth()->user()->isAdmin())
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-buildings me-1"></i> Permintaan per perangkat daerah</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Perangkat daerah</th><th class="text-end">Jumlah</th><th style="width:35%"></th></tr></thead>
                        <tbody>
                        @php $maks = max(1, $perPerangkatDaerah->max('permintaan_count')); @endphp
                        @foreach ($perPerangkatDaerah as $pd)
                            <tr>
                                <td>{{ $pd->nama }}</td>
                                <td class="text-end fw-semibold">{{ $pd->permintaan_count }}</td>
                                <td>
                                    <div class="progress">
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
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-bar-chart-line me-1"></i> Permintaan per prioritas</div>
                <ul class="list-group list-group-flush">
                    @foreach (\App\Support\Label::PRIORITAS as $kode => [$label, $warna])
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-{{ $warna }}">{{ $label }}</span>
                            <strong class="fs-5" data-count="{{ $perPrioritas[$kode] ?? 0 }}">{{ $perPrioritas[$kode] ?? 0 }}</strong>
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

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> Pembaruan terbaru</span>
        <a href="{{ route('permintaan.index') }}" class="small text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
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
