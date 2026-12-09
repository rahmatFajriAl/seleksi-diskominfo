@extends('layouts.app')

@section('judul', $pengguna->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
    @php $edit = $pengguna->exists; @endphp
    <div class="mb-3">
        <a href="{{ route('admin.pengguna.index') }}" class="text-decoration-none">&larr; Kembali</a>
        <h1 class="h4 mt-2 mb-0">{{ $edit ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" class="needs-validation" novalidate autocomplete="off"
                  action="{{ $edit ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}">
                @csrf
                @if($edit) @method('PUT') @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" maxlength="100" required
                               value="{{ old('nama', $pengguna->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                        <div class="invalid-feedback">@error('nama'){{ $message }}@else Nama wajib diisi.@enderror</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" id="username" name="username" maxlength="50" required pattern="[A-Za-z0-9._\-]+"
                               value="{{ old('username', $pengguna->username) }}" class="form-control @error('username') is-invalid @enderror">
                        <div class="invalid-feedback">@error('username'){{ $message }}@else Username wajib diisi (huruf, angka, titik, strip, garis bawah).@enderror</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" maxlength="150"
                               value="{{ old('email', $pengguna->email) }}" class="form-control @error('email') is-invalid @enderror">
                        <div class="invalid-feedback">@error('email'){{ $message }}@else Format email tidak valid.@enderror</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password @if(! $edit)<span class="text-danger">*</span>@endif</label>
                        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password"
                               @if(! $edit) required @endif class="form-control @error('password') is-invalid @enderror">
                        <div class="invalid-feedback">@error('password'){{ $message }}@else Password wajib diisi, minimal 8 karakter.@enderror</div>
                        @if($edit)<div class="form-text">Kosongkan bila tidak ingin mengganti password.</div>@endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="peran" class="form-label">Peran <span class="text-danger">*</span></label>
                        <select id="peran" name="peran" required class="form-select @error('peran') is-invalid @enderror">
                            <option value="">Pilih peran</option>
                            @foreach(['admin' => 'Admin Diskominfo', 'developer' => 'Developer', 'operator' => 'Operator perangkat daerah'] as $k => $label)
                                <option value="{{ $k }}" @selected(old('peran', $pengguna->peran) === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">@error('peran'){{ $message }}@else Pilih peran.@enderror</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="perangkat_daerah_id" class="form-label">Perangkat daerah <span class="text-muted small">(wajib untuk operator)</span></label>
                        <select id="perangkat_daerah_id" name="perangkat_daerah_id" class="form-select @error('perangkat_daerah_id') is-invalid @enderror">
                            <option value="">Pilih perangkat daerah</option>
                            @foreach($daftarPd as $pd)
                                <option value="{{ $pd->id }}" @selected((int) old('perangkat_daerah_id', $pengguna->perangkat_daerah_id) === $pd->id)>{{ $pd->nama }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">@error('perangkat_daerah_id'){{ $message }}@else Operator wajib memilih perangkat daerah.@enderror</div>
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

@push('scripts')
<script>
    (function () {
        var peran = document.getElementById('peran');
        var pd = document.getElementById('perangkat_daerah_id');
        function sinkron() { pd.required = (peran.value === 'operator'); }
        peran.addEventListener('change', sinkron);
        sinkron();
    })();
</script>
@endpush
