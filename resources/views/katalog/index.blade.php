@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 min-h-screen">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4 text-[#7A0F1F]">{{ __('messages.catalog_title') }}</h1>
        <p class="text-[#8B6E5A]">{{ __('messages.catalog_desc') }}</p>
    </div>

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
@endsection