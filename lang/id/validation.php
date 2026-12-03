<?php

// Hanya kunci yang dipakai form reservasi & cek status.
// Kalau nanti ada rule validasi lain, tambahkan kuncinya di sini (salin dari lang/en/validation.php).
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'date' => ':attribute bukan tanggal yang valid.',
    'after_or_equal' => ':attribute tidak boleh sebelum hari ini.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],

    'attributes' => [
        'nama' => 'Nama lengkap',
        'no_wa' => 'No. WhatsApp',
        'tanggal' => 'Tanggal main',
        'jam_mulai' => 'Jam mulai',
        'jenis_kunjungan' => 'Jenis kunjungan',
        'jumlah_orang' => 'Jumlah orang',
        'kode_booking' => 'Kode booking',
    ],
];