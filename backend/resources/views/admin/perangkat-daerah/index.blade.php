@extends('layouts.app')
@section('judul', 'Perangkat Daerah')

@push('css')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Data Perangkat Daerah</h1>
    <a href="{{ route('admin.perangkat-daerah.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Perangkat Daerah</a>
</div>

@if ($errors->has('hapus'))
    <div class="alert alert-danger">{{ $errors->first('hapus') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel-master" class="table table-striped align-middle w-100">
                <thead>
                    <tr><th>Kode</th><th>Nama</th><th>Jenis</th><th class="text-end">Pengguna</th><th class="text-end">Permintaan</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($daftar as $pd)
                    <tr>
                        <td>{{ $pd->kode }}</td>
                        <td>{{ $pd->nama }}</td>
                        <td>{{ \App\Support\Label::JENIS_PD[$pd->jenis] ?? $pd->jenis }}</td>
                        <td class="text-end">{{ $pd->users_count }}</td>
                        <td class="text-end">{{ $pd->permintaan_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.perangkat-daerah.edit', $pd) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('admin.perangkat-daerah.destroy', $pd) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus perangkat daerah ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
@include('admin._datatable')
@endpush
