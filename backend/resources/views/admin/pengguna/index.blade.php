@extends('layouts.app')

@section('judul', 'Pengguna')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Data Pengguna</h1>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Perangkat daerah</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse($data as $u)
                    <tr>
                        <td>{{ $u->nama }}</td>
                        <td>{{ $u->username }}</td>
                        <td>{{ $u->email ?? '-' }}</td>
                        <td><span class="badge text-bg-secondary">{{ ucfirst($u->peran) }}</span></td>
                        <td>{{ $u->perangkatDaerah?->nama ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            @endif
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
