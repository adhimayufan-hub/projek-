<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\KategoriGame;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Pilihan durasi: nama => [menit minimal, menit maksimal (null = tanpa batas)].
    // Game dengan durasi 0 (belum diisi) sengaja tidak masuk filter durasi.
    private const DURASI = [
        'short'  => [1, 30],
        'medium' => [31, 60],
        'long'   => [61, null],
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        // Daftar pilihan untuk dropdown filter (tanpa '-')
        $kategoriList = KategoriGame::orderBy('nama')->pluck('nama');
        $ageList      = array_values(array_diff(Game::AGES, ['-']));
        $levelList    = array_values(array_diff(Game::DIFFICULTIES, ['-']));
        $typeList     = array_values(array_diff(Game::TYPES, ['-']));
        $durasiList   = array_keys(self::DURASI);

        // Nilai filter dari URL dicek dulu; yang tidak valid dianggap kosong
        $pemain = (int) $request->query('pemain');
        $pemain = ($pemain >= 1 && $pemain <= 6) ? $pemain : null;

        $durasi = $request->query('durasi');
        $durasi = in_array($durasi, $durasiList, true) ? $durasi : null;

        $age = $request->query('age');
        $age = in_array($age, $ageList, true) ? $age : null;

        $level = $request->query('level');
        $level = in_array($level, $levelList, true) ? $level : null;

        $type = $request->query('type');
        $type = in_array($type, $typeList, true) ? $type : null;

        $kategori = $request->query('kategori');
        $kategori = $kategoriList->contains($kategori) ? $kategori : null;

        $filters = compact('pemain', 'durasi', 'age', 'level', 'type', 'kategori');

        $games = Game::with('kategori')
            ->when($kategori, function ($query) use ($kategori) {
                $query->whereHas('kategori', fn ($q) => $q->where('nama', $kategori));
            })
            ->when($pemain, function ($query) use ($pemain) {
                // 6 berarti "6 pemain atau lebih"; angka lain: game harus muat untuk jumlah itu
                if ($pemain === 6) {
                    $query->where('max_pemain', '>=', 6);
                } else {
                    $query->where('min_pemain', '<=', $pemain)->where('max_pemain', '>=', $pemain);
                }
            })
            ->when($durasi, function ($query) use ($durasi) {
                [$min, $max] = self::DURASI[$durasi];
                $query->where('durasi_menit', '>=', $min);
                if ($max !== null) {
                    $query->where('durasi_menit', '<=', $max);
                }
            })
            ->when($age, fn ($query) => $query->where('age', $age))
            ->when($level, fn ($query) => $query->where('difficulty', $level))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($search !== '', function ($query) use ($search) {
                $like = addcslashes($search, '%_\\'); // escape karakter wildcard LIKE
                // nama yang diawali kata kunci tampil paling atas, lalu yang mengandung kata kunci
                $query->where('nama', 'like', "%{$like}%")
                      ->orderByRaw('CASE WHEN nama LIKE ? THEN 0 ELSE 1 END', ["{$like}%"])
                      ->orderBy('nama');
            })
            ->paginate(12)
            ->withQueryString(); // supaya kata kunci dan filter tidak hilang saat pindah halaman

        // Permintaan dari pencarian live (fetch) hanya butuh bagian hasilnya
        if ($request->ajax()) {
            return view('katalog._results', compact('games', 'search', 'filters'));
        }

        return view('katalog.index', compact(
            'games',
            'search',
            'filters',
            'kategoriList',
            'ageList',
            'levelList',
            'typeList',
            'durasiList'
        ));
    }

    public function show($id)
    {
        // Cari game berdasarkan ID, jika tidak ada tampilkan error 404
        $game = Game::findOrFail($id);

        return view('katalog.show', compact('game'));
    }
}