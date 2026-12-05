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
fitur-reservasi
            <style>
        /* ... (kode style sebelumnya biarkan saja) ... */

        /* 1. Animasi Fade In Up (Muncul dari bawah) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        /* 2. Animasi Hover untuk Kartu Game */
        .game-card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .game-card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* 3. Efek Tombol (Sudah ada sebelumnya, kita perhalus) */
        .btn-maroon { 
            background-color: #7A0F1F; 
            color: white; 
            transition: all 0.3s ease; 
            position: relative;
            overflow: hidden;
        }
        .btn-maroon:hover { 
            background-color: #5a0b16; 
            transform: translateY(-3px); 
            box-shadow: 0 10px 15px -3px rgba(122, 15, 31, 0.4);
        }

=======
        /* Animasi & efek tombol ada di resources/css/app.css */
 main
        body { font-family: 'Poppins', sans-serif; background-color: #FDF8F0; color: #2C1E16; }
        h1, h2, h3, h4 { font-family: 'Merriweather', serif; color: #7A0F1F; }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen tt-site">

    <!-- ================= NAVBAR ================= -->
    <nav id="navbar" class="bg-white shadow-sm sticky top-0 z-50 py-3">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/Red Logo.png') }}" alt="Table Tales Logo" class="h-14 md:h-16 w-auto">
            </a>
            
            <!-- Menu Desktop (Tengah) -->
            <div class="hidden md:flex gap-8 font-medium text-sm text-[#2C1E16]">
                <a href="/" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.home') }}</a>
                <a href="/katalog" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.catalog') }}</a>
                <a href="/reservasi" class="nav-link hover:text-[#7A0F1F]">{{ __('messages.reservation') }}</a>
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
 fitur-reservasi
                <a href="/reservasi" class="btn-maroon px-6 py-2 rounded-full font-semibold text-sm">
=======
                <a href="/reservasi" class="btn-maroon btn-pulse px-6 py-2 rounded-full font-semibold text-sm">
 main
                    {{ __('messages.book_now') }}
                </a>
            </div>

            <!-- Tombol Hamburger (Hanya Muncul di Mobile) -->
 fitur-reservasi
            <button id="mobile-menu-btn" class="md:hidden text-[#7A0F1F] focus:outline-none">
=======
            <button id="mobile-menu-btn" class="md:hidden text-[#7A0F1F] focus:outline-none" aria-label="Menu" aria-expanded="false">
main
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path class="icon-menu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path class="icon-close" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"></path>
                </svg>
            </button>
        </div>

        <!-- Menu Dropdown Mobile (Tersembunyi secara default) -->
        fitur-reservasi
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-4 space-y-1">
=======
        <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-4 space-y-1">
 main
            <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.home') }}</a>
            <a href="/katalog" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.catalog') }}</a>
            <a href="/reservasi" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-[#7A0F1F] hover:bg-gray-50">{{ __('messages.reservation') }}</a>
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
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-8">
            
            <!-- Kolom 1: Brand -->
            <div class="md:col-span-1">
                <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales Logo" class="h-16 w-auto mb-4">
                <p class="text-sm text-gray-400">Board Game and Mahjong Cafe Kediri. Tempat nongkrong asik dengan koleksi game lengkap.</p>
            </div>

            <!-- Kolom 2: Navigasi Cepat (BARU) -->
            <div>
                <h4 class="text-white font-bold mb-4">Navigasi Cepat</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-[#D4AF37]">{{ __('messages.home') }}</a></li>
                    <li><a href="/katalog" class="hover:text-[#D4AF37]">{{ __('messages.catalog') }}</a></li>
                    <li><a href="/reservasi" class="hover:text-[#D4AF37]">{{ __('messages.reservation') }}</a></li>
                    <li><a href="/cek-status" class="hover:text-[#D4AF37]">{{ __('messages.check_status') }}</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Lokasi -->
            <div>
                <h4 class="text-white font-bold mb-4">Kontak & Lokasi</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>📍 Kediri, Jawa Timur</li>
                    <li>📞 +62 812-3456-7890</li>
                    <li>✉️ hello@tabletales.kdr</li>
                </ul>
            </div>

            <!-- Kolom 4: Jam Operasional -->
            <div>
                <h4 class="text-white font-bold mb-4">Jam Operasional</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>Senin - Kamis: 10.00 - 22.00 WIB</li>
                    <li>Jumat - Minggu: 10.00 - 00.00 WIB</li>
                </ul>
            </div>
        </div>
        
        <div class="text-center text-xs mt-12 pt-8 border-t border-gray-700 text-gray-500">
            &copy; 2026 Table Tales. All rights reserved.
        </div>
    </footer>

 fitur-reservasi
    <!-- Script untuk Toggle Menu Mobile -->
=======
    <!-- Script untuk Toggle Menu Mobile (slide halus lewat class is-open) -->
 main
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