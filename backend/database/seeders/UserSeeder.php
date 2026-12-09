<?php

namespace Database\Seeders;

use App\Models\PerangkatDaerah;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $pd = PerangkatDaerah::pluck('id', 'kode');

        $users = [
            ['Admin Diskominfo',   'admin',              'Admin#2026',    'admin',     'KMF'],
            ['Developer Satu',     'dev1',               'Dev#2026',      'developer', 'KMF'],
            ['Developer Dua',      'dev2',               'Dev#2026',      'developer', 'KMF'],
            ['Operator Dinas A',   'operator.dinas',     'Operator#2026', 'operator',  'DCA'],
            ['Operator Kecamatan B','operator.kecamatan','Operator#2026', 'operator',  'KCB'],
            // tambahan agar permintaan tersebar di semua perangkat daerah
            ['Operator Badan C',   'operator.badan',     'Operator#2026', 'operator',  'BCC'],
            ['Operator Kecamatan D','operator.kecamatan2','Operator#2026','operator',  'KCD'],
        ];

        foreach ($users as [$nama, $username, $password, $peran, $kode]) {
            User::updateOrCreate(
                ['username' => $username],
                [
                    'nama' => $nama,
                    'email' => $username . '@contoh.test',
                    'password' => $password, // di-hash otomatis oleh cast 'hashed'
                    'peran' => $peran,
                    'perangkat_daerah_id' => $pd[$kode],
                ]
            );
        }
    }
}
