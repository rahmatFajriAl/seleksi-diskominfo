@extends('layouts.app')

@section('judul', 'Daftar Permintaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Daftar Permintaan</h1>
        @can('create', \App\Models\Permintaan::class)
            <a href="{{ route('permintaan.create') }}" class="btn btn-primary">+ Ajukan Permintaan</a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6 col-md-4">
                    <label for="filter-status" class="form-label mb-1">Filter status</label>
                    <select id="filter-status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach($daftarStatus as $s)
                            <option value="{{ $s }}" @selected($s === $statusAwal)>{{ \App\Support\Tampilan::statusLabel($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="galat-tabel" class="alert alert-danger d-none">Data gagal dimuat. Muat ulang halaman atau coba lagi.</div>

            <table id="tabel-permintaan" class="table table-striped table-hover align-middle w-100">
                <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Perangkat Daerah</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Developer</th>
                    <th>Target</th>
                    <th>Diperbarui</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $.fn.dataTable.ext.errMode = 'none';

    // semua teks dari server di-escape sebelum masuk ke HTML (cegah XSS)
    var esc = $.fn.dataTable.render.text();
    var badge = function (teks, warna) {
        return $('<span class="badge"></span>').addClass('text-bg-' + warna).text(teks)[0].outerHTML;
    };

    var tabel = $('#tabel-permintaan').DataTable({
        ajax: {
            url: @json(route('permintaan.data')),
            dataSrc: 'data',
            data: function (d) { d.status = $('#filter-status').val(); }
        },
        columns: [
            { data: 'nomor', render: function (d, tipe, row) {
                return tipe === 'display' ? $('<a></a>').attr('href', row.url).text(d)[0].outerHTML : d;
            } },
            { data: 'judul', render: esc },
            { data: 'jenis', render: esc },
            { data: 'perangkat_daerah', render: esc },
            { data: 'prioritas_label', defaultContent: '', render: function (d, tipe, row) {
                if (tipe !== 'display') { return d || ''; }
                return d ? badge(d, row.prioritas_warna) : '<span class="text-muted">-</span>';
            } },
            { data: 'status_label', render: function (d, tipe, row) {
                return tipe === 'display' ? badge(d, row.status_warna) : d;
            } },
            { data: 'developer', defaultContent: '-', render: function (d, tipe) {
                if (!d) { return '-'; }
                return tipe === 'display' ? $('<span></span>').text(d)[0].outerHTML : d;
            } },
            { data: { _: 'target_tampil', sort: 'target' } },
            { data: { _: 'diperbarui_tampil', sort: 'diperbarui' } }
        ],
        order: [[8, 'desc']],
        pageLength: 10,
        scrollX: true,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(difilter dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada permintaan',
            loadingRecords: 'Memuat...',
            processing: 'Memuat...',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });

    // Filter status lewat AJAX: tabel dimuat ulang tanpa memuat ulang halaman
    $('#filter-status').on('change', function () { tabel.ajax.reload(); });

    $('#tabel-permintaan')
        .on('xhr.dt', function () { $('#galat-tabel').addClass('d-none'); })
        .on('error.dt', function () { $('#galat-tabel').removeClass('d-none'); });
});
</script>
@endpush
