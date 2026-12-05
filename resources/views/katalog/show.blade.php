@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-16 min-h-screen">
    <!-- Tombol Kembali -->
    <a href="/katalog" class="text-sm font-semibold text-[#7A0F1F] hover:underline mb-6 inline-block">
        &larr; {{ __('messages.back_to_catalog') }}
    </a>

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden flex flex-col md:flex-row">
        <!-- Gambar Game -->
        <div class="md:w-1/2 h-72 md:h-auto md:min-h-[26rem] bg-[#F7F0DC] flex items-center justify-center p-6">
            @if($game->foto)
                <img src="{{ asset('images/games/' . $game->foto) }}" alt="{{ $game->nama }}" class="max-w-full max-h-full md:max-h-[24rem] object-contain mix-blend-multiply">
            @else
                <div class="w-full py-16 flex items-center justify-center text-gray-400">
                    <span>{{ __('messages.no_image') }}</span>
                </div>
            @endif
        </div>

        <!-- Detail Game -->
        <div class="md:w-1/2 p-8 flex flex-col justify-center">
            <span class="text-sm font-bold text-[#D4AF37] uppercase tracking-wider mb-2">{{ $game->kategori->nama ?? 'Board Game' }}</span>
            <h1 class="text-4xl font-bold text-[#7A0F1F] mb-4">{{ $game->nama }}</h1>
            
            <div class="flex gap-4 mb-6 text-sm font-medium text-[#8B6E5A]">
                <span class="bg-[#F7F0DC] px-3 py-1 rounded-full">👥 {{ $game->min_pemain }}-{{ $game->max_pemain }} {{ __('messages.players') }}</span>
                <span class="bg-[#F7F0DC] px-3 py-1 rounded-full">⏱ {{ $game->durasi_menit }} {{ __('messages.minutes') }}</span>
            </div>

            <p class="text-gray-600 leading-relaxed mb-8">
                {{ $game->deskripsi ?? __('messages.no_description') }}
            </p>

            <a href="/reservasi" class="bg-[#7A0F1F] hover:bg-[#5a0b16] text-white text-center py-3 rounded-xl font-bold transition duration-300">
                {{ __('messages.reserve_this_game') }}
            </a>
        </div>
    </div>
</div>
@endsection