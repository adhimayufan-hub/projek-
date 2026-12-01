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
<body class="antialiased flex h-screen overflow-hidden">

    <!-- Sidebar Admin -->
    <aside class="w-64 bg-[#7A0F1F] text-white flex flex-col">
        <!-- Logo di Sidebar -->
        <div class="h-20 flex items-center justify-center border-b border-[#5a0b16] px-4">
            <!-- Gunakan logo cream/putih agar terlihat di background maroon -->
            <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales Logo" class="h-20 w-auto">
        </div>
        
        <!-- Menu Navigasi -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#5a0b16]' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.reservasi.riwayat') }}" class="block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.reservasi.riwayat') ? 'bg-[#5a0b16]' : '' }}">
                Riwayat Reservasi
            </a>
            <a href="{{ route('admin.games.index') }}" class="block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.games.*') ? 'bg-[#5a0b16]' : '' }}">
                Kelola Game
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="block px-4 py-3 rounded-lg hover:bg-[#5a0b16] transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#5a0b16]' : '' }}">
                Kelola Kategori
            </a>
        </nav>
        
        <!-- Tombol Logout -->
        <div class="p-4 border-t border-[#5a0b16]">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:text-white transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 overflow-y-auto">
        <!-- Topbar -->
        <header class="bg-white shadow-sm h-20 flex items-center justify-between px-8 sticky top-0 z-10">
            <h2 class="text-xl font-bold text-gray-800">Panel Admin Table Tales</h2>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                <!-- Avatar Inisial -->
                <div class="w-10 h-10 bg-[#F7F0DC] text-[#7A0F1F] rounded-full flex items-center justify-center font-bold border border-[#E6DACE]">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Isi Halaman -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</body>
</html>