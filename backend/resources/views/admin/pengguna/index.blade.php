@extends('layouts.app')
@section('judul', 'Pengguna')

@push('css')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Data Pengguna</h1>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>

@if ($errors->has('hapus'))
    <div class="alert alert-danger">{{ $errors->first('hapus') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel-master" class="table table-striped align-middle w-100">
                <thead>
                    <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Perangkat daerah</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($pengguna as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->username }}</td>
                        <td>{{ \App\Support\Label::PERAN[$p->peran] ?? $p->peran }}</td>
                        <td>{{ $p->perangkatDaerah?->nama ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pengguna.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus pengguna ini?')">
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
