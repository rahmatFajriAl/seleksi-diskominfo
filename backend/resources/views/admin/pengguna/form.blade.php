@extends('layouts.app')
@php $ubah = $pengguna->exists; @endphp
@section('judul', $ubah ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('isi')
<h1 class="h4 mb-3">{{ $ubah ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate
              action="{{ $ubah ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" id="nama" name="nama" maxlength="100" required
                           value="{{ old('nama', $pengguna->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('nama') ?: 'Nama wajib diisi.' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" required pattern="[A-Za-z0-9._\-]+"
                           value="{{ old('username', $pengguna->username) }}" class="form-control @error('username') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('username') ?: 'Username wajib diisi (huruf, angka, titik, garis bawah, strip).' }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-muted">(opsional)</span></label>
                    <input type="email" id="email" name="email" maxlength="150"
                           value="{{ old('email', $pengguna->email) }}" class="form-control @error('email') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('email') ?: 'Format email tidak valid.' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password @if ($ubah)<span class="text-muted">(kosongkan bila tidak diganti)</span>@endif</label>
                    <input type="password" id="password" name="password" minlength="8" maxlength="100" autocomplete="new-password"
                           @required(! $ubah) class="form-control @error('password') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('password') ?: 'Password wajib diisi (minimal 8 karakter).' }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="peran" class="form-label">Peran</label>
                    <select id="peran" name="peran" required class="form-select @error('peran') is-invalid @enderror">
                        <option value="">Pilih peran...</option>
                        @foreach (\App\Support\Label::PERAN as $kode => $label)
                            <option value="{{ $kode }}" @selected(old('peran', $pengguna->peran) === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->first('peran') ?: 'Peran wajib dipilih.' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="perangkat_daerah_id" class="form-label">Perangkat daerah <span class="text-muted">(wajib untuk operator)</span></label>
                    <select id="perangkat_daerah_id" name="perangkat_daerah_id" class="form-select @error('perangkat_daerah_id') is-invalid @enderror">
                        <option value="">-</option>
                        @foreach ($perangkatDaerah as $pd)
                            <option value="{{ $pd->id }}" @selected((string) old('perangkat_daerah_id', $pengguna->perangkat_daerah_id) === (string) $pd->id)>{{ $pd->nama }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->first('perangkat_daerah_id') ?: 'Perangkat daerah wajib dipilih untuk operator.' }}</div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
// client-side: perangkat daerah wajib bila peran = operator
(function () {
    const peran = document.getElementById('peran');
    const pd = document.getElementById('perangkat_daerah_id');
    const atur = () => { pd.required = peran.value === 'operator'; };
    peran.addEventListener('change', atur);
    atur();
})();
</script>
@endpush
