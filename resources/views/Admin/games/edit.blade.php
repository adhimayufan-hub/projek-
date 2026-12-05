@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-[#7A0F1F] mb-6">Edit Game: {{ $game->nama }}</h1>
    
    <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf @method('PUT') <!-- PENTING UNTUK EDIT -->

        <div class="mb-6">
            <label class="block font-medium mb-2">Foto Game Saat Ini</label>
            @if($game->foto)
                <img src="{{ asset('images/games/' . $game->foto) }}" alt="Foto Game" class="h-32 object-cover rounded-lg mb-2 border">
            @else
                <p class="text-sm text-gray-500 mb-2">Belum ada foto.</p>
            @endif
            
            <label class="block font-medium mb-2">Ganti Foto (Opsional)</label>
            <input type="file" name="foto" accept="image/*" class="w-full border rounded-lg p-3">
        </div>


        <div class="mb-4">
            <label class="block font-medium mb-2">Nama Game</label>
            <input type="text" name="nama" value="{{ $game->nama }}" class="w-full border rounded-lg p-3" required>
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-2">Kategori</label>
            <select name="kategori_game_id" class="w-full border rounded-lg p-3" required>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ $game->kategori_game_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block font-medium mb-2">Min Pemain</label>
                <input type="number" name="min_pemain" value="{{ $game->min_pemain }}" class="w-full border rounded-lg p-3" required>
            </div>
            <div>
                <label class="block font-medium mb-2">Max Pemain</label>
                <input type="number" name="max_pemain" value="{{ $game->max_pemain }}" class="w-full border rounded-lg p-3" required>
            </div>
            <div>
                <label class="block font-medium mb-2">Durasi (Menit)</label>
                <input type="number" name="durasi_menit" value="{{ $game->durasi_menit }}" class="w-full border rounded-lg p-3" required>
            </div>
        </div>
 fitur-reservasi
=======
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block font-medium mb-2">Umur</label>
                <select name="age" class="w-full border rounded-lg p-3">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::AGES as $a)
                        <option value="{{ $a }}" @selected(old('age', $game->age) === $a)>{{ $a === '-' ? '- (Tidak ada)' : $a }}</option>
                    @endforeach
                </select>
                @error('age') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium mb-2">Tingkat Kesulitan</label>
                <select name="difficulty" class="w-full border rounded-lg p-3">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::DIFFICULTIES as $d)
                        <option value="{{ $d }}" @selected(old('difficulty', $game->difficulty) === $d)>{{ $d === '-' ? '- (Tidak ada)' : $d }}</option>
                    @endforeach
                </select>
                @error('difficulty') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium mb-2">Tipe Game</label>
                <select name="type" class="w-full border rounded-lg p-3">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::TYPES as $t)
                        <option value="{{ $t }}" @selected(old('type', $game->type) === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
main
        <div class="mb-6">
            <label class="block font-medium mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border rounded-lg p-3">{{ $game->deskripsi }}</textarea>
        </div>
        <div class="flex gap-4">
            <button type="submit" class="bg-[#7A0F1F] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#5a0b16]">Update Game</button>
            <a href="{{ route('admin.games.index') }}" class="border border-gray-300 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection