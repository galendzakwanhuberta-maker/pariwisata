<?php

return [
    'required'  => 'Kolom :attribute wajib diisi.',
    'string'    => 'Kolom :attribute harus berupa teks.',
    'numeric'   => 'Kolom :attribute harus berupa angka.',
    'email'     => 'Kolom :attribute harus berupa alamat email yang valid.',
    'unique'    => 'Kolom :attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'in'        => 'Pilihan :attribute tidak valid.',
    'image'     => 'Kolom :attribute harus berupa gambar.',
    'mimes'     => 'Kolom :attribute harus berupa file bertipe: :values.',
    'uploaded'  => 'Kolom :attribute gagal diunggah.',
    'max' => [
        'string' => 'Kolom :attribute maksimal :max karakter.',
        'file'   => 'Ukuran :attribute maksimal :max KB.',
    ],
    'min' => [
        'numeric' => 'Kolom :attribute minimal :min.',
        'string'  => 'Kolom :attribute minimal :min karakter.',
    ],
    'password' => [
        'letters'       => 'Kolom :attribute harus mengandung minimal satu huruf.',
        'mixed'         => 'Kolom :attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers'       => 'Kolom :attribute harus mengandung minimal satu angka.',
        'symbols'       => 'Kolom :attribute harus mengandung minimal satu simbol.',
        'uncompromised' => 'Kolom :attribute pernah bocor di internet, gunakan password lain.',
    ],
    'attributes' => [
        'nama_destinasi'        => 'nama destinasi',
        'lokasi'                => 'lokasi',
        'deskripsi'             => 'deskripsi',
        'harga_tiket'           => 'harga tiket',
        'kategori'              => 'kategori',
        'gambar'                => 'gambar',
        'name'                  => 'nama',
        'email'                 => 'email',
        'password'              => 'password',
        'password_confirmation' => 'konfirmasi password',
        'level'                 => 'level',
    ],
];