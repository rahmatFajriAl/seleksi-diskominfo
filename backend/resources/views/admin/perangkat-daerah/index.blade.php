@extends('layouts.app')

@section('judul', 'Perangkat Daerah')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Data Perangkat Daerah</h1>
        <a href="{{ route('admin.perangkat-daerah.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr><th>Nama</th><th>Kode</th><th>Jenis</th><th class="text-end">Pengguna</th><th class="text-end">Permintaan</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse($data as $pd)
                    <tr>
                        <td>{{ $pd->nama }}</td>
                        <td>{{ $pd->kode }}</td>
                        <td>{{ ucfirst($pd->jenis) }}</td>
                        <td class="text-end">{{ $pd->users_count }}</td>
                        <td class="text-end">{{ $pd->permintaan_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.perangkat-daerah.edit', $pd) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.perangkat-daerah.destroy', $pd) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus perangkat daerah ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
            <div class="card-footer bg-white">{{ $data->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
