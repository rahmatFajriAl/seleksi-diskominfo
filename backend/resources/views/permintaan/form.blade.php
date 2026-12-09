@extends('layouts.app')
@php $ubah = $permintaan->exists; @endphp
@section('judul', $ubah ? 'Ubah Permintaan' : 'Ajukan Permintaan')

@section('isi')
<h1 class="h4 mb-3">{{ $ubah ? 'Ubah Permintaan ' . $permintaan->nomor : 'Ajukan Permintaan Baru' }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate
              action="{{ $ubah ? route('permintaan.update', $permintaan) : route('permintaan.store') }}">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" id="judul" name="judul" maxlength="200" required
                       value="{{ old('judul', $permintaan->judul) }}"
                       class="form-control @error('judul') is-invalid @enderror">
                <div class="invalid-feedback">{{ $errors->first('judul') ?: 'Judul wajib diisi (maksimal 200 karakter).' }}</div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jenis" class="form-label">Jenis permintaan</label>
                    <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
                        <option value="">Pilih jenis...</option>
                        @foreach (\App\Support\Label::JENIS as $kode => $label)
                            <option value="{{ $kode }}" @selected(old('jenis', $permintaan->jenis) === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">{{ $errors->first('jenis') ?: 'Jenis permintaan wajib dipilih.' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="target_tanggal" class="form-label">Target tanggal</label>
                    <input type="date" id="target_tanggal" name="target_tanggal" required min="{{ now()->toDateString() }}"
                           value="{{ old('target_tanggal', $permintaan->target_tanggal?->toDateString()) }}"
                           class="form-control @error('target_tanggal') is-invalid @enderror">
                    <div class="invalid-feedback">{{ $errors->first('target_tanggal') ?: 'Target tanggal wajib diisi dan tidak boleh sebelum hari ini.' }}</div>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi kebutuhan</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" minlength="20" required
                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $permintaan->deskripsi) }}</textarea>
                <div class="invalid-feedback">{{ $errors->first('deskripsi') ?: 'Deskripsi kebutuhan wajib diisi (minimal 20 karakter).' }}</div>
            </div>

            <div class="mb-4">
                <label for="lampiran" class="form-label">Lampiran <span class="text-muted">(opsional)</span></label>
                <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png"
                       class="form-control @error('lampiran') is-invalid @enderror">
                <div class="form-text">PDF, JPG, atau PNG, maksimal 2 MB.@if ($ubah) File baru akan ditambahkan ke lampiran yang sudah ada.@endif</div>
                <div class="invalid-feedback">{{ $errors->first('lampiran') ?: 'Lampiran harus PDF, JPG, atau PNG dengan ukuran maksimal 2 MB.' }}</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $ubah ? 'Simpan Perubahan' : 'Ajukan' }}</button>
                <a href="{{ $ubah ? route('permintaan.show', $permintaan) : route('permintaan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
