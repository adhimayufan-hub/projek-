<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'nama',
        'no_wa',
        'tanggal',
        'jam_mulai',
        'jenis_kunjungan',
        'jumlah_orang',
        'status',
    ];

}
