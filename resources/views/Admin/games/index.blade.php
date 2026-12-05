@extends('layouts.admin')

@section('content')
<div class="p-3 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-[#7A0F1F]">Kelola Katalog Game</h1>
        <a href="{{ route('admin.games.create') }}" class="w-full sm:w-auto text-center bg-[#7A0F1F] text-white px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium hover:bg-[#5a0b16] transition">
            + Tambah Game
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3.5 sm:p-4 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <!-- Pencarian live: hasil muncul saat mengetik, tanpa Enter -->
    <form id="search-form" method="GET" action="{{ route('admin.games.index') }}" class="relative w-full sm:max-w-md mb-4" autocomplete="off">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">🔍</span>
        <input id="game-search" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama game..."
               class="w-full pl-11 pr-20 py-2.5 sm:py-3 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:border-[#7A0F1F] focus:ring-4 focus:ring-[#7A0F1F]/10 transition">
        <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-2">
            <svg id="search-spinner" class="hidden animate-spin h-4 w-4 text-[#7A0F1F]" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <button id="search-clear" type="button" aria-label="Hapus pencarian"
                    class="{{ ($search ?? '') === '' ? 'hidden' : '' }} text-gray-400 hover:text-[#7A0F1F] text-xl leading-none">&times;</button>
        </div>
    </form>

    <div id="games-table">
        @include('admin.games._table')
    </div>
</div>

<script>
(function () {
    const form    = document.getElementById('search-form');
    const input   = document.getElementById('game-search');
    const box     = document.getElementById('games-table');
    const spinner = document.getElementById('search-spinner');
    const clearBtn = document.getElementById('search-clear');
    let timer = null, controller = null, last = input.value.trim();

    async function load(term) {
        if (controller) controller.abort();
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
            box.innerHTML = await res.text();
            history.replaceState(null, '', url);
        } catch (e) {
            if (e.name !== 'AbortError') {
                box.insertAdjacentHTML('afterbegin',
                    '<div class="bg-red-100 text-red-700 p-3 rounded-lg mb-3 text-sm">Gagal memuat hasil pencarian. Coba lagi.</div>');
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

    input.addEventListener('input', () => search(250));
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && input.value) { input.value = ''; search(0); }
    });
    clearBtn.addEventListener('click', () => { input.value = ''; input.focus(); search(0); });
    form.addEventListener('submit', (e) => { e.preventDefault(); search(0); });
})();
</script>
@endsection