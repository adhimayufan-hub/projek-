{{--
    Seksi informasi Loyalty Card (halaman beranda, di atas peta).
    Hanya informasi: kartu ditekan / tombol "Info Selengkapnya" ditekan -> kartu berputar,
    membesar ke tengah layar, lalu detail muncul.
    Seluruh CSS & JS ada di file ini (tidak perlu npm run build).
    Dipakai dengan:  @include('partials.loyalty-info')
--}}
@verbatim
<style>
    /* ---------- Seksi di halaman ---------- */
    .lc-section { background: #FDF8F0; padding: 4rem 1rem; overflow: hidden; }
    .lc-inner { max-width: 64rem; margin: 0 auto; }
    .lc-head { text-align: center; margin-bottom: 2.5rem; }
    .lc-head h2 { font-size: 1.875rem; font-weight: 700; color: #7A0F1F; margin: 0 0 .5rem; }
    .lc-head p { color: #8B6E5A; margin: 0; }
    .lc-grid { display: grid; gap: 2rem; align-items: center; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 768px) { .lc-grid { grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 3rem; } }

    /* ---------- Kartu 3D ---------- */
    .lc-float { width: min(100%, 440px); margin-inline: auto; cursor: pointer; outline-offset: 8px; border-radius: 20px; animation: lcFloat 6s ease-in-out infinite; }
    @keyframes lcFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    .lc-scale { width: 100%; container-type: inline-size; perspective: 1400px; }
    .lc-card { position: relative; width: 100%; aspect-ratio: 1.6 / 1; transform-style: preserve-3d; transition: transform .7s cubic-bezier(.3, .7, .2, 1); }
    .lc-float:hover .lc-card { transform: rotateY(-10deg) rotateX(5deg) translateY(-4px); }
    .lc-face { position: absolute; inset: 0; border-radius: 4.2cqw; overflow: hidden; backface-visibility: hidden; -webkit-backface-visibility: hidden; box-shadow: 0 18px 40px -14px rgba(60, 10, 18, .55); }
    .lc-back { transform: rotateY(180deg); background: #7A0F1F; }
    .lc-back svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block; }

    /* sisi depan (krem) */
    .lc-front { background: #FBF4E8; color: #7A0F1F; font-family: 'Poppins', sans-serif; }
    .lc-watermark { position: absolute; width: 62cqw; left: -6cqw; top: -4cqw; opacity: .09; pointer-events: none; transform: rotate(-8deg); }
    .lc-front-body { position: absolute; inset: 0; padding: 5cqw 6.5cqw 4cqw; display: flex; flex-direction: column; align-items: center; text-align: center; }
    .lc-title { font-family: 'Merriweather', serif; font-weight: 900; font-size: 8.4cqw; letter-spacing: -.02em; line-height: 1.1; margin-top: 3cqw; }
    .lc-enjoy { font-size: 2.55cqw; line-height: 1.5; color: #6b4a3a; margin-top: 1.6cqw; max-width: 80cqw; }
    .lc-enjoy b { color: #7A0F1F; }
    .lc-fields { width: 100%; margin-top: auto; margin-bottom: auto; padding-top: 3cqw; display: grid; gap: 2.6cqw; }
    .lc-field { display: flex; align-items: flex-end; gap: 2.4cqw; font-family: 'Merriweather', serif; font-size: 4.3cqw; font-weight: 700; letter-spacing: .02em; text-align: left; }
    .lc-field span { width: 23cqw; flex: none; }
    .lc-field i { flex: 1; border-bottom: .5cqw solid #7A0F1F; height: 3.4cqw; opacity: .85; }
    .lc-find { font-size: 2.1cqw; color: #7A0F1F; }

    /* ---------- Teks samping kartu ---------- */
    .lc-teaser { display: grid; gap: 1rem; justify-items: start; }
    @media (max-width: 767px) { .lc-teaser { justify-items: center; text-align: center; } }
    .lc-chip { display: flex; align-items: center; gap: 1rem; background: #fff; border: 1px solid #E6DACE; border-radius: 16px; padding: .9rem 1.1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, .04); width: 100%; max-width: 30rem; text-align: left; }
    .lc-chip div { color: #2C1E16; font-size: .95rem; line-height: 1.4; }
    .lc-badge { flex: none; width: 3.1rem; height: 3.1rem; border-radius: 50%; background: #7A0F1F; color: #FDF8F0; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 700; font-size: 1.15rem; line-height: 1; }
    .lc-badge small { font-size: .5rem; font-weight: 500; letter-spacing: .05em; margin-top: 2px; text-transform: uppercase; }
    .lc-badge-gold { background: #D4AF37; color: #2C1E16; }
    .lc-more { display: inline-flex; align-items: center; gap: .5rem; margin-top: .5rem; background: #7A0F1F; color: #fff; padding: .8rem 1.6rem; border-radius: 999px; border: 0; font-weight: 600; font-size: .95rem; cursor: pointer; font-family: 'Poppins', sans-serif; }
    .lc-more:hover { background: #5a0b16; }
    .lc-hint { font-size: .8rem; color: #8B6E5A; }

    /* ---------- Jendela detail (kartu membesar) ---------- */
    .lc-overlay { position: fixed; inset: 0; z-index: 100; }
    .lc-overlay[hidden] { display: none; }
    .lc-backdrop { position: absolute; inset: 0; background: rgba(32, 10, 14, .84); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
    .lc-modal { position: absolute; inset: 0; overflow-y: auto; overscroll-behavior: contain; display: flex; padding: 4.5rem 1rem 2rem; }
    .lc-stage { margin: auto; width: 100%; max-width: 1040px; display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); align-items: center; }
    @media (min-width: 1024px) { .lc-modal { padding-top: 2rem; } .lc-stage { grid-template-columns: minmax(0, 540px) minmax(0, 1fr); gap: 2.5rem; } }
    .lc-slot { width: 100%; max-width: 540px; margin-inline: auto; }
    .lc-card-big { cursor: pointer; }
    .lc-flip-hint { text-align: center; color: rgba(253, 248, 240, .75); font-size: .8rem; margin-top: 1rem; font-family: 'Poppins', sans-serif; }
    .lc-close { position: fixed; top: 14px; right: 14px; z-index: 3; width: 46px; height: 46px; border-radius: 50%; border: 0; background: #FDF8F0; color: #7A0F1F; font-size: 28px; line-height: 1; cursor: pointer; box-shadow: 0 6px 18px rgba(0, 0, 0, .35); transition: transform .2s; }
    .lc-close:hover { transform: rotate(90deg) scale(1.05); }
    html.lc-lock { overflow: hidden; }

    .lc-details { background: #FDF8F0; border-radius: 22px; padding: 1.5rem; box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .55); color: #2C1E16; font-family: 'Poppins', sans-serif; }
    .lc-d-title { font-family: 'Merriweather', serif; font-weight: 900; font-size: 1.6rem; color: #7A0F1F; }
    .lc-d-sub { color: #8B6E5A; font-size: .9rem; margin: .15rem 0 1rem; }
    .lc-block { border-top: 1px solid #E6DACE; padding: 1rem 0; }
    .lc-block-title { font-weight: 700; color: #7A0F1F; font-size: .85rem; letter-spacing: .04em; text-transform: uppercase; margin-bottom: .5rem; }
    .lc-block-text { font-size: .92rem; line-height: 1.6; color: #2C1E16; }
    .lc-block-text b { color: #7A0F1F; }
    .lc-block-text small { color: #8B6E5A; font-size: .85rem; }
    .lc-reward { display: flex; align-items: center; gap: .9rem; margin-top: .6rem; font-size: .92rem; line-height: 1.45; }
    .lc-reward b { color: #7A0F1F; }
    .lc-note { border-top: 1px solid #E6DACE; padding-top: .9rem; font-size: .75rem; font-style: italic; color: #8B6E5A; }

    @media (prefers-reduced-motion: reduce) {
        .lc-float { animation: none; }
        .lc-card, .lc-close { transition: none; }
    }
</style>
@endverbatim

<section id="lc-section" class="lc-section">
    <div class="lc-inner">
        <div class="lc-head">
            <h2>{{ __('messages.loyalty_title') }}</h2>
            <p>{{ __('messages.loyalty_subtitle') }}</p>
        </div>

        <div class="lc-grid">
            <!-- Kartu kecil di halaman -->
            <div class="lc-float" role="button" tabindex="0" aria-haspopup="dialog" aria-label="{{ __('messages.loyalty_card_label') }}">
                <div class="lc-scale">
                    <div class="lc-card">
                        @include('partials._loyalty-card-faces')
                    </div>
                </div>
            </div>

            <!-- Ringkasan + tombol -->
            <div class="lc-teaser">
                <div class="lc-chip">
                    <span class="lc-badge">5<small>{{ __('messages.loyalty_stamp_unit') }}</small></span>
                    <div>{!! __('messages.loyalty_r5') !!}</div>
                </div>
                <div class="lc-chip">
                    <span class="lc-badge lc-badge-gold">10<small>{{ __('messages.loyalty_stamp_unit') }}</small></span>
                    <div>{!! __('messages.loyalty_r10') !!}</div>
                </div>
                <button type="button" id="lc-open-btn" class="btn-maroon lc-more" aria-haspopup="dialog">
                    {{ __('messages.loyalty_more') }} <span aria-hidden="true">&rarr;</span>
                </button>
                <div class="lc-hint">{{ __('messages.loyalty_tap_hint') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Jendela detail (dipindah ke <body> oleh script di bawah) -->
<div id="lc-overlay" class="lc-overlay" hidden role="dialog" aria-modal="true" aria-labelledby="lc-detail-title">
    <div class="lc-backdrop"></div>
    <button type="button" class="lc-close" aria-label="{{ __('messages.loyalty_close') }}">&times;</button>

    <div class="lc-modal">
        <div class="lc-stage">
            <div>
                <div class="lc-scale">
                    <div class="lc-card lc-card-big" role="button" tabindex="0">
                        @include('partials._loyalty-card-faces')
                    </div>
                </div>
                <div class="lc-flip-hint">{{ __('messages.loyalty_flip_hint') }}</div>
            </div>

            <div class="lc-details">
                <div class="lc-item">
                    <div class="lc-d-title" id="lc-detail-title" role="heading" aria-level="2">{{ __('messages.loyalty_title') }}</div>
                    <div class="lc-d-sub">{{ __('messages.loyalty_subtitle') }}</div>
                </div>

                <div class="lc-item lc-block">
                    <div class="lc-block-title">🎯 {{ __('messages.loyalty_mission_title') }}</div>
                    <div class="lc-block-text">{!! __('messages.loyalty_mission_text') !!}</div>
                </div>

                <div class="lc-item lc-block">
                    <div class="lc-block-title">🎁 {{ __('messages.loyalty_reward_title') }}</div>
                    <div class="lc-reward">
                        <span class="lc-badge">5<small>{{ __('messages.loyalty_stamp_unit') }}</small></span>
                        <div>{!! __('messages.loyalty_r5') !!}</div>
                    </div>
                    <div class="lc-reward">
                        <span class="lc-badge lc-badge-gold">10<small>{{ __('messages.loyalty_stamp_unit') }}</small></span>
                        <div>{!! __('messages.loyalty_r10') !!}</div>
                    </div>
                </div>

                <div class="lc-item lc-block">
                    <div class="lc-block-title">📍 {{ __('messages.loyalty_location_title') }}</div>
                    <div class="lc-block-text">
                        <b>{{ __('messages.loyalty_location_text') }}</b><br>
                        <small>{{ __('messages.loyalty_location_note') }}</small>
                    </div>
                </div>

                <div class="lc-item lc-block">
                    <div class="lc-block-title">📱 {{ __('messages.loyalty_social_title') }}</div>
                    <div class="lc-block-text">{!! __('messages.loyalty_social_text') !!}: <b>{{ '@tabletales.kdr' }}</b></div>
                </div>

                <div class="lc-item lc-note">{!! __('messages.loyalty_terms') !!}</div>
            </div>
        </div>
    </div>
</div>

@verbatim
<script>
(function () {
    var section = document.getElementById('lc-section');
    var overlay = document.getElementById('lc-overlay');
    if (!section || !overlay) return;

    // Pindahkan jendela ke <body> supaya tidak terpengaruh transform/overflow dari bagian halaman lain
    document.body.appendChild(overlay);

    var trigger  = section.querySelector('.lc-float');
    var moreBtn  = section.querySelector('#lc-open-btn');
    var inlineScale = trigger.querySelector('.lc-scale');
    var bigCard  = overlay.querySelector('.lc-card-big');
    var backdrop = overlay.querySelector('.lc-backdrop');
    var modal    = overlay.querySelector('.lc-modal');
    var closeBtn = overlay.querySelector('.lc-close');
    var items    = Array.prototype.slice.call(overlay.querySelectorAll('.lc-item'));
    var panel    = overlay.querySelector('.lc-details');
    var reduce   = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var canAnimate = typeof bigCard.animate === 'function' && !reduce;

    var SPIN = 1500;            // durasi animasi buka (ms)
    var isOpen = false, busy = false, flipped = true, anims = [], lastFocus = null;

    // Atur posisi putaran tanpa memicu transisi CSS
    function setAngle(deg) {
        bigCard.style.transition = 'none';
        bigCard.style.transform = 'rotateY(' + deg + 'deg)';
        void bigCard.offsetWidth;
        bigCard.style.transition = '';
    }
    function offsetTo(from, to) {
        return {
            dx: (from.left + from.width / 2) - (to.left + to.width / 2),
            dy: (from.top + from.height / 2) - (to.top + to.height / 2),
            s: from.width / to.width
        };
    }
    function clearAnims() { anims.forEach(function (a) { a.cancel(); }); anims = []; }

    function openCard() {
        if (isOpen || busy) return;
        isOpen = true; busy = true;
        lastFocus = document.activeElement;
        document.documentElement.classList.add('lc-lock');
        overlay.hidden = false;
        modal.scrollTop = 0;
        bigCard.style.transform = '';

        var from = inlineScale.getBoundingClientRect();
        var to = bigCard.getBoundingClientRect();
        trigger.style.visibility = 'hidden';
        closeBtn.focus({ preventScroll: true });

        if (!canAnimate) { setAngle(180); flipped = true; busy = false; return; }

        var o = offsetTo(from, to);
        var base = 'translate(' + o.dx + 'px,' + o.dy + 'px) scale(' + o.s + ')';

        // 1) berputar di tempat, 2) terbang ke tengah sambil membesar dan berhenti di sisi belakang
        var card = bigCard.animate([
            { transform: base + ' rotateY(0deg)', offset: 0, easing: 'ease-in-out' },
            { transform: base + ' rotateY(360deg)', offset: 0.42, easing: 'cubic-bezier(.2,.8,.2,1)' },
            { transform: 'translate(0px,0px) scale(1) rotateY(540deg)', offset: 1 }
        ], { duration: SPIN, fill: 'forwards' });

        var bd = backdrop.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 450, fill: 'forwards' });
        // kotak detail ikut muncul (supaya tidak ada panel kosong sebelum isinya tampil)
        var pn = panel.animate(
            [{ opacity: 0, transform: 'translateY(24px) scale(.98)' }, { opacity: 1, transform: 'none' }],
            { duration: 500, delay: SPIN * 0.6, easing: 'ease-out', fill: 'both' });
        var list = items.map(function (el, i) {
            return el.animate(
                [{ opacity: 0, transform: 'translateY(18px)' }, { opacity: 1, transform: 'none' }],
                { duration: 520, delay: SPIN * 0.7 + i * 90, easing: 'ease-out', fill: 'both' });
        });
        anims = [bd, pn].concat(list);

        card.onfinish = function () { setAngle(180); flipped = true; card.cancel(); busy = false; };
        anims.push(card);
    }

    function finishClose() {
        clearAnims();
        overlay.hidden = true;
        bigCard.style.transform = '';
        trigger.style.visibility = '';
        document.documentElement.classList.remove('lc-lock');
        isOpen = false; busy = false;
        if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    }

    function closeCard() {
        if (!isOpen || busy) return;
        busy = true;
        if (!canAnimate) { finishClose(); return; }

        var from = bigCard.getBoundingClientRect();
        var to = inlineScale.getBoundingClientRect();
        var o = offsetTo(to, from);
        clearAnims();

        var a0 = flipped ? 180 : 0, a1 = flipped ? 360 : 0;
        var card = bigCard.animate([
            { transform: 'translate(0px,0px) scale(1) rotateY(' + a0 + 'deg)' },
            { transform: 'translate(' + o.dx + 'px,' + o.dy + 'px) scale(' + o.s + ') rotateY(' + a1 + 'deg)' }
        ], { duration: 750, easing: 'cubic-bezier(.5,0,.2,1)', fill: 'forwards' });

        var fade = items.concat([panel]).map(function (el) { return el.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 180, fill: 'forwards' }); });
        var bd = backdrop.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 600, delay: 150, fill: 'forwards' });
        anims = fade.concat([bd, card]);
        card.onfinish = finishClose;
    }

    // Balik kartu (depan <-> belakang) saat kartu besar diketuk
    function flipCard() {
        if (!isOpen || busy) return;
        flipped = !flipped;
        bigCard.style.transform = 'rotateY(' + (flipped ? 180 : 0) + 'deg)';
    }

    function onKey(handler) {
        return function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); handler(); } };
    }

    trigger.addEventListener('click', openCard);
    trigger.addEventListener('keydown', onKey(openCard));
    moreBtn.addEventListener('click', openCard);
    closeBtn.addEventListener('click', closeCard);
    bigCard.addEventListener('click', flipCard);
    bigCard.addEventListener('keydown', onKey(flipCard));
    modal.addEventListener('click', function (e) {
        if (!e.target.closest('.lc-details, .lc-card-big')) closeCard();   // klik area kosong = tutup
    });

    document.addEventListener('keydown', function (e) {
        if (!isOpen) return;
        if (e.key === 'Escape') { closeCard(); return; }
        if (e.key === 'Tab') {                                              // fokus tetap di dalam jendela
            var f = [closeBtn, bigCard];
            var i = f.indexOf(document.activeElement);
            e.preventDefault();
            f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
        }
    });
})();
</script>
@endverbatim