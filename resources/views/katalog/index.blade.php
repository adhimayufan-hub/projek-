@extends('layouts.app')

@section('content')
@php
    $activeCount = collect($filters)->filter()->count();
    $adaFilter   = $activeCount > 0 || (($search ?? '') !== '');
    $labelClass  = 'block text-xs font-semibold text-[#8B6E5A] mb-1 ml-2 truncate';
    $btnClass    = 'w-full min-w-0 px-3 py-2 border border-[#E6DACE] rounded-full bg-white text-xs sm:text-sm text-[#2C1E16] focus:outline-none focus:border-[#7A0F1F] flex items-center justify-between gap-1.5 text-left';
    $menuClass   = 'tt-dd-menu hidden absolute left-0 right-0 mt-1.5 bg-white border border-[#E6DACE] rounded-2xl shadow-lg py-1 z-40 max-h-52 overflow-y-auto text-xs sm:text-sm';

    $dropdowns = [
        ['id' => 'pemain',   'name' => 'pemain',   'label' => __('messages.filter_players'),  'current' => $filters['pemain'] ? (string) $filters['pemain'] : '', 'options' => collect(range(1, 6))->map(fn ($n) => ['value' => (string) $n, 'label' => $n === 6 ? '6+' : (string) $n])],
        ['id' => 'durasi',   'name' => 'durasi',   'label' => __('messages.filter_duration'),  'current' => (string) ($filters['durasi'] ?? ''),   'options' => collect($durasiList)->map(fn ($d) => ['value' => $d, 'label' => __('messages.dur_' . $d)])],
        ['id' => 'age',      'name' => 'age',      'label' => __('messages.filter_age'),       'current' => (string) ($filters['age'] ?? ''),      'options' => collect($ageList)->map(fn ($a) => ['value' => $a, 'label' => $a])],
        ['id' => 'level',    'name' => 'level',    'label' => __('messages.filter_level'),     'current' => (string) ($filters['level'] ?? ''),    'options' => collect($levelList)->map(fn ($l) => ['value' => $l, 'label' => $l])],
        ['id' => 'type',     'name' => 'type',     'label' => __('messages.filter_type'),      'current' => (string) ($filters['type'] ?? ''),     'options' => collect($typeList)->map(fn ($t) => ['value' => $t, 'label' => $t])],
        ['id' => 'kategori', 'name' => 'kategori', 'label' => __('messages.filter_category'),  'current' => (string) ($filters['kategori'] ?? ''), 'options' => collect($kategoriList)->map(fn ($k) => ['value' => $k, 'label' => $k])],
    ];

    $diffLabels = [
        'Easy'    => __('messages.diff_easy'),
        'Medium'  => __('messages.diff_medium'),
        'Hard'    => __('messages.diff_hard'),
        'Veteran' => __('messages.diff_veteran'),
    ];

    $dropdowns = [
        ['id' => 'pemain',   'name' => 'pemain',   'label' => __('messages.filter_players'),  'current' => $filters['pemain'] ? (string) $filters['pemain'] : '', 'options' => collect(range(1, 6))->map(fn ($n) => ['value' => (string) $n, 'label' => $n === 6 ? '6+' : (string) $n])],
        ['id' => 'durasi',   'name' => 'durasi',   'label' => __('messages.filter_duration'),  'current' => (string) ($filters['durasi'] ?? ''),   'options' => collect($durasiList)->map(fn ($d) => ['value' => $d, 'label' => __('messages.dur_' . $d)])],
        ['id' => 'age',      'name' => 'age',      'label' => __('messages.filter_age'),       'current' => (string) ($filters['age'] ?? ''),      'options' => collect($ageList)->map(fn ($a) => ['value' => $a, 'label' => $a])],
        ['id' => 'level',    'name' => 'level',    'label' => __('messages.filter_level'),     'current' => (string) ($filters['level'] ?? ''),    'options' => collect($levelList)->map(fn ($l) => ['value' => $l, 'label' => $diffLabels[$l] ?? $l])],
        ['id' => 'type',     'name' => 'type',     'label' => __('messages.filter_type'),      'current' => (string) ($filters['type'] ?? ''),     'options' => collect($typeList)->map(fn ($t) => ['value' => $t, 'label' => $t])],
        ['id' => 'kategori', 'name' => 'kategori', 'label' => __('messages.filter_category'),  'current' => (string) ($filters['kategori'] ?? ''), 'options' => collect($kategoriList)->map(fn ($k) => ['value' => $k, 'label' => $k])],
    ];
@endphp

<div class="max-w-7xl mx-auto px-4 py-12 min-h-screen">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold mb-4 text-[#7A0F1F]">{{ __('messages.catalog_title') }}</h1>
        <p class="text-[#8B6E5A]">{{ __('messages.catalog_desc') }}</p>
    </div>

    <form id="search-form" method="GET" action="{{ url('/katalog') }}" class="max-w-3xl mx-auto mb-10 relative" autocomplete="off">
        <!-- Baris Search + 1 Tombol Ikon Filter -->
        <div class="flex items-center gap-2.5 max-w-xl mx-auto">
            <div class="relative flex-1 min-w-0">
                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">🔍</span>
                <input id="game-search" type="text" name="search" value="{{ $search ?? '' }}" placeholder="{{ __('messages.search_placeholder') }}"
                       class="w-full min-w-0 pl-12 pr-14 py-3 border border-[#E6DACE] rounded-full bg-white focus:outline-none focus:border-[#7A0F1F]">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                    <svg id="search-spinner" class="hidden animate-spin h-4 w-4 text-[#7A0F1F]" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <button id="search-clear" type="button" aria-label="{{ __('messages.search_clear') }}"
                            class="{{ ($search ?? '') === '' ? 'hidden' : '' }} text-gray-400 hover:text-[#7A0F1F] text-2xl leading-none">&times;</button>
                </div>
            </div>

            <!-- Tombol Ikon Filter (tanpa teks) -->
            <button id="filter-trigger" type="button" aria-expanded="false" aria-controls="filter-popover"
                    class="relative shrink-0 w-12 h-12 rounded-full border border-[#E6DACE] bg-white text-[#7A0F1F] hover:bg-[#F7F0DC] flex items-center justify-center shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M7 12h10M10 18h4"/>
                </svg>
                <span id="filter-badge"
                      class="{{ $activeCount === 0 ? 'hidden' : '' }} absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-[#7A0F1F] text-white text-[11px] font-bold flex items-center justify-center">
                    {{ $activeCount }}
                </span>
            </button>
        </div>

        <!-- Popover Panel Mengambang -->
        <div id="filter-popover" class="hidden absolute left-0 right-0 mt-3 bg-white border border-[#E6DACE] rounded-3xl shadow-xl p-4 sm:p-5 z-30">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($dropdowns as $dd)
                    @php
                        $activeOpt = $dd['options']->firstWhere('value', $dd['current']);
                        $displayText = $activeOpt ? $activeOpt['label'] : __('messages.filter_all');
                    @endphp
                    <div class="min-w-0 relative tt-dd">
                        <label for="f-{{ $dd['id'] }}" class="{{ $labelClass }}">{{ $dd['label'] }}</label>
                        <input type="hidden" name="{{ $dd['name'] }}" value="{{ $dd['current'] }}" data-filter-input>
                        <button id="f-{{ $dd['id'] }}" type="button" aria-expanded="false" class="{{ $btnClass }}">
                            <span class="truncate" data-dd-label>{{ $displayText }}</span>
                            <span class="text-[#8B6E5A] text-[10px] shrink-0">&#9662;</span>
                        </button>
                        <div class="{{ $menuClass }}" role="listbox">
                            <button type="button" data-value=""
                                    class="w-full px-3.5 py-2 text-left hover:bg-[#F7F0DC] {{ $dd['current'] === '' ? 'font-semibold text-[#7A0F1F] bg-[#FDF8F0]' : 'text-[#2C1E16]' }}">
                                {{ __('messages.filter_all') }}
                            </button>
                            @foreach($dd['options'] as $opt)
                                <button type="button" data-value="{{ $opt['value'] }}"
                                        class="w-full px-3.5 py-2 text-left hover:bg-[#F7F0DC] {{ $dd['current'] === $opt['value'] ? 'font-semibold text-[#7A0F1F] bg-[#FDF8F0]' : 'text-[#2C1E16]' }}">
                                    {{ $opt['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-3 border-t border-[#F0E6DA] flex items-center justify-between">
                <button id="filter-reset" type="button"
                        class="{{ $adaFilter ? '' : 'hidden' }} inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-semibold text-[#7A0F1F] bg-[#F7F0DC] hover:bg-[#EFE3C4] transition">
                    <span>&#8634;</span>
                    <span>{{ __('messages.filter_reset') }}</span>
                </button>
                <button id="filter-close" type="button"
                        class="ml-auto px-4 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-[#7A0F1F] text-white hover:bg-[#5a0b16] transition">
                    OK
                </button>
            </div>
        </div>
    </form>

    <div id="katalog-results" aria-live="polite">
        @include('katalog._results')
    </div>
</div>

<script>
(function () {
    const form         = document.getElementById('search-form');
    const input        = document.getElementById('game-search');
    const trigger      = document.getElementById('filter-trigger');
    const popover      = document.getElementById('filter-popover');
    const closeBtn     = document.getElementById('filter-close');
    const badge        = document.getElementById('filter-badge');
    const filterInputs = [...form.querySelectorAll('[data-filter-input]')];
    const dropdowns    = [...form.querySelectorAll('.tt-dd')];
    const results      = document.getElementById('katalog-results');
    const spinner      = document.getElementById('search-spinner');
    const clearBtn     = document.getElementById('search-clear');
    const resetBtn     = document.getElementById('filter-reset');
    const allLabel     = @json(__('messages.filter_all'));
    const errorMsg     = @json(__('messages.search_error'));
    let timer = null, controller = null;

    function closeAllMenus(exceptEl) {
        dropdowns.forEach((dd) => {
            if (dd === exceptEl) return;
            dd.querySelector('.tt-dd-menu').classList.add('hidden');
            dd.querySelector('button[id^="f-"]').setAttribute('aria-expanded', 'false');
        });
    }

    function setPopover(open) {
        popover.classList.toggle('hidden', !open);
        trigger.setAttribute('aria-expanded', String(open));
        if (!open) closeAllMenus(null);
    }

    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        setPopover(popover.classList.contains('hidden'));
    });
    closeBtn.addEventListener('click', () => setPopover(false));
    popover.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('click', () => setPopover(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setPopover(false);
    });

    function setDropdownValue(dd, value, label) {
        const hiddenInput = dd.querySelector('[data-filter-input]');
        const labelSpan   = dd.querySelector('[data-dd-label]');
        hiddenInput.value = value;
        labelSpan.textContent = label || allLabel;

        dd.querySelectorAll('.tt-dd-menu button').forEach((btn) => {
            const active = btn.dataset.value === value;
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('text-[#7A0F1F]', active);
            btn.classList.toggle('bg-[#FDF8F0]', active);
            btn.classList.toggle('text-[#2C1E16]', !active);
        });
    }

    dropdowns.forEach((dd) => {
        const ddBtn  = dd.querySelector('button[id^="f-"]');
        const ddMenu = dd.querySelector('.tt-dd-menu');

        ddBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = ddMenu.classList.contains('hidden');
            closeAllMenus(willOpen ? dd : null);
            ddMenu.classList.toggle('hidden', !willOpen);
            ddBtn.setAttribute('aria-expanded', String(willOpen));
        });

        ddMenu.querySelectorAll('button').forEach((optBtn) => {
            optBtn.addEventListener('click', () => {
                setDropdownValue(dd, optBtn.dataset.value, optBtn.textContent.trim());
                ddMenu.classList.add('hidden');
                ddBtn.setAttribute('aria-expanded', 'false');
                search(0);
            });
        });
    });

    function buildUrl() {
        const url = new URL(form.action);
        const term = input.value.trim();
        if (term) url.searchParams.set('search', term);
        filterInputs.forEach((inp) => { if (inp.value) url.searchParams.set(inp.name, inp.value); });
        return url;
    }

    let last = buildUrl().search;

    function syncButtons() {
        const count     = filterInputs.filter((inp) => inp.value !== '').length;
        const hasSearch = input.value.trim() !== '';
        clearBtn.classList.toggle('hidden', input.value === '');
        resetBtn.classList.toggle('hidden', !(hasSearch || count > 0));
        badge.textContent = String(count);
        badge.classList.toggle('hidden', count === 0);
    }

    async function load() {
        if (controller) controller.abort();
        const ctl = controller = new AbortController();
        spinner.classList.remove('hidden');
        const url = buildUrl();

        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: ctl.signal });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            results.innerHTML = await res.text();
            history.replaceState(null, '', url);
            if (window.ttReveal) window.ttReveal(results);
            else results.querySelectorAll('*').forEach((el) => el.classList.add('reveal-skip'));
        } catch (e) {
            if (e.name !== 'AbortError') {
                results.insertAdjacentHTML('afterbegin', '<div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm text-center">' + errorMsg + '</div>');
            }
        } finally {
            if (ctl === controller) spinner.classList.add('hidden');
        }
    }

    function search(delay) {
        syncButtons();
        clearTimeout(timer);
        timer = setTimeout(() => {
            const next = buildUrl().search;
            if (next === last) return;
            last = next;
            load();
        }, delay);
    }

    input.addEventListener('input', () => search(250));
    clearBtn.addEventListener('click', () => { input.value = ''; input.focus(); search(0); });
    resetBtn.addEventListener('click', () => {
        input.value = '';
        dropdowns.forEach((dd) => setDropdownValue(dd, '', allLabel));
        search(0);
    });
    form.addEventListener('submit', (e) => { e.preventDefault(); search(0); });
})();
</script>
@endsection