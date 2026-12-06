<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Table Tales</title>
    
    <!-- Tambahkan Google Fonts (Sama seperti halaman pelanggan) -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Mengatur Font & Warna Dasar Sesuai Brand Table Tales */
        body { 
            font-family: 'Poppins', sans-serif !important; 
            background-color: #FDF8F0; 
            color: #2C1E16; 
        }
        
        /* Ganti Playfair Display menjadi Merriweather */
        h1, h2, h3, h4 { 
            font-family: 'Merriweather', serif; 
            color: #7A0F1F; 
        }

        /* Memaksa tabel dan teks biasa menggunakan Poppins */
        table, p, span, div, a, label, input, select, textarea {
            font-family: 'Poppins', sans-serif;
        }
    </style>

</head>
<body  class="antialiased flex h-screen overflow-hidden">
    @include('partials.admin-transition', ['mode' => 'enter'])

    <!-- Lapisan Gelap (Backdrop) Sidebar di Layar Kecil -->
    <div id="admin-sidebar-backdrop"
         class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden transition-opacity"
         aria-hidden="true"></div>

    <!-- Sidebar Admin -->
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-[#7A0F1F] text-white flex flex-col transform -translate-x-full lg:static lg:translate-x-0 transition-transform duration-200 ease-in-out shrink-0">
        <!-- Logo di Sidebar -->
        <div class="h-20 flex items-center justify-between lg:justify-center border-b border-[#5a0b16] px-4">
            <!-- Gunakan logo cream/putih agar terlihat di background maroon -->
            <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales Logo" class="h-16 lg:h-20 w-auto">

            <!-- Tombol Tutup Sidebar di HP -->
            <button id="admin-sidebar-close"
                    type="button"
                    aria-label="Tutup menu navigasi"
                    class="lg:hidden p-2 rounded-lg text-white/80 hover:text-white hover:bg-[#5a0b16] transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <!-- Menu Navigasi -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#5a0b16]' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.reservasi.riwayat') }}" class="admin-nav-link block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.reservasi.riwayat') ? 'bg-[#5a0b16]' : '' }}">
                Riwayat Reservasi
            </a>
            <a href="{{ route('admin.games.index') }}" class="admin-nav-link block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.games.*') ? 'bg-[#5a0b16]' : '' }}">
                Kelola Game
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="admin-nav-link block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#5a0b16]' : '' }}">
                Kelola Kategori
            </a>
        </nav>
        
        <!-- Tombol Logout -->
        <div class="p-4 border-t border-[#5a0b16]">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#D4AF37] text-[#2C1E16] font-semibold text-sm hover:bg-[#e6c24f] transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 min-w-0 overflow-y-auto">
        <!-- Topbar -->
        <header class="bg-white shadow-sm h-16 sm:h-20 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <!-- Tombol Hamburger di HP -->
                <button id="admin-sidebar-open"
                        type="button"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="lg:hidden p-2 rounded-lg text-[#7A0F1F] hover:bg-[#FDF8F0] transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h2 class="text-base sm:text-xl font-bold text-gray-800">Panel Admin Table Tales</h2>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                <span class="hidden sm:inline text-sm text-gray-500">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                <!-- Avatar Inisial -->
                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F7F0DC] text-[#7A0F1F] rounded-full flex items-center justify-center font-bold border border-[#E6DACE] shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Isi Halaman -->
        <div class="p-3 sm:p-8">
            @yield('content')
        </div>
    </main>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');
            const navLinks = document.querySelectorAll('.admin-nav-link');

            if (!sidebar || !backdrop || !openBtn) return;

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                openBtn.setAttribute('aria-expanded', 'true');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                openBtn.setAttribute('aria-expanded', 'false');
            }

            openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            navLinks.forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    backdrop.classList.add('hidden');
                    openBtn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

</body>
</html>