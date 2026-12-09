@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    @php $me = auth()->user(); @endphp
    <div class="mb-3">
        <h1 class="h4 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">
            @if($me->isAdmin())
                Ringkasan seluruh permintaan.
            @elseif($me->isDeveloper())
                Ringkasan permintaan yang ditugaskan kepada Anda.
            @else
                Ringkasan permintaan {{ $me->perangkatDaerah?->nama }}.
            @endif
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm h-100 border-start border-4 border-dark">
                <div class="card-body">
                    <div class="text-muted small">Total</div>
                    <div class="fs-2 fw-semibold">{{ $total }}</div>
                </div>
            </div>
        </div>
        @foreach(\App\Support\Tampilan::STATUS as $kode => $info)
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('permintaan.index', ['status' => $kode]) }}" class="text-decoration-none text-body">
                    <div class="card shadow-sm h-100 border-start border-4 border-{{ $info[1] }}">
                        <div class="card-body">
                            <div class="text-muted small">{{ $info[0] }}</div>
                            <div class="fs-2 fw-semibold">{{ $perStatus[$kode] ?? 0 }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    @if($me->isAdmin())
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold">Per Perangkat Daerah</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead><tr><th>Perangkat daerah</th><th>Jenis</th><th class="text-end">Permintaan</th></tr></thead>
                            <tbody>
                            @foreach($perPd as $pd)
                                <tr>
                                    <td>{{ $pd->nama }}</td>
                                    <td>{{ ucfirst($pd->jenis) }}</td>
                                    <td class="text-end">{{ $pd->permintaan_count }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-semibold">Per Prioritas</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead><tr><th>Prioritas</th><th class="text-end">Permintaan</th></tr></thead>
                            <tbody>
                            @foreach(\App\Support\Tampilan::PRIORITAS as $kode => $info)
                                <tr>
                                    <td><span class="badge text-bg-{{ $info[1] }}">{{ $info[0] }}</span></td>
                                    <td class="text-end">{{ $perPrioritas[$kode] ?? 0 }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td><span class="text-muted">Belum ditetapkan</span></td>
                                <td class="text-end">{{ $perPrioritas['belum'] ?? 0 }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
