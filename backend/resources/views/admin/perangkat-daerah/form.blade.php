@extends('layouts.app')

@section('judul', $pd->exists ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah')

@section('content')
    @php $edit = $pd->exists; @endphp
    <div class="mb-3">
        <a href="{{ route('admin.perangkat-daerah.index') }}" class="text-decoration-none">&larr; Kembali</a>
        <h1 class="h4 mt-2 mb-0">{{ $edit ? 'Ubah Perangkat Daerah' : 'Tambah Perangkat Daerah' }}</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" class="needs-validation" novalidate
                  action="{{ $edit ? route('admin.perangkat-daerah.update', $pd) : route('admin.perangkat-daerah.store') }}">
                @csrf
                @if($edit) @method('PUT') @endif

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" maxlength="150" required
                           value="{{ old('nama', $pd->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                    <div class="invalid-feedback">@error('nama'){{ $message }}@else Nama wajib diisi.@enderror</div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kode" class="form-label">Kode <span class="text-danger">*</span></label>
                        <input type="text" id="kode" name="kode" maxlength="20" required
                               value="{{ old('kode', $pd->kode) }}" class="form-control @error('kode') is-invalid @enderror">
                        <div class="invalid-feedback">@error('kode'){{ $message }}@else Kode wajib diisi.@enderror</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
                            <option value="">Pilih jenis</option>
                            @foreach(['dinas' => 'Dinas', 'badan' => 'Badan', 'kecamatan' => 'Kecamatan'] as $k => $label)
                                <option value="{{ $k }}" @selected(old('jenis', $pd->jenis) === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">@error('jenis'){{ $message }}@else Pilih jenis.@enderror</div>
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
