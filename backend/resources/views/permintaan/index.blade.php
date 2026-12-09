@extends('layouts.app')
@section('judul', 'Daftar Permintaan')

@push('css')
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Daftar Permintaan</h1>
    @can('create', \App\Models\Permintaan::class)
        <a href="{{ route('permintaan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajukan Permintaan</a>
    @endcan
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="filter-status" class="form-label small mb-1">Filter status</label>
                <select id="filter-status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Support\Label::STATUS as $kode => [$label])
                        <option value="{{ $kode }}" @selected($statusAwal === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="galat-tabel" class="alert alert-danger d-none">Data gagal dimuat. Periksa koneksi lalu muat ulang halaman.</div>

        <div class="table-responsive">
            <table id="tabel-permintaan" class="table table-striped table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Perangkat Daerah</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Target</th>
                        <th>Diperbarui</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script>
(function () {
    const URL_DATA = @json(route('permintaan.data'));
    const STATUS = @json(\App\Support\Label::STATUS);
    const PRIORITAS = @json(\App\Support\Label::PRIORITAS);
    const JENIS = @json(\App\Support\Label::JENIS);

    // semua teks dari server di-escape sebelum disisipkan sebagai HTML (cegah XSS)
    const esc = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const tgl = (iso) => iso ? iso.slice(8, 10) + '/' + iso.slice(5, 7) + '/' + iso.slice(0, 4) : '-';
    const badge = (peta, kode) => peta[kode]
        ? '<span class="badge text-bg-' + peta[kode][1] + '">' + esc(peta[kode][0]) + '</span>'
        : '<span class="text-muted">-</span>';

    const filter = document.getElementById('filter-status');
    const urlDengan = (status) => status ? URL_DATA + '?status=' + encodeURIComponent(status) : URL_DATA;

    const tabel = new DataTable('#tabel-permintaan', {
        ajax: { url: urlDengan(filter.value), dataSrc: 'data' },
        order: [[7, 'desc']],
        pageLength: 10,
        columns: [
            { data: 'nomor', render: (d) => '<span class="text-nowrap">' + esc(d) + '</span>' },
            { data: 'judul', render: (d, t, row) => t === 'display'
                ? '<a href="' + esc(row.url) + '" class="fw-semibold text-decoration-none">' + esc(d) + '</a>' : d },
            { data: 'jenis', className: 'd-none d-md-table-cell', render: (d) => JENIS[d] ?? d },
            { data: 'perangkat_daerah', className: 'd-none d-lg-table-cell', render: (d, t) => t === 'display' ? esc(d) : d },
            { data: 'status', render: (d, t) => t === 'display' ? badge(STATUS, d) : (STATUS[d] ? STATUS[d][0] : d) },
            { data: 'prioritas', render: (d, t) => t === 'display' ? badge(PRIORITAS, d) : (PRIORITAS[d] ? PRIORITAS[d][0] : '') },
            { data: 'target_tanggal', className: 'd-none d-md-table-cell', render: (d, t) => t === 'display' ? tgl(d) : d },
            { data: 'updated_at', render: (d, t) => t === 'display' ? '<span class="text-nowrap small">' + esc(d) + '</span>' : d },
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada permintaan',
            loadingRecords: 'Memuat...',
            processing: 'Memuat...',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
        },
    });

    // AJAX: ganti filter status tanpa memuat ulang halaman
    filter.addEventListener('change', () => {
        document.getElementById('galat-tabel').classList.add('d-none');
        tabel.ajax.url(urlDengan(filter.value)).load();
    });

    // galat jaringan/server: tampilkan pesan sendiri, bukan alert bawaan DataTables
    DataTable.ext.errMode = 'none';
    $('#tabel-permintaan').on('error.dt', () => document.getElementById('galat-tabel').classList.remove('d-none'));
})();
</script>
@endpush
