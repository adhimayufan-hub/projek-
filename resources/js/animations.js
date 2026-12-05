// Animasi halaman publik Table Tales.
// Hanya aktif kalau <body> punya class "tt-site" (lihat layouts/app.blade.php).

// HARUS sama dengan daftar elemen di app.css (bagian "Muncul saat di-scroll")
const REVEAL = 'h1, h2, p, [class*="rounded-2xl"], a[class*="rounded-full"]';

export function initAnimations() {
    if (!document.body.classList.contains('tt-site')) return;

    clearTimeout(window.__ttReveal); // JS berhasil dimuat, batalkan fallback
    const main = document.querySelector('main');

    initNavbar();
    if (main) {
        window.ttReveal = revealWithin;
        revealWithin(main);
        initFormLoading(main);
        if (!reduceMotion && location.pathname === '/') initHeroDecor(main);
    }
}

/* Navbar mengecil + bayangan saat scroll, progress bar, dan menu aktif */
function initNavbar() {
    const nav = document.getElementById('navbar');

    const bar = document.createElement('div');
    bar.id = 'scroll-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    const onScroll = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.transform = `scaleX(${max > 0 ? Math.min(window.scrollY / max, 1) : 0})`;
        if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const current = location.pathname.replace(/\/$/, '') || '/';
    document.querySelectorAll('.nav-link').forEach((a) => {
        const path = new URL(a.href).pathname.replace(/\/$/, '') || '/';
        const active = path === '/' ? current === '/' : current === path || current.startsWith(path + '/');
        a.classList.toggle('is-active', active);
    });
}

/* Elemen muncul satu per satu (stagger) saat masuk layar */
let observer = null;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function getObserver() {
    if (observer) return observer;
    observer = new IntersectionObserver((entries) => {
        let i = 0;
        entries.filter((e) => e.isIntersecting).forEach((e) => {
            e.target.style.animationDelay = Math.min(i * 90, 540) + 'ms';
            e.target.classList.add('reveal-in');
            observer.unobserve(e.target);
            i++;
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    return observer;
}

// Dipakai juga oleh pencarian live (window.ttReveal) untuk kartu hasil fetch
export function revealWithin(root) {
    const all = [...root.querySelectorAll(REVEAL)];
    // elemen di dalam elemen lain yang sudah dianimasikan tidak perlu dianimasikan lagi
    const targets = all.filter((el) => !el.parentElement.closest(REVEAL));
    all.filter((el) => !targets.includes(el)).forEach((el) => el.classList.add('reveal-skip'));

    if (reduceMotion || !('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('reveal-skip'));
        return;
    }
    targets.forEach((el) => getObserver().observe(el));
}

/* Tombol submit: spinner + cegah klik ganda */
function initFormLoading(main) {
    const label = document.documentElement.lang.startsWith('en') ? 'Processing...' : 'Memproses...';
    const busy = [];

    main.querySelectorAll('form').forEach((form) => {
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;

        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            busy.push({ btn, html: btn.innerHTML });
            btn.innerHTML = '<span class="tt-spinner"></span>' + label;
            setTimeout(() => { btn.disabled = true; }, 0); // setelah submit benar-benar berjalan
        });
    });

    // tombol Back di browser: kembalikan tombol seperti semula
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        busy.splice(0).forEach(({ btn, html }) => { btn.disabled = false; btn.innerHTML = html; });
    });
}

/* Ikon dadu, catur, dll. yang melayang pelan di hero beranda */
function initHeroDecor(main) {
    const hero = main.querySelector(':scope > section');
    if (!hero) return;
    hero.classList.add('hero-deco');

    [['🎲', '4%', '14%', 0], ['♟️', '50%', '6%', 1.4], ['🀄', '93%', '76%', .7], ['🃏', '47%', '82%', 2.1]]
        .forEach(([icon, left, top, delay]) => {
            const s = document.createElement('span');
            s.className = 'deco-float';
            s.textContent = icon;
            s.setAttribute('aria-hidden', 'true');
            s.style.cssText = `left:${left};top:${top};animation-delay:${delay}s`;
            hero.appendChild(s);
        });
}