@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 min-h-screen">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4 text-[#7A0F1F]">{{ __('messages.catalog_title') }}</h1>
        <p class="text-[#8B6E5A]">{{ __('messages.catalog_desc') }}</p>
    </div>

fitur-reservasi
    <!-- Form Pencarian -->
    <form method="GET" action="/katalog" class="max-w-xl mx-auto mb-10 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('messages.search_placeholder') }}" class="w-full px-5 py-3 border border-[#E6DACE] rounded-full focus:outline-none focus:border-[#7A0F1F]">
        <button type="submit" class="bg-[#7A0F1F] hover:bg-[#5a0b16] text-white px-6 py-3 rounded-full font-semibold transition">{{ __('messages.search_btn') }}</button>
    </form>

    <!-- Grid Katalog Game -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($games as $game)
            <!-- Membungkus seluruh kartu dengan tag <a> -->
            <a href="{{ route('katalog.show', $game->id) }}" class="block bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover animate-fade-in-up">
                
                <!-- Bagian Gambar -->
                <div class="h-48 bg-gray-200 relative overflow-hidden">
                    @if($game->foto)
                        <img src="{{ asset('images/games/' . $game->foto) }}" alt="{{ $game->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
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
</div>
=======
    <!-- Pencarian live: hasil muncul saat mengetik, tanpa Enter -->
    <form id="search-form" method="GET" action="{{ url('/katalog') }}" class="relative max-w-xl mx-auto mb-10" autocomplete="off">
        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">🔍</span>
        <input id="game-search" type="text" name="search" value="{{ $search ?? '' }}" placeholder="{{ __('messages.search_placeholder') }}"
               class="w-full pl-12 pr-20 py-3 border border-[#E6DACE] rounded-full bg-white focus:outline-none focus:border-[#7A0F1F]">
        <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
            <svg id="search-spinner" class="hidden animate-spin h-4 w-4 text-[#7A0F1F]" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <button id="search-clear" type="button" aria-label="{{ __('messages.search_clear') }}"
                    class="{{ ($search ?? '') === '' ? 'hidden' : '' }} text-gray-400 hover:text-[#7A0F1F] text-2xl leading-none">&times;</button>
        </div>
    </form>

    <div id="katalog-results">
        @include('katalog._results')
    </div>
</div>

<script>
(function () {
    const form     = document.getElementById('search-form');
    const input    = document.getElementById('game-search');
    const results  = document.getElementById('katalog-results');
    const spinner  = document.getElementById('search-spinner');
    const clearBtn = document.getElementById('search-clear');
    const errorMsg = @json(__('messages.search_error'));
    let timer = null, controller = null, last = input.value.trim();

    async function load(term) {
        if (controller) controller.abort();          // batalkan permintaan lama yang belum selesai
        const ctl = controller = new AbortController();
        spinner.classList.remove('hidden');

        const url = new URL(form.action);
        if (term) url.searchParams.set('search', term);

        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: ctl.signal,
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            results.innerHTML = await res.text();
            history.replaceState(null, '', url);     // refresh halaman tetap membawa kata kunci

            // kartu hasil fetch ikut animasi muncul (lihat resources/js/animations.js)
            if (window.ttReveal) window.ttReveal(results);
            else results.querySelectorAll('*').forEach((el) => el.classList.add('reveal-skip'));
        } catch (e) {
            if (e.name !== 'AbortError') {
                results.insertAdjacentHTML('afterbegin',
                    '<div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm text-center">' + errorMsg + '</div>');
            }
        } finally {
            if (ctl === controller) spinner.classList.add('hidden');
        }
    }

    function search(delay) {
        clearBtn.classList.toggle('hidden', input.value === '');
        clearTimeout(timer);
        timer = setTimeout(() => {
            const term = input.value.trim();
            if (term === last) return;
            last = term;
            load(term);
        }, delay);
    }

    input.addEventListener('input', () => search(250));          // jeda 250 ms supaya server tidak kebanjiran request
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && input.value) { input.value = ''; search(0); }
    });
    clearBtn.addEventListener('click', () => { input.value = ''; input.focus(); search(0); });
    form.addEventListener('submit', (e) => { e.preventDefault(); search(0); });
})();
</script>
 main
@endsection