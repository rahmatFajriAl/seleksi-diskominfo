@extends('layouts.app')

@section('judul', $permintaan->exists ? 'Ubah Permintaan' : 'Ajukan Permintaan')

@section('content')
    @php $edit = $permintaan->exists; @endphp

    <div class="mb-3">
        <a href="{{ $edit ? route('permintaan.show', $permintaan) : route('permintaan.index') }}" class="text-decoration-none">&larr; Kembali</a>
        <h1 class="h4 mt-2 mb-0">{{ $edit ? 'Ubah Permintaan '.$permintaan->nomor : 'Ajukan Permintaan Baru' }}</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate
                  action="{{ $edit ? route('permintaan.update', $permintaan) : route('permintaan.store') }}">
                @csrf
                @if($edit) @method('PUT') @endif

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" maxlength="200" required
                           value="{{ old('judul', $permintaan->judul) }}"
                           class="form-control @error('judul') is-invalid @enderror">
                    <div class="invalid-feedback">@error('judul'){{ $message }}@else Judul wajib diisi.@enderror</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label">Jenis permintaan <span class="text-danger">*</span></label>
                        <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
                            <option value="">Pilih jenis</option>
                            @foreach(\App\Support\Tampilan::JENIS as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('jenis', $permintaan->jenis) === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">@error('jenis'){{ $message }}@else Pilih jenis permintaan.@enderror</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="target_tanggal" class="form-label">Target tanggal <span class="text-danger">*</span></label>
                        <input type="date" id="target_tanggal" name="target_tanggal" required
                               min="{{ now()->toDateString() }}"
                               value="{{ old('target_tanggal', $permintaan->target_tanggal?->toDateString()) }}"
                               class="form-control @error('target_tanggal') is-invalid @enderror">
                        <div class="invalid-feedback">@error('target_tanggal'){{ $message }}@else Target tanggal wajib diisi dan tidak boleh sebelum hari ini.@enderror</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi kebutuhan <span class="text-danger">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" minlength="20" required
                              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $permintaan->deskripsi) }}</textarea>
                    <div class="invalid-feedback">@error('deskripsi'){{ $message }}@else Deskripsi wajib diisi, minimal 20 karakter.@enderror</div>
                </div>

                <div class="mb-3">
                    <label for="lampiran" class="form-label">Lampiran (opsional)</label>
                    <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" data-maks-mb="2"
                           class="form-control @error('lampiran') is-invalid @enderror">
                    <div class="invalid-feedback">@error('lampiran'){{ $message }}@else Lampiran tidak valid.@enderror</div>
                    <div class="form-text">Format PDF, JPG, atau PNG. Maksimal 2 MB.</div>
                </div>

                @if($edit && $permintaan->lampiran->isNotEmpty())
                    <div class="mb-3">
                        <div class="form-label">Lampiran tersimpan</div>
                        <ul class="mb-0">
                            @foreach($permintaan->lampiran as $l)
                                <li><a href="{{ route('lampiran.unduh', $l) }}">{{ $l->nama_file }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Ajukan' }}</button>
                    <a href="{{ $edit ? route('permintaan.show', $permintaan) : route('permintaan.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
