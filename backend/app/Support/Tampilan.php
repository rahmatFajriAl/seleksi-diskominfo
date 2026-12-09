<?php

namespace App\Support;

/** Label dan warna untuk tampilan web (satu tempat, dipakai Blade dan JSON tabel). */
class Tampilan
{
    public const STATUS = [
        'diajukan'     => ['Diajukan', 'secondary'],
        'diverifikasi' => ['Diverifikasi', 'info'],
        'ditolak'      => ['Ditolak', 'danger'],
        'disetujui'    => ['Disetujui', 'warning'],
        'dikerjakan'   => ['Dikerjakan', 'primary'],
        'selesai'      => ['Selesai', 'success'],
    ];

    public const PRIORITAS = [
        'rendah' => ['Rendah', 'secondary'],
        'sedang' => ['Sedang', 'warning'],
        'tinggi' => ['Tinggi', 'danger'],
    ];

    public const JENIS = [
        'aplikasi_baru'      => 'Aplikasi baru',
        'pengembangan_fitur' => 'Pengembangan fitur',
        'perbaikan_bug'      => 'Perbaikan bug',
    ];

    public static function statusLabel(?string $s): string
    {
        return self::STATUS[$s][0] ?? (string) $s;
    }

    public static function statusWarna(?string $s): string
    {
        return self::STATUS[$s][1] ?? 'secondary';
    }

    public static function prioritasLabel(?string $p): string
    {
        return self::PRIORITAS[$p][0] ?? '-';
    }

    public static function prioritasWarna(?string $p): string
    {
        return self::PRIORITAS[$p][1] ?? 'secondary';
    }

    public static function jenis(?string $j): string
    {
        return self::JENIS[$j] ?? (string) $j;
    }
}
