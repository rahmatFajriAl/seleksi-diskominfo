<?php

namespace Database\Seeders;

use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Diskominfo',        'kode' => 'KMF', 'jenis' => 'dinas'],
            ['nama' => 'Dinas Contoh A',    'kode' => 'DCA', 'jenis' => 'dinas'],
            ['nama' => 'Kecamatan Contoh B','kode' => 'KCB', 'jenis' => 'kecamatan'],
            ['nama' => 'Badan Contoh C',    'kode' => 'BCC', 'jenis' => 'badan'],
            ['nama' => 'Kecamatan Contoh D','kode' => 'KCD', 'jenis' => 'kecamatan'],
        ];

        foreach ($data as $row) {
            PerangkatDaerah::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}
