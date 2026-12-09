<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script>
new DataTable('#tabel-master', {
    columnDefs: [{ orderable: false, targets: -1 }],
    language: {
        search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada data',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
    },
});
</script>
