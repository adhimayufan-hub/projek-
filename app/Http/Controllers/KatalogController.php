<?php
namespace App\Http\Controllers;
use App\Models\Game;
use Illuminate\Http\Request;

class KatalogController extends Controller {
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
    }

        public function show($id)
    {
        // Cari game berdasarkan ID, jika tidak ada tampilkan error 404
        $game = Game::findOrFail($id);
        
        return view('katalog.show', compact('game'));
    }
}