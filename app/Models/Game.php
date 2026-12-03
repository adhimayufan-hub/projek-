<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- TAMBAHKAN BARIS INI
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    // Pilihan untuk form admin (sesuai data yang sudah ada di katalog)
    public const AGES = ['4+', '5+', '6+', '7+', '8+', '9+', '10+', '11+', '12+', '13+', '14+', '-'];
    public const DIFFICULTIES = ['Easy', 'Medium', 'Hard', 'Veteran', '-'];
    public const TYPES = ['Abstract', "Children's", 'Family', 'Party', 'Strategy', 'Thematic', 'Wargames'];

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