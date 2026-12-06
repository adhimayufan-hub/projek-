<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Table Tales</title>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FDF8F0; }
        h1, h2, h3, h4 { font-family: 'Merriweather', serif; color: #7A0F1F; }
    </style>
</head>
<body class="antialiased h-screen flex">

    <!-- KIRI: Form Login -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 bg-[#FDF8F0]">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="mb-8 text-center">
                <img src="{{ asset('images/Red Logo.png') }}" alt="Table Tales Logo" class="h-24 mx-auto mb-5">
                <h2 class="text-2xl font-bold text-[#7A0F1F]">Selamat Datang Kembali</h2>
                <p class="text-sm text-gray-500 mt-2">Silakan login untuk mengakses panel admin.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A0F1F] focus:ring-1 focus:ring-[#7A0F1F] transition">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A0F1F] focus:ring-1 focus:ring-[#7A0F1F] transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#7A0F1F] shadow-sm focus:ring-[#7A0F1F]" name="remember">
                        <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#7A0F1F] hover:underline" href="{{ route('password.request') }}">
                            Lupa Sandi?
                        </a>
                    @endif
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="w-full bg-[#7A0F1F] hover:bg-[#5a0b16] text-white font-bold py-3 rounded-lg transition duration-300 shadow-md">
                    MASUK KE SISTEM
                </button>
            </form>
            
            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; 2026 Table Tales Board Game Cafe. All rights reserved.
            </div>
        </div>
    </div>

    <!-- KANAN: Gambar/Ilustrasi (Sembunyi di HP) -->
    <div class="hidden md:block md:w-1/2 relative bg-[#7A0F1F]">
        <!-- Gambar Background (Bisa diganti dengan foto asli Table Tales nanti) -->
        <img src="https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
             alt="Table Tales Cafe" 
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        
        <!-- Overlay Teks -->
        <div class="absolute inset-0 flex flex-col items-center justify-center p-12 text-center text-white z-10">
            <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales" class="h-24 mb-6 drop-shadow-lg">
            <h1 class="text-3xl font-bold font-playfair mb-4 text-[#F7F0DC] drop-shadow-md">Panel Admin Table Tales</h1>
            <p class="text-gray-200 max-w-md text-sm leading-relaxed">
                Kelola reservasi, katalog game, dan kategori dengan mudah. Pastikan setiap pelanggan mendapatkan pengalaman bermain terbaik.
            </p>
        </div>
    </div>
@include('partials.admin-transition', ['mode' => 'login'])
</body>
</html>