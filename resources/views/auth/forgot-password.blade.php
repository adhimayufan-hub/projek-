<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - Table Tales</title>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FDF8F0; }
        h1, h2, h3, h4 { font-family: 'Merriweather', serif; color: #7A0F1F; }
    </style>
</head>
<body class="antialiased h-screen flex">

    <!-- KIRI: Form Lupa Sandi -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 bg-[#FDF8F0]">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="mb-8 text-center">
                <img src="{{ asset('images/Red Logo.png') }}" alt="Table Tales Logo" class="h-24 mx-auto mb-4">
                <h2 class="text-2xl font-bold text-[#7A0F1F]">Lupa Kata Sandi?</h2>
                <p class="text-sm text-gray-500 mt-2">
                    Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mereset kata sandi.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A0F1F] focus:ring-1 focus:ring-[#7A0F1F] transition"
                        placeholder="admin@tabletales.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Kirim -->
                <button type="submit" class="w-full bg-[#7A0F1F] hover:bg-[#5a0b16] text-white font-bold py-3 rounded-lg transition duration-300 shadow-md flex justify-center items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Kirim Tautan Reset
                </button>
            </form>

            <!-- Tombol Kembali ke Login -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-[#7A0F1F] hover:underline font-semibold flex items-center justify-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Halaman Login
                </a>
            </div>
            
            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; 2026 Table Tales Board Game Cafe. All rights reserved.
            </div>
        </div>
    </div>

    <!-- KANAN: Gambar/Ilustrasi (Sembunyi di HP) -->
    <div class="hidden md:block md:w-1/2 relative bg-[#7A0F1F]">
        <!-- Gambar Background -->
        <img src="https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
             alt="Table Tales Cafe" 
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        
        <!-- Overlay Teks -->
        <div class="absolute inset-0 flex flex-col items-center justify-center p-12 text-center text-white z-10">
            <img src="{{ asset('images/Cream Logo.png') }}" alt="Table Tales" class="h-24 mb-6 drop-shadow-lg">
            <h1 class="text-3xl font-bold font-playfair mb-4 text-[#F7F0DC] drop-shadow-md">Pulihkan Akses Anda</h1>
            <p class="text-gray-200 max-w-md text-sm leading-relaxed">
                Jangan khawatir, sistem kami akan membantu Anda mendapatkan kembali akses ke panel admin Table Tales dengan aman.
            </p>
        </div>
    </div>

</body>
</html>