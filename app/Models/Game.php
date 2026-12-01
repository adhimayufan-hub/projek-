<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- TAMBAHKAN BARIS INI
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'age',         // <-- Tambahan
        'difficulty',  // <-- Tambahan
        'type',        // <-- Tambahan
        'kategori_game_id',
        'min_pemain',
        'max_pemain',
        'durasi_menit',
        'deskripsi',
        'foto',
    ];

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriGame::class, 'kategori_game_id');
    }
}