<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':attribute harus berupa angka bulat.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berupa file bertipe: :values.',
    'in' => ':attribute yang dipilih tidak valid.',
    'boolean' => ':attribute harus bernilai ya atau tidak.',
    'string' => ':attribute harus berupa teks.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
        'array' => ':attribute minimal berisi :min item.',
    ],
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'array' => ':attribute maksimal berisi :max item.',
        'file' => ':attribute maksimal :max kilobyte.',
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'role' => 'peran',
        'company_name' => 'nama perusahaan',
        'phone' => 'nomor telepon',
        'address' => 'alamat',
        'description' => 'deskripsi',
        'price' => 'harga',
        'category' => 'kategori',
        'image' => 'foto',
        'bank_name' => 'nama bank',
        'bank_account_number' => 'nomor rekening',
        'bank_account_name' => 'nama pemilik rekening',
    ],
];
