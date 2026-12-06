<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Tales Kediri - Board Game & Mahjong Cafe</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // Penanda untuk animasi scroll: kalau JS gagal dimuat dalam 3 detik, semua konten tetap ditampilkan
        document.documentElement.classList.add('js');
        window.__ttReveal = setTimeout(function () { document.documentElement.classList.add('reveal-fallback'); }, 3000);
    </script>
    <style>
        /* Animasi & efek tombol ada di resources/css/app.css */
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; background-color: #FDF8F0; color: #2C1E16; }
        h1, h2, h3, h4 { font-family: 'Merriweather', serif; color: #7A0F1F; }

        /* Jaga ukuran logo navbar tetap jelas saat di-scroll */
        #navbar a[href="/"] img {
            height: 4rem !important;
            min-height: 3.5rem !important;
            width: auto;
            object-fit: contain;
        }
        @media (min-width: 768px) {
            #navbar a[href="/"] img {
                height: 5rem !important;
                min-height: 4rem !important;
            }
        }

        /* Jangan tampilkan garis bawah pada Loyalty Card kecuali saat di-hover */
        .nav-link[href="/#loyalty-card"]::after {
            width: 0 !important;
            left: 50% !important;
        }
        .nav-link[href="/#loyalty-card"]:hover::after {
            width: 100% !important;
            left: 0 !important;
        }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen tt-site">

    <!-- ================= NAVBAR ================= -->
    <nav id="navbar" class="bg-white shadow-sm sticky top-0 z-50 py-3">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/Red Logo.png') }}" alt="Table Tales Logo" class="h-16 md:h-20 w-auto object-contain">
            </a>
            
            <!-- Menu Desktop (Tengah) -->
            <div class="hidden md:flex gap-8 font-medium text-sm text-[#2C1E16]">
                <a href="/" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.home') }}</a>
                <a href="/katalog" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.catalog') }}</a>
                <a href="/#loyalty-card" class="nav-link hover:text-[#7A0F1F]">Loyalty Card</a>
                <a href="/cek-status" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.check_status') }}</a>
            </div>

            <!-- Bagian Kanan: Bahasa & Tombol (Desktop) -->
            <div class="hidden md:flex items-center gap-6">
                <!-- Bahasa -->
                <div class="flex items-center gap-1 text-sm font-semibold">
                    <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'text-[#7A0F1F] underline' : 'text-gray-500 hover:text-[#7A0F1F]' }}">ID</a>
                    <span class="text-gray-400">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-[#7A0F1F] underline' : 'text-gray-500 hover:text-[#7A0F1F]' }}">EN</a>
                </div>
                
                <!-- HANYA SATU TOMBOL RESERVASI -->
                <a href="/reservasi" class="btn-maroon btn-pulse px-6 py-2 rounded-full font-semibold text-sm">
                    {{ __('messages.book_now') }}
                </a>
            </div>

            <!-- Tombol Hamburger (Hanya Muncul di Mobile) -->
            <button id="mobile-menu-btn" class="md:hidden text-[#7A0F1F] focus:outline-none" aria-label="Menu" aria-expanded="false">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path class="icon-menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path class="icon-close" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"></path>
                </svg>
            </button>
        </div>

        <!-- Menu Dropdown Mobile (Tersembunyi secara default) -->
        <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-4 space-y-1">
            <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.home') }}</a>
            <a href="/katalog" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.catalog') }}</a>
            <a href="/#loyalty-card" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">Loyalty Card</a>
            <a href="/cek-status" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.check_status') }}</a>
            
            <div class="pt-4 border-t border-gray-100 mt-2 flex justify-between items-center px-3">
                <div class="flex gap-2 text-sm font-semibold">
                    <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'text-[#7A0F1F]' : 'text-gray-500' }}">ID</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'text-[#7A0F1F]' : 'text-gray-500' }}">EN</a>
                </div>
                <a href="/reservasi" class="btn-maroon px-4 py-2 rounded-full font-semibold text-xs">
                    {{ __('messages.book_now') }}
                </a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-[#2C1E16] text-gray-300 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-5 gap-8">

            <!-- Kolom 1: Brand -->
            <div class="md:col-span-1">
                <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales Logo" class="h-16 w-auto mb-4">
                <p class="text-sm text-gray-400">{{ __('messages.footer_desc') }}</p>
            </div>

            <!-- Kolom 2: Navigasi Cepat -->
            <div>
                <h4 class="text-white font-bold mb-4">{{ __('messages.footer_quick_nav') }}</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-[#D4AF37]">{{ __('messages.home') }}</a></li>
                    <li><a href="/katalog" class="hover:text-[#D4AF37]">{{ __('messages.catalog') }}</a></li>
                    <li><a href="/#loyalty-card" class="hover:text-[#D4AF37]">Loyalty Card</a></li>
                    <li><a href="/cek-status" class="hover:text-[#D4AF37]">{{ __('messages.check_status') }}</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Lokasi -->
            <div>
                <h4 class="text-white font-bold mb-4">{{ __('messages.footer_contact') }}</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>📍 {{ __('messages.footer_city') }}</li>
                    <li>
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Table Tales, saya ingin bertanya tentang reservasi.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="hover:text-[#D4AF37] transition">
                            📞 +62 812-3456-7890
                        </a>
                    </li>
                    <li>
                        <a href="mailto:hello@tabletales.kdr" class="hover:text-[#D4AF37] transition">
                            ✉️ hello@tabletales.kdr
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Sosial Media -->
            <div>
                <h4 class="text-white font-bold mb-4">{{ __('messages.footer_social') }}</h4>
                <ul class="space-y-2.5 text-sm text-gray-400">
                    <li>
                        <a href="https://www.instagram.com/tabletales.kdr/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram Table Tales"
                           class="inline-flex items-center gap-2 hover:text-[#D4AF37] transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5Zm4.25 3.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5Zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5Zm5.5-2.125a1.125 1.125 0 1 1 0 2.25 1.125 1.125 0 0 1 0-2.25Z"/>
                            </svg>
                            <span>Instagram</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.tiktok.com/@tabletales.kdr"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok Table Tales"
                           class="inline-flex items-center gap-2 hover:text-[#D4AF37] transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                            <span>TikTok</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 5: Jam Operasional -->
            <div>
                <h4 class="text-white font-bold mb-4">{{ __('messages.footer_hours') }}</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>{{ __('messages.footer_hours_weekday') }}</li>
                    <li>{{ __('messages.footer_hours_weekend') }}</li>
                </ul>
            </div>
        </div>

        <div class="text-center text-xs mt-12 pt-8 border-t border-gray-700 text-gray-500">
            &copy; 2026 Table Tales. {{ __('messages.footer_rights') }}
        </div>
    </footer>
    
    <!-- Script untuk Toggle Menu Mobile (slide halus lewat class is-open) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');

            btn.addEventListener('click', function() {
                const open = menu.classList.toggle('is-open');
                btn.classList.toggle('is-open', open);
                btn.setAttribute('aria-expanded', open);
            });
        });
    </script>

</body>
</html>