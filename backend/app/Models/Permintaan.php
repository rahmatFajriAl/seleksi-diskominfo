<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    protected $table = 'permintaan';

    protected $fillable = [
        'nomor', 'judul', 'jenis', 'deskripsi', 'target_tanggal', 'prioritas',
        'status', 'perangkat_daerah_id', 'pemohon_id', 'developer_id',
    ];

    protected function casts(): array
    {
        return ['target_tanggal' => 'date'];
    }

    public function perangkatDaerah(): BelongsTo
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('waktu')->orderBy('id');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }

    /** Batasi daftar permintaan sesuai peran (dipakai web dan API). */
    public function scopeUntuk(Builder $query, User $user): Builder
    {
        return match ($user->peran) {
            'admin'     => $query,
            'developer' => $query->where('developer_id', $user->id),
            'operator'  => $query->where('perangkat_daerah_id', $user->perangkat_daerah_id),
            default     => $query->whereRaw('1 = 0'),
        };
    }

    /** Nomor otomatis: REQ-2026-0001. Panggil di dalam transaksi. */
    public static function buatNomor(): string
    {
        $tahun = now()->year;
        $terakhir = static::where('nomor', 'like', "REQ-$tahun-%")->lockForUpdate()->max('nomor');
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('REQ-%d-%04d', $tahun, $urut);
    }
}
