<?php

return [
    'accepted' => ':attribute harus diterima.',
    'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'array' => ':attribute harus berupa array.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute harus berupa tanggal yang valid.',
    'after_or_equal' => ':attribute tidak boleh sebelum :date.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'file' => ':attribute harus berupa file.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'mimes' => ':attribute harus berupa file bertipe: :values.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi untuk peran :value.',
    'required_without' => ':attribute wajib diisi bila :values kosong.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah dipakai.',

    'max' => [
        'array' => ':attribute maksimal :max item.',
        'file' => ':attribute maksimal :max KB.',
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],
    'min' => [
        'array' => ':attribute minimal :min item.',
        'file' => ':attribute minimal :min KB.',
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],

    'custom' => [],

    'attributes' => [
        'nama' => 'Nama',
        'username' => 'Username',
        'email' => 'Email',
        'password' => 'Password',
        'peran' => 'Peran',
        'perangkat_daerah_id' => 'Perangkat daerah',
        'kode' => 'Kode',
        'jenis' => 'Jenis',
        'status' => 'Status',
        'prioritas' => 'Prioritas',
        'developer_id' => 'Developer',
        'catatan' => 'Catatan',
    ],
];
