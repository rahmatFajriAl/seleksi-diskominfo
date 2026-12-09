<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\PerangkatDaerah;
use App\Models\RiwayatStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    /** Jalur status untuk tiap status akhir (sesuai tabel perpindahan 3.2). */
    private const JALUR = [
        'diajukan'     => ['diajukan'],
        'ditolak'      => ['diajukan', 'ditolak'],
        'diverifikasi' => ['diajukan', 'diverifikasi'],
        'disetujui'    => ['diajukan', 'diverifikasi', 'disetujui'],
        'dikerjakan'   => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan'],
        'selesai'      => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan', 'selesai'],
    ];

    public function run(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $devs = User::where('peran', 'developer')->orderBy('id')->get();
        $pdKode = PerangkatDaerah::pluck('id', 'kode');

        // operator per perangkat daerah
        $operator = User::where('peran', 'operator')->get()->keyBy('perangkat_daerah_id');
        $kodeOperator = ['DCA', 'KCB', 'BCC', 'KCD'];

        // [judul, jenis, status akhir]  -> total 15, semua status terwakili
        $data = [
            ['Aplikasi antrean layanan kecamatan',      'aplikasi_baru',      'diajukan'],
            ['Perbaikan bug laporan bulanan',           'perbaikan_bug',      'diajukan'],
            ['Fitur unduh data penduduk fiktif',        'pengembangan_fitur', 'diajukan'],
            ['Aplikasi absensi rapat daring',           'aplikasi_baru',      'ditolak'],
            ['Perbaikan tampilan situs profil dinas',   'perbaikan_bug',      'ditolak'],
            ['Sistem arsip surat masuk digital',        'aplikasi_baru',      'diverifikasi'],
            ['Fitur notifikasi pada aplikasi aduan',    'pengembangan_fitur', 'diverifikasi'],
            ['Aplikasi pengelolaan aset daerah',        'aplikasi_baru',      'disetujui'],
            ['Perbaikan login aplikasi kepegawaian',    'perbaikan_bug',      'disetujui'],
            ['Dashboard monitoring program kerja',      'pengembangan_fitur', 'disetujui'],
            ['Aplikasi layanan pengaduan masyarakat',   'aplikasi_baru',      'dikerjakan'],
            ['Fitur cetak sertifikat pelatihan',        'pengembangan_fitur', 'dikerjakan'],
            ['Perbaikan galat ekspor Excel anggaran',   'perbaikan_bug',      'dikerjakan'],
            ['Aplikasi inventaris perlengkapan kantor', 'aplikasi_baru',      'selesai'],
            ['Fitur pencarian lanjutan e-perpustakaan', 'pengembangan_fitur', 'selesai'],
        ];

        $prioritasList = ['tinggi', 'sedang', 'rendah'];
        $hari = Carbon::create(2026, 11, 2, 9, 0, 0, 'Asia/Jakarta');

        foreach ($data as $i => [$judul, $jenis, $statusAkhir]) {
            $pemohon = $operator[$pdKode[$kodeOperator[$i % 4]]];
            $dev = $devs[$i % $devs->count()];
            $sudahDisetujui = in_array($statusAkhir, ['disetujui', 'dikerjakan', 'selesai']);
            $mulai = $hari->copy()->addDays($i * 2);

            $p = Permintaan::create([
                'nomor' => sprintf('REQ-2026-%04d', $i + 1),
                'judul' => $judul,
                'jenis' => $jenis,
                'deskripsi' => "Kebutuhan fiktif untuk uji sistem: $judul. Mohon ditinjau oleh Diskominfo.",
                'target_tanggal' => $mulai->copy()->addMonths(3)->toDateString(),
                'prioritas' => $sudahDisetujui ? $prioritasList[$i % 3] : null,
                'status' => $statusAkhir,
                'perangkat_daerah_id' => $pemohon->perangkat_daerah_id,
                'pemohon_id' => $pemohon->id,
                'developer_id' => $sudahDisetujui ? $dev->id : null,
            ]);

            $dari = null;
            foreach (self::JALUR[$statusAkhir] as $langkah => $ke) {
                $aktor = match ($ke) {
                    'diajukan' => $pemohon,
                    'dikerjakan', 'selesai' => $dev,
                    default => $admin,
                };
                $catatan = match ($ke) {
                    'diajukan' => 'Permintaan diajukan.',
                    'diverifikasi' => 'Berkas dan kebutuhan sudah diperiksa.',
                    'ditolak' => 'Ditolak: kebutuhan belum jelas dan tumpang tindih dengan aplikasi yang sudah ada.',
                    'disetujui' => 'Prioritas dan developer ditetapkan.',
                    'dikerjakan' => 'Pengerjaan dimulai.',
                    'selesai' => 'Pekerjaan selesai dan diserahkan ke pemohon.',
                };

                RiwayatStatus::create([
                    'permintaan_id' => $p->id,
                    'status_dari' => $dari,
                    'status_ke' => $ke,
                    'user_id' => $aktor->id,
                    'catatan' => $catatan,
                    'waktu' => $mulai->copy()->addDays($langkah),
                ]);
                $dari = $ke;
            }

            // contoh catatan progres (status tidak berubah) untuk yang sedang dikerjakan
            if ($statusAkhir === 'dikerjakan') {
                RiwayatStatus::create([
                    'permintaan_id' => $p->id,
                    'status_dari' => 'dikerjakan',
                    'status_ke' => 'dikerjakan',
                    'user_id' => $dev->id,
                    'catatan' => 'Progres: rancangan database dan antarmuka selesai.',
                    'waktu' => $mulai->copy()->addDays(5),
                ]);
            }

            $p->updated_at = $mulai->copy()->addDays(count(self::JALUR[$statusAkhir]));
            $p->saveQuietly();
        }
    }
}
