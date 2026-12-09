@extends('layouts.app')
@php $ubah = $pd->exists; @endphp
@section('judul', $ubah ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah')

@section('isi')
<h1 class="h4 mb-3">{{ $ubah ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate
              action="{{ $ubah ? route('admin.perangkat-daerah.update', $pd) : route('admin.perangkat-daerah.store') }}">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="150" required
                       value="{{ old('nama', $pd->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                <div class="invalid-feedback">{{ $errors->first('nama') ?: 'Nama wajib diisi.' }}</div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode" class="form-label">Kode</label>
                    <input type="text" id="kode" name="kode" maxlength="20" required pattern="[A-Za-z0-9_\-]+"
                           value="{{ old('kode', $pd->kode) }}" class="form-control @error('kode') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('kode') ?: 'Kode wajib diisi (huruf, angka, strip, garis bawah).' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jenis" class="form-label">Jenis</label>
                    <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
                        <option value="">Pilih jenis...</option>
                        @foreach (\App\Support\Label::JENIS_PD as $kode => $label)
                            <option value="{{ $kode }}" @selected(old('jenis', $pd->jenis) === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->first('jenis') ?: 'Jenis wajib dipilih.' }}</div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.perangkat-daerah.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
