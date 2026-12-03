@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16 min-h-screen">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold mb-4">{{ __('messages.check_status_title') }}</h1>
        <p class="text-[#8B6E5A]">{{ __('messages.check_status_desc') }}</p>
    </div>

    <!-- Form Pencarian -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('reservasi.cek.post') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            <div class="flex-grow">
                <label class="block font-medium mb-2 text-sm">{{ __('messages.booking_code') }}</label>
                <input type="text" name="kode_booking" placeholder="{{ __('messages.booking_code_placeholder') }}" 
                    class="w-full px-4 py-3 border border-[#E6DACE] rounded-lg focus:outline-none focus:border-[#6B1D22]"
                    value="{{ request('kode_booking') }}" required>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-[#6B1D22] hover:bg-[#521518] text-white px-8 py-3 rounded-lg font-semibold transition w-full md:w-auto">
                    {{ __('messages.search_reservation') }}
                </button>
            </div>
        </form>

        <!-- Menampilkan pesan sukses (jika baru saja submit form reservasi) -->
        @if(session('success'))
            <div class="mt-6 p-4 bg-green-100 text-green-800 rounded-lg border border-green-200">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Hasil Pencarian -->
    @if(isset($reservasi))
        @if($reservasi)
            <!-- Jika data ditemukan -->
            <div class="bg-white p-8 rounded-2xl shadow-md border border-[#E6DACE]">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-[#6B1D22]">{{ __('messages.detail_reservation') }}</h2>
                    <!-- Badge Status -->
                    <span class="px-4 py-1 rounded-full text-sm font-bold
                        {{ $reservasi->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $reservasi->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $reservasi->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ __('messages.status_' . strtolower($reservasi->status)) }}
                    </span>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-gray-500 mb-1">{{ __('messages.booking_code') }}</p>
                        <p class="font-bold text-lg text-[#6B1D22]">{{ $reservasi->kode_booking }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">{{ __('messages.booker_name') }}</p>
                        <p class="font-semibold">{{ $reservasi->nama }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">{{ __('messages.date_and_time') }}</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($reservasi->tanggal)->locale(app()->getLocale())->translatedFormat('l, d F Y') }} | {{ $reservasi->jam_mulai }} WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">{{ __('messages.visit_type') }}</p>
                        <p class="font-semibold">{{ $reservasi->jenis_kunjungan === 'Nongkrong' ? __('messages.visit_hangout') : $reservasi->jenis_kunjungan }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">{{ __('messages.num_people') }}</p>
                        <p class="font-semibold">{{ __('messages.people_count', ['count' => $reservasi->jumlah_orang]) }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t text-sm text-gray-600 italic">
                    @if($reservasi->status == 'Pending')
                        ⏳ {{ __('messages.status_msg_pending') }}
                    @elseif($reservasi->status == 'Diterima')
                        ✅ {{ __('messages.status_msg_accepted') }}
                    @else
                        ❌ {{ __('messages.status_msg_rejected') }}
                    @endif
                </div>
            </div>
        @else
            <!-- Jika kode booking tidak ditemukan -->
            <div class="bg-red-50 text-red-700 p-6 rounded-2xl text-center border border-red-200">
                {!! __('messages.booking_not_found', ['code' => '<strong>' . e(request('kode_booking')) . '</strong>']) !!}
            </div>
        @endif
    @endif
</div>
@endsection