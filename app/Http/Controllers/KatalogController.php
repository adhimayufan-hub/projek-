<?php
namespace App\Http\Controllers;
use App\Models\Game;
use Illuminate\Http\Request;

class KatalogController extends Controller {
fitur-reservasi
    public function index(Request $request) {
        $query = Game::query();
        if ($request->has('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }
        $games = $query->paginate(12);
        return view('katalog.index', compact('games'));
=======
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $games = Game::with('kategori')
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->whereHas('kategori', fn ($q) => $q->where('nama', $request->kategori));
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = addcslashes($search, '%_\\'); // escape karakter wildcard LIKE
                // nama yang diawali kata kunci tampil paling atas, lalu yang mengandung kata kunci
                $query->where('nama', 'like', "%{$like}%")
                      ->orderByRaw('CASE WHEN nama LIKE ? THEN 0 ELSE 1 END', ["{$like}%"])
                      ->orderBy('nama');
            })
            ->paginate(12)
            ->withQueryString(); // supaya kata kunci tidak hilang saat pindah halaman

        // Permintaan dari pencarian live (fetch) hanya butuh bagian hasilnya
        if ($request->ajax()) {
            return view('katalog._results', compact('games', 'search'));
        }

        return view('katalog.index', compact('games', 'search'));
main
    }

        public function show($id)
    {
        // Cari game berdasarkan ID, jika tidak ada tampilkan error 404
        $game = Game::findOrFail($id);
        
        return view('katalog.show', compact('game'));
    }
}