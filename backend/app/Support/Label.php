<?php

namespace App\Support;

/** Label tampilan (Bahasa Indonesia) dan warna Bootstrap untuk enum di database. */
class Label
{
    public const STATUS = [
        'diajukan'     => ['Diajukan', 'secondary'],
        'diverifikasi' => ['Diverifikasi', 'info'],
        'ditolak'      => ['Ditolak', 'danger'],
        'disetujui'    => ['Disetujui', 'primary'],
        'dikerjakan'   => ['Dikerjakan', 'warning'],
        'selesai'      => ['Selesai', 'success'],
    ];

    public const PRIORITAS = [
        'rendah' => ['Rendah', 'success'],
        'sedang' => ['Sedang', 'warning'],
        'tinggi' => ['Tinggi', 'danger'],
    ];

    public const JENIS = [
        'aplikasi_baru'      => 'Aplikasi baru',
        'pengembangan_fitur' => 'Pengembangan fitur',
        'perbaikan_bug'      => 'Perbaikan bug',
    ];

    public const PERAN = [
        'admin'     => 'Admin Diskominfo',
        'developer' => 'Developer',
        'operator'  => 'Operator perangkat daerah',
    ];

    public const JENIS_PD = [
        'dinas'     => 'Dinas',
        'badan'     => 'Badan',
        'kecamatan' => 'Kecamatan',
    ];

    public static function status(?string $kode): string
    {
        return self::STATUS[$kode][0] ?? '-';
    }

    public static function jenis(?string $kode): string
    {
        return self::JENIS[$kode] ?? '-';
    }
}
