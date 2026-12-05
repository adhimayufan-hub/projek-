@extends('layouts.admin')

@section('content')
<div class="p-3 sm:p-6 max-w-2xl mx-auto">
    <h1 class="text-xl sm:text-2xl font-bold text-[#7A0F1F] mb-5 sm:mb-6">Tambah Game Baru</h1>
    
    <!-- Pastikan ada enctype="multipart/form-data" agar gambar bisa terkirim -->
    <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf <!-- Token keamanan wajib Laravel -->
        
        <!-- Input Nama Game -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Nama Game</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]" required>
            @error('nama') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Input Kategori -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Kategori</label>
            <select name="kategori_game_id" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_game_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('kategori_game_id') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Input Pemain & Durasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2">Min Pemain</label>
                <input type="number" name="min_pemain" value="{{ old('min_pemain') }}" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]" required>
                @error('min_pemain') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Max Pemain</label>
                <input type="number" name="max_pemain" value="{{ old('max_pemain') }}" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]" required>
                @error('max_pemain') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Durasi (Menit)</label>
                <input type="number" name="durasi_menit" value="{{ old('durasi_menit') }}" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]" required>
                @error('durasi_menit') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Input Umur, Tingkat Kesulitan & Tipe -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2">Umur</label>
                <select name="age" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::AGES as $a)
                        <option value="{{ $a }}" @selected(old('age') === $a)>{{ $a === '-' ? '- (Tidak ada)' : $a }}</option>
                    @endforeach
                </select>
                @error('age') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tingkat Kesulitan</label>
                <select name="difficulty" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::DIFFICULTIES as $d)
                        <option value="{{ $d }}" @selected(old('difficulty') === $d)>{{ $d === '-' ? '- (Tidak ada)' : $d }}</option>
                    @endforeach
                </select>
                @error('difficulty') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tipe Game</label>
                <select name="type" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]">
                    <option value="">-- Pilih --</option>
                    @foreach(\App\Models\Game::TYPES as $t)
                        <option value="{{ $t }}" @selected(old('type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                @error('type') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Input Deskripsi -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm focus:outline-none focus:border-[#7A0F1F]">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Input Foto -->
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Foto Game (Opsional)</label>
            <input type="file" name="foto" accept="image/*" class="w-full border border-gray-300 rounded-lg p-2.5 sm:p-3 text-sm">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB.</p>
            @error('foto') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
            <button type="submit" class="w-full sm:w-auto bg-[#7A0F1F] text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-[#5a0b16] transition">Simpan Game</button>
            <a href="{{ route('admin.games.index') }}" class="w-full sm:w-auto text-center border border-gray-300 px-6 py-3 rounded-lg text-sm font-semibold hover:bg-gray-50 transition">Batal</a>
        </div>
    </form>
</div>
@endsection