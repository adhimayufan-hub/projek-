@extends('layouts.app')

@section('content')
    <!-- ================= HERO SECTION ================= -->
    <section class="py-20 bg-gradient-to-br from-[#F7F0DC] to-[#f0e6ce]">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-6 text-[#7A0F1F]" style="line-height: 1.35;">
                    {{ __('messages.hero_title') }}
                </h1>
                <p class="text-[#8B6E5A] mb-8 max-w-lg">
                    {{ __('messages.hero_desc') }}
                </p>
                <div class="flex gap-4">
                    <a href="/reservasi" class="btn-maroon px-8 py-3 rounded-full font-semibold">{{ __('messages.book_now') }}</a>
                    <a href="/katalog" class="btn-outline-shine border-2 border-[#7A0F1F] text-[#7A0F1F] hover:bg-[#7A0F1F] hover:text-white px-8 py-3 rounded-full font-semibold transition">{{ __('messages.view_collection') }}</a>
                </div>
            </div>
            <div class="relative h-[400px] rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                
                <img src="{{ asset('images/board-game-cafe.jpg') }}" alt="Board Game Cafe" class="w-full h-full object-cover">
                <div class="absolute bottom-4 left-4 bg-[#7A0F1F]/90 text-white px-4 py-2 rounded-full text-xs font-bold">
                    Board Game & Mahjong Cafe
                </div>
            </div>
        </div>
    </section>

    <!-- ================= KATALOG ================= -->
    <section class="py-16 max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4 text-[#7A0F1F]">{{ __('messages.popular_games') }}</h2>
        <p class="text-[#8B6E5A] mb-10">Beberapa game favorit yang paling sering dimainkan di Table Tales.</p>
        
        <div class="max-w-7xl mx-auto px-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-8 items-start animate-fade-in-up">
            <!-- Card 1 -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover">                <div class="h-48 bg-gray-200 relative">
                    <img src="{{ asset('images/catan.jpg') }}" alt="Catan" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 bg-[#7A0F1F] text-white px-2 py-1 rounded text-xs font-bold">Strategy</span>
                </div>
                <div class="p-5 text-left">
                    <h3 class="text-xl font-bold text-[#7A0F1F]">Catan</h3>
                    <p class="text-sm text-[#8B6E5A] mt-1">👥 3-4 Pemain | ⏱ 60 Min</p>
                    <p class="text-sm text-[#8B6E5A] mt-3 leading-relaxed">
                        Bangun jalan dan permukiman, tukar sumber daya, lalu bersaing menguasai pulau. Cocok bagi Anda yang menyukai permainan strategi bersama teman atau keluarga.
                    </p>
                </div>
            </div>
            <!-- Card 2 -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover">                <div class="h-48 bg-gray-200 relative">
                    <img src="{{ asset('images/exploding-kittens.jpg') }}" alt="Exploding Kittens" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 bg-[#7A0F1F] text-white px-2 py-1 rounded text-xs font-bold">Party</span>
                </div>
                <div class="p-5 text-left">
                    <h3 class="text-xl font-bold text-[#7A0F1F]">Exploding Kittens</h3>
                    <p class="text-sm text-[#8B6E5A] mt-1">👥 2-5 Pemain | ⏱ 15 Min</p>
                    <p class="text-sm text-[#8B6E5A] mt-3 leading-relaxed">
                        Permainan kartu yang cepat dan menghibur. Hindari kartu kucing meledak dan jatuhkan lawan Anda. Mudah dipelajari, cocok untuk pemain baru.
                    </p>
                </div>
            </div>
            <!-- Card 3 -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 game-card-hover">                <div class="h-48 bg-gray-200 relative">
                    <img src="{{ asset('images/mahjong-classic.jpg') }}" alt="Mahjong Classic" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 bg-[#7A0F1F] text-white px-2 py-1 rounded text-xs font-bold">Mahjong</span>
                </div>
                <div class="p-5 text-left">
                    <h3 class="text-xl font-bold text-[#7A0F1F]">Mahjong Classic</h3>
                    <p class="text-sm text-[#8B6E5A] mt-1">👥 4 Pemain | ⏱ Bebas</p>
                    <p class="text-sm text-[#8B6E5A] mt-3 leading-relaxed">
                        Permainan ubin tradisional untuk empat pemain. Memadukan strategi dan keberuntungan, nyaman dinikmati bersama teman atau keluarga.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-12">
            <a href="/katalog" class="btn-maroon px-8 py-3 rounded-full font-semibold inline-block">{{ __('messages.view_all') }}</a>
        </div>
    </section>

       @include('partials.loyalty-info')

    <!-- ================= MINI MAP LOKASI ================= -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-[#7A0F1F]">{{ __('messages.our_location') }}</h2>
                <p class="text-[#8B6E5A] mt-2">{{ __('messages.visit_us') }}</p>
            </div>
            
            <div class="rounded-2xl overflow-hidden shadow-lg border-4 border-[#F7F0DC] w-full">
                
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31622.09819017599!2d111.99356977383111!3d-7.814970033952799!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e78570057dca6ff%3A0xecf1572f5bc0786c!2sTable%20Tales!5e0!3m2!1sen!2sid!4v1795736470224!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" 
                    class="w-full h-[400px]" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            
            <div class="text-center mt-6">
                <p class="text-sm text-gray-600 mb-4">Jl. Pattimura No.143, Setono Pande, Kec. Kota, Kota Kediri, Jawa Timur 64129</p>
                <a href="https://maps.app.goo.gl/TY9a5TJyhXoR5NCc9" target="_blank" class="inline-block bg-[#7A0F1F] text-white px-6 py-2 rounded-full font-semibold text-sm hover:bg-[#5a0b16]">{{ __('messages.open_maps') }}</a>
            </div>
        </div>
    </section>
@endsection