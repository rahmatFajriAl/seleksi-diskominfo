<?php

namespace App\Support;

use App\Models\Permintaan;
use App\Models\User;

/** Bentuk data JSON. Hanya field yang aman; password/token tidak pernah ikut. */
class ApiFormat
{
    public static function user(User $u): array
    {
        $u->loadMissing('perangkatDaerah');

        return [
            'id' => $u->id,
            'nama' => $u->nama,
            'username' => $u->username,
            'email' => $u->email,
            'peran' => $u->peran,
            'perangkat_daerah' => $u->perangkatDaerah?->nama,
        ];
    }

    /** Untuk daftar (persis contoh di soal). */
    public static function ringkas(Permintaan $p): array
    {
        $p->loadMissing('perangkatDaerah');

        return [
            'id' => $p->id,
            'nomor' => $p->nomor,
            'judul' => $p->judul,
            'jenis' => $p->jenis,
            'status' => $p->status,
            'prioritas' => $p->prioritas,
            'perangkat_daerah' => $p->perangkatDaerah?->nama,
            'target_tanggal' => $p->target_tanggal?->toDateString(),
            'updated_at' => $p->updated_at?->toIso8601String(),
        ];
    }

    /** Untuk detail: ringkas + deskripsi, pihak terkait, lampiran, riwayat. */
    public static function detail(Permintaan $p): array
    {
        $p->loadMissing(['pemohon', 'developer', 'lampiran', 'riwayat.user']);

        return self::ringkas($p) + [
            'deskripsi' => $p->deskripsi,
            'pemohon' => ['id' => $p->pemohon->id, 'nama' => $p->pemohon->nama],
            'developer' => $p->developer ? ['id' => $p->developer->id, 'nama' => $p->developer->nama] : null,
            'lampiran' => $p->lampiran->map(fn ($l) => [
                'id' => $l->id,
                'nama_file' => $l->nama_file,
                'ukuran' => $l->ukuran,
                'tipe' => $l->tipe,
            ])->values(),
            'riwayat' => $p->riwayat->map(fn ($r) => [
                'status_dari' => $r->status_dari,
                'status_ke' => $r->status_ke,
                'oleh' => ['id' => $r->user->id, 'nama' => $r->user->nama],
                'catatan' => $r->catatan,
                'waktu' => $r->waktu->toIso8601String(),
            ])->values(),
        ];
    }
}
