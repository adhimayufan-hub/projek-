{{--
    Animasi masuk admin.
      mode 'login' : dipakai di halaman login  -> layar loading muncul saat tombol "Masuk" ditekan.
      mode 'enter' : dipakai di layouts/admin  -> setelah login berhasil, loading berlanjut, lalu
                     muncul "Selamat datang", layar membuka seperti iris, dan isi dashboard masuk satu per satu.
    Hanya tampil sesudah login (penanda disimpan di sessionStorage), jadi pindah halaman biasa tidak terpengaruh.
    CSS & JS ada di file ini (tidak perlu npm run build).
--}}
@php $mode = $mode ?? 'enter'; @endphp

@verbatim
<style>
    #tt-enter { position: fixed; inset: 0; z-index: 9999; display: none; align-items: center; justify-content: center;
        background: radial-gradient(circle at 50% 38%, #8f1426 0%, #7A0F1F 55%, #5a0b16 100%); color: #FDF8F0; font-family: 'Poppins', sans-serif; }
    html.tt-entering #tt-enter, #tt-enter.tt-show { display: flex; }
    #tt-enter.tt-show { animation: ttFadeIn .3s ease-out both; }
    /* jaga-jaga: kalau script gagal, layar ini hilang sendiri setelah 6 detik */
    html.tt-entering #tt-enter:not(.tt-open) { animation: ttFailsafe .01s 6s forwards; }

    #tt-enter .tt-inner { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 1.5rem; }
    #tt-enter .tt-logo { width: 104px; height: 104px; object-fit: contain; animation: ttPulse 1.8s ease-in-out infinite; }
    #tt-enter .tt-text { position: relative; height: 3.6rem; width: 18rem; max-width: 80vw; margin: 1rem 0 1.1rem; }
    #tt-enter .tt-line { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.35; transition: opacity .2s ease, transform .3s ease; }
    #tt-enter .tt-line-load { font-size: .95rem; letter-spacing: .04em; opacity: .9; }
    #tt-enter .tt-line-welcome { opacity: 0; transform: translateY(10px); font-size: .9rem; }
    #tt-enter .tt-line-welcome b { font-family: 'Merriweather', serif; font-size: 1.45rem; color: #F7F0DC; }
    #tt-enter.tt-welcome .tt-line-load { opacity: 0; transform: translateY(-10px); }
    #tt-enter.tt-welcome .tt-line-welcome { opacity: 1; transform: none; transition: opacity .35s ease .18s, transform .35s ease .18s; }

    #tt-enter .tt-bar { width: 14rem; max-width: 70vw; height: 4px; border-radius: 4px; background: rgba(253, 248, 240, .22); overflow: hidden; }
    #tt-enter .tt-bar span { display: block; height: 100%; border-radius: 4px; background: linear-gradient(90deg, #FDF8F0, #D4AF37); }
    #tt-enter.tt-mode-enter .tt-bar span { width: 100%; animation: ttFill .9s cubic-bezier(.4, 0, .2, 1) both; }
    #tt-enter.tt-mode-login .tt-bar span { width: 42%; animation: ttSlide 1.1s ease-in-out infinite; }

    /* layar membuka (iris menyusut ke tengah) */
    #tt-enter.tt-open { animation: ttIris .8s cubic-bezier(.7, 0, .2, 1) forwards; pointer-events: none; }
    #tt-enter.tt-open .tt-inner { animation: ttZoomOut .6s ease-in forwards; }

    @keyframes ttFadeIn   { from { opacity: 0; } to { opacity: 1; } }
    @keyframes ttPulse    { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.07); } }
    @keyframes ttFill     { from { width: 35%; } to { width: 100%; } }
    @keyframes ttSlide    { 0% { transform: translateX(-110%); } 100% { transform: translateX(260%); } }
    @keyframes ttIris     { from { clip-path: circle(150% at 50% 50%); } to { clip-path: circle(0% at 50% 50%); } }
    @keyframes ttZoomOut  { to { transform: scale(1.25); opacity: 0; } }
    @keyframes ttFailsafe { to { opacity: 0; visibility: hidden; pointer-events: none; } }

    /* isi dashboard masuk setelah layar membuka (hanya saat baru login) */
    @keyframes ttSlideL { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: none; } }
    @keyframes ttDrop   { from { opacity: 0; transform: translateY(-100%); } to { opacity: 1; transform: none; } }
    @keyframes ttUp     { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: none; } }
    @media (min-width: 1024px) { html.tt-revealed #sidebar { animation: ttSlideL .7s cubic-bezier(.22, .7, .2, 1) backwards; } }
    html.tt-revealed main > header { animation: ttDrop .6s cubic-bezier(.22, .7, .2, 1) .1s backwards; }
    html.tt-revealed main > div > * > * { animation: ttUp .7s cubic-bezier(.22, .7, .2, 1) backwards; }
    html.tt-revealed main > div > * > *:nth-child(1) { animation-delay: .20s; }
    html.tt-revealed main > div > * > *:nth-child(2) { animation-delay: .30s; }
    html.tt-revealed main > div > * > *:nth-child(3) { animation-delay: .40s; }
    html.tt-revealed main > div > * > *:nth-child(4) { animation-delay: .50s; }
    html.tt-revealed main > div > * > *:nth-child(n+5) { animation-delay: .60s; }

    @media (prefers-reduced-motion: reduce) {
        #tt-enter .tt-logo, #tt-enter .tt-bar span, #tt-enter.tt-show { animation: none; }
    }
</style>
@endverbatim

@if($mode === 'enter')
{{-- Dipasang tepat setelah <body>: kalau baru login, layar loading langsung menutup halaman (tanpa berkedip) --}}
<script>
    (function () {
        try { if (sessionStorage.getItem('ttAdminEnter')) document.documentElement.classList.add('tt-entering'); } catch (e) {}
    })();
</script>
<div id="tt-enter" class="tt-mode-enter" aria-hidden="true">
    <div class="tt-inner">
        <img class="tt-logo" src="{{ asset('images/Cream Logo.png') }}" alt="">
        <div class="tt-text">
            <div class="tt-line tt-line-load">Menyiapkan dashboard...</div>
            <div class="tt-line tt-line-welcome">Selamat datang,<b>{{ Auth::user()->name ?? 'Admin' }}</b></div>
        </div>
        <div class="tt-bar"><span></span></div>
    </div>
</div>
@else
<div id="tt-enter" class="tt-mode-login" aria-hidden="true">
    <div class="tt-inner">
        <img class="tt-logo" src="{{ asset('images/Cream Logo.png') }}" alt="">
        <div class="tt-text">
            <div class="tt-line tt-line-load">Memverifikasi akun...</div>
        </div>
        <div class="tt-bar"><span></span></div>
    </div>
</div>
@endif

@verbatim
<script>
(function () {
    var KEY = 'ttAdminEnter';
    var html = document.documentElement;
    var el = document.getElementById('tt-enter');
    if (!el) return;
    var isEnter = el.classList.contains('tt-mode-enter');
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (isEnter) {
        // ---------- Halaman admin: lanjutkan loading -> sambutan -> layar membuka ----------
        if (!html.classList.contains('tt-entering')) return;
        try { sessionStorage.removeItem(KEY); } catch (e) {}

        function finish() {
            html.classList.remove('tt-entering');
            setTimeout(function () { html.classList.remove('tt-revealed'); }, 1600);
        }
        if (reduce) { finish(); return; }

        setTimeout(function () { el.classList.add('tt-welcome'); }, 900);          // "Selamat datang, ..."
        setTimeout(function () {                                                    // layar membuka + isi masuk
            html.classList.add('tt-revealed');
            el.classList.add('tt-open');
        }, 1650);
        setTimeout(finish, 1650 + 850);
    } else {
        // ---------- Halaman login: tampilkan loading saat form dikirim ----------
        try { sessionStorage.removeItem(KEY); } catch (e) {}                        // login gagal / kembali ke halaman ini -> hapus penanda lama
        var form = document.querySelector('form[action*="login"]') || document.querySelector('form');
        if (!form) return;
        var btn = form.querySelector('button[type="submit"]');
        var label = btn ? btn.innerHTML : '';

        form.addEventListener('submit', function () {
            try { sessionStorage.setItem(KEY, '1'); } catch (e) {}
            el.classList.add('tt-show');
            if (btn) {
                btn.innerHTML = 'MEMVERIFIKASI...';
                setTimeout(function () { btn.disabled = true; }, 0);               // cegah klik ganda setelah form terkirim
            }
        });

        // tombol Back di browser: kembalikan tampilan semula
        window.addEventListener('pageshow', function (e) {
            if (!e.persisted) return;
            el.classList.remove('tt-show');
            try { sessionStorage.removeItem(KEY); } catch (err) {}
            if (btn) { btn.disabled = false; btn.innerHTML = label; }
        });
    }
})();
</script>
@endverbatim