<?php

namespace App\Services;

use App\Exceptions\WorkflowException;
use App\Models\Lampiran;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PermintaanWorkflow
{
    public const STATUS = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'];
    public const PRIORITAS = ['rendah', 'sedang', 'tinggi'];

    /** Tabel 3.2 soal:  dari => [ke => peran yang boleh melakukan] */
    public const TRANSISI = [
        'diajukan'     => ['diverifikasi' => 'admin', 'ditolak' => 'admin'],
        'diverifikasi' => ['disetujui' => 'admin'],
        'disetujui'    => ['dikerjakan' => 'developer'],
        'dikerjakan'   => ['selesai' => 'developer'],
    ];

    /** Operator mengajukan permintaan baru -> status Diajukan + nomor otomatis. */
    public function ajukan(User $operator, array $data, ?UploadedFile $file = null): Permintaan
    {
        if (! $operator->isOperator() || ! $operator->perangkat_daerah_id) {
            throw new WorkflowException('Hanya operator perangkat daerah yang dapat mengajukan permintaan.', 403);
        }

        return DB::transaction(function () use ($operator, $data, $file) {
            $p = Permintaan::create([
                'nomor' => Permintaan::buatNomor(),
                'judul' => $data['judul'],
                'jenis' => $data['jenis'],
                'deskripsi' => $data['deskripsi'],
                'target_tanggal' => $data['target_tanggal'],
                'status' => 'diajukan',
                // diambil dari akun yang login, BUKAN dari input form
                'perangkat_daerah_id' => $operator->perangkat_daerah_id,
                'pemohon_id' => $operator->id,
            ]);

            $this->catat($p, null, 'diajukan', $operator, 'Permintaan diajukan.');

            if ($file) {
                $this->simpanLampiran($p, $file);
            }

            return $p;
        });
    }

    /** Satu-satunya pintu perubahan status. */
    public function ubahStatus(Permintaan $permintaan, User $user, string $ke, array $data = []): Permintaan
    {
        return DB::transaction(function () use ($permintaan, $user, $ke, $data) {
            // kunci baris agar dua orang tidak mengubah status bersamaan
            $p = Permintaan::lockForUpdate()->findOrFail($permintaan->id);
            $dari = $p->status;

            // 1) perpindahan harus ada di tabel
            if (! isset(self::TRANSISI[$dari][$ke])) {
                throw $this->galat('status', "Perpindahan status dari '{$dari}' ke '{$ke}' tidak diizinkan.");
            }

            // 2) pelaku harus berperan sesuai tabel
            if ($user->peran !== self::TRANSISI[$dari][$ke]) {
                throw new WorkflowException('Peran Anda tidak berhak melakukan perpindahan status ini.', 403);
            }

            // 3) developer hanya untuk permintaan yang ditugaskan kepadanya
            if ($user->isDeveloper() && $p->developer_id !== $user->id) {
                throw new WorkflowException('Permintaan ini bukan tugas Anda.', 403);
            }

            // 4) syarat khusus tiap perpindahan
            $catatan = trim((string) ($data['catatan'] ?? ''));

            if ($ke === 'ditolak' && $catatan === '') {
                throw $this->galat('catatan', 'Alasan penolakan wajib diisi.');
            }

            if ($ke === 'selesai' && $catatan === '') {
                throw $this->galat('catatan', 'Catatan penyelesaian wajib diisi.');
            }

            if ($ke === 'disetujui') {
                $prioritas = $data['prioritas'] ?? $p->prioritas;
                $developerId = $data['developer_id'] ?? $p->developer_id;

                if (! in_array($prioritas, self::PRIORITAS, true)) {
                    throw $this->galat('prioritas', 'Prioritas wajib dipilih (rendah, sedang, atau tinggi).');
                }

                $developer = $developerId
                    ? User::where('id', $developerId)->where('peran', 'developer')->first()
                    : null;

                if (! $developer) {
                    throw $this->galat('developer_id', 'Developer wajib dipilih dan harus berperan developer.');
                }

                $p->prioritas = $prioritas;
                $p->developer_id = $developer->id;
            }

            // 5) simpan status + catat riwayat (satu transaksi)
            $p->status = $ke;
            $p->save();

            $this->catat($p, $dari, $ke, $user, $catatan !== '' ? $catatan : match ($ke) {
                'diverifikasi' => 'Permintaan diverifikasi.',
                'disetujui'    => 'Prioritas dan developer ditetapkan.',
                'dikerjakan'   => 'Pengerjaan dimulai.',
                default        => null,
            });

            return $p;
        });
    }

    /** Catatan progres developer: status tetap Dikerjakan, tapi tercatat di riwayat. */
    public function tambahCatatan(Permintaan $permintaan, User $user, string $catatan): void
    {
        DB::transaction(function () use ($permintaan, $user, $catatan) {
            $p = Permintaan::lockForUpdate()->findOrFail($permintaan->id);

            if (! $user->isDeveloper() || $p->developer_id !== $user->id) {
                throw new WorkflowException('Hanya developer yang ditugaskan yang dapat menambah catatan progres.', 403);
            }

            if ($p->status !== 'dikerjakan') {
                throw $this->galat('catatan', 'Catatan progres hanya dapat ditambah saat status Dikerjakan.');
            }

            if (trim($catatan) === '') {
                throw $this->galat('catatan', 'Catatan progres wajib diisi.');
            }

            $this->catat($p, 'dikerjakan', 'dikerjakan', $user, trim($catatan));
            $p->touch();
        });
    }

    public function simpanLampiran(Permintaan $p, UploadedFile $file): Lampiran
    {
        // disk 'local' = storage/app (privat, tidak bisa diakses lewat URL)
        // nama file disimpan acak oleh Laravel, nama asli hanya di database
        $path = $file->store("lampiran/{$p->id}", 'local');

        return $p->lampiran()->create([
            'nama_file' => Str::limit($file->getClientOriginalName(), 200, ''),
            'path' => $path,
            'ukuran' => $file->getSize(),
            'tipe' => $file->getMimeType(),
        ]);
    }

    public function hapus(Permintaan $p): void
    {
        DB::transaction(function () use ($p) {
            $id = $p->id;
            $p->delete(); // riwayat & lampiran terhapus lewat cascade
            Storage::disk('local')->deleteDirectory("lampiran/{$id}");
        });
    }

    private function catat(Permintaan $p, ?string $dari, string $ke, User $user, ?string $catatan): void
    {
        RiwayatStatus::create([
            'permintaan_id' => $p->id,
            'status_dari' => $dari,
            'status_ke' => $ke,
            'user_id' => $user->id,
            'catatan' => $catatan,
            'waktu' => now(),
        ]);
    }

    private function galat(string $field, string $pesan): WorkflowException
    {
        return new WorkflowException($pesan, 422, [$field => [$pesan]]);
    }
}
