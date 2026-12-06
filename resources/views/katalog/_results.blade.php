{{-- Bagian ini di-render ulang oleh pencarian live (lihat index.blade.php) --}}
@php
    $adaFilter = collect($filters ?? [])->filter()->isNotEmpty();
    $diffLabels = [
        'easy'    => __('messages.diff_easy'),
        'medium'  => __('messages.diff_medium'),
        'hard'    => __('messages.diff_hard'),
        'veteran' => __('messages.diff_veteran'),
        '-'       => '-',
    ];
@endphp

<style>
    .tt-game-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .tt-game-card:hover {
        transform: translateY(-8px) !important;
        box-shadow: 0 20px 25px -5px rgba(44, 30, 22, 0.16), 0 10px 10px -5px rgba(44, 30, 22, 0.08) !important;
        border-color: #D4AF37 !important;
    }
</style>

@if(($search ?? '') !== '')
    <p class="text-sm text-[#8B6E5A] mb-4 text-center">{{ __('messages.search_count', ['count' => $games->total(), 'term' => $search]) }}</p>
@elseif($adaFilter)
    <p class="text-sm text-[#8B6E5A] mb-4 text-center">{{ __('messages.filter_count', ['count' => $games->total()]) }}</p>
@endif

<!-- Grid Katalog Game (2 kolom di HP, 2 di sm, 3 di md, 4 di lg) -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
    @forelse($games as $game)
        @php
            $diffKey = strtolower(trim((string) ($game->difficulty ?? '')));
            $diffText = $diffLabels[$diffKey] ?? $game->difficulty;
        @endphp

        <!-- Membungkus seluruh kartu dengan tag <a> -->
        <a href="{{ route('katalog.show', $game->id) }}"
           class="tt-game-card group min-w-0 block bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover animate-fade-in-up">

            <!-- Bagian Gambar -->
            <div class="aspect-[4/3] bg-[#F7F0DC] relative overflow-hidden flex items-center justify-center">
                @if($game->foto)
                    <img src="{{ asset('images/games/' . $game->foto) }}" alt="{{ $game->nama }}" class="w-full h-full object-contain p-2 mix-blend-multiply group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-[#F5ECE1]">
                        <span class="text-xs sm:text-sm font-medium">{{ __('messages.no_image') }}</span>
                    </div>
                @endif

                <!-- Badge Kategori -->
                <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-[#D4AF37] text-[#2C1E16] px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold max-w-[85%] truncate">
                    {{ $game->kategori->nama ?? 'Game' }}
                </span>
            </div>

            <!-- Bagian Teks -->
            <div class="p-3 sm:p-5">
                <h3 class="text-sm sm:text-xl font-bold text-[#7A0F1F] leading-snug">{{ $game->nama }}</h3>
                <p class="text-xs sm:text-sm text-[#8B6E5A] mt-1.5 sm:mt-2 leading-relaxed">
                    👥 {{ $game->min_pemain }}-{{ $game->max_pemain }} {{ __('messages.players') }} <br>
                    ⏱ {{ $game->durasi_menit }} {{ __('messages.minutes') }} <br>
                    🎂 {{ $game->age }} | ⚙️ {{ $diffText }} <br>
                    🏷️ {{ $game->type }}
                </p>
            </div>
        </a>
    @empty
        <!-- Jika data kosong -->
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 text-lg">{{ __('messages.no_games') }}</p>
            @if($adaFilter)
                <p class="text-sm text-[#8B6E5A] mt-2">{{ __('messages.no_games_hint') }}</p>
            @endif
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-10 flex justify-center">
    {{ $games->links() }}
</div>