<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\KategoriGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Tambahkan ini untuk hapus file
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function index()
    {
        // Ubah with('kategori') karena relasinya bernama kategori
        $games = Game::with('kategori')->latest()->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $kategoris = KategoriGame::all();
        return view('admin.games.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_game_id' => 'required|exists:kategori_games,id',
            'min_pemain' => 'required|integer',
            'max_pemain' => 'required|integer',
            'durasi_menit' => 'required|integer',
            'age' => ['nullable', Rule::in(Game::AGES)],
            'difficulty' => ['nullable', Rule::in(Game::DIFFICULTIES)],
            'type' => ['nullable', Rule::in(Game::TYPES)],
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi Gambar
        ]);

        $data = $request->all();

        // Proses Upload Gambar
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/games'), $namaFile); // Simpan ke public/images/games
            $data['foto'] = $namaFile;
        }

        Game::create($data);
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit(Game $game)
    {
        $kategoris = KategoriGame::all();
        return view('admin.games.edit', compact('game', 'kategoris'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_game_id' => 'required|exists:kategori_games,id',
            'min_pemain' => 'required|integer',
            'max_pemain' => 'required|integer',
            'durasi_menit' => 'required|integer',
            'age' => ['nullable', Rule::in(Game::AGES)],
            'difficulty' => ['nullable', Rule::in(Game::DIFFICULTIES)],
            'type' => ['nullable', Rule::in(Game::TYPES)],
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Proses Upload Gambar Baru
        if ($request->hasFile('foto')) {
            // Hapus gambar lama jika ada
            $oldImagePath = public_path('images/games/' . $game->foto);
            if (File::exists($oldImagePath) && $game->foto) {
                File::delete($oldImagePath);
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/games'), $namaFile);
            $data['foto'] = $namaFile;
        }

        $game->update($data);
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy(Game $game)
    {
        // Hapus gambar saat data dihapus
        $imagePath = public_path('images/games/' . $game->foto);
        if (File::exists($imagePath) && $game->foto) {
            File::delete($imagePath);
        }
        
        $game->delete();
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
    }
}