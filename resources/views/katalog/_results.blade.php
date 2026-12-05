{{-- Bagian ini di-render ulang oleh pencarian live (lihat index.blade.php) --}}
@if(($search ?? '') !== '')
    <p class="text-sm text-[#8B6E5A] mb-4 text-center">{{ __('messages.search_count', ['count' => $games->total(), 'term' => $search]) }}</p>
@endif

<!-- Grid Katalog Game -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($games as $game)
        <!-- Membungkus seluruh kartu dengan tag <a> -->
        <a href="{{ route('katalog.show', $game->id) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover animate-fade-in-up">

            <!-- Bagian Gambar -->
            <div class="aspect-[4/3] bg-[#F7F0DC] relative overflow-hidden flex items-center justify-center">
                @if($game->foto)
                    <img src="{{ asset('images/games/' . $game->foto) }}" alt="{{ $game->nama }}" class="w-full h-full object-contain p-2 mix-blend-multiply group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-[#F5ECE1]">
                        <span class="text-sm font-medium">{{ __('messages.no_image') }}</span>
                    </div>
                @endif

                <!-- Badge Kategori -->
                <span class="absolute top-3 right-3 bg-[#D4AF37] text-[#2C1E16] px-3 py-1 rounded-full text-xs font-bold">
                    {{ $game->kategori->nama ?? 'Game' }}
                </span>
            </div>

            <!-- Bagian Teks -->
            <div class="p-5">
                <h3 class="text-xl font-bold text-[#7A0F1F]">{{ $game->nama }}</h3>
                <p class="text-sm text-[#8B6E5A] mt-2">
                    👥 {{ $game->min_pemain }}-{{ $game->max_pemain }} {{ __('messages.players') }} <br>
                    ⏱ {{ $game->durasi_menit }} {{ __('messages.minutes') }} <br>
                    🎂 {{ $game->age }} | ⚙️ {{ $game->difficulty }} <br>
                    🏷️ {{ $game->type }}
                </p>
            </div>
        </a>
    @empty
        <!-- Jika data kosong -->
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 text-lg">{{ __('messages.no_games') }}</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-10 flex justify-center">
    {{ $games->links() }}
</div>