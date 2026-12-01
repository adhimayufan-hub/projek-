@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        
        <!-- Header Invoice -->
        <div class="bg-[#6B1D22] p-8 text-white text-center">
            <h1 class="text-3xl font-playfair font-bold mb-2">Invoice Reservasi</h1>
            <p class="text-gray-200">Table Tales Kediri</p>
        </div>

        <div class="p-8">
            <!-- Pesan Sukses -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg text-center font-semibold border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="text-center mb-8">
                <p class="text-sm text-gray-500 mb-1">Kode Booking Anda</p>
                <div class="text-4xl font-bold text-[#6B1D22] tracking-wider mb-4">{{ $reservasi->kode_booking }}</div>
                <span class="px-4 py-1 rounded-full text-sm font-bold
                    {{ $reservasi->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $reservasi->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $reservasi->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                    Status: {{ strtoupper($reservasi->status) }}
                </span>
            </div>

            <!-- Detail Grid -->
            <div class="border-t border-b border-gray-100 py-6 mb-6 grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 mb-1">Nama Pemesan</p>
                    <p class="font-semibold text-lg">{{ $reservasi->nama }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">No. WhatsApp</p>
                    <p class="font-semibold text-lg">{{ $reservasi->no_wa }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Tanggal Main</p>
                    <p class="font-semibold">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Jam Mulai</p>
                    <p class="font-semibold">{{ $reservasi->jam_mulai }} WIB</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Jenis Kunjungan</p>
                    <p class="font-semibold">{{ $reservasi->jenis_kunjungan }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Jumlah Pengunjung</p>
                    <p class="font-semibold">{{ $reservasi->jumlah_orang }} Orang</p>
                </div>
            </div>

            <!-- Catatan -->
            <div class="bg-[#FDF8F0] p-4 rounded-lg text-sm text-gray-600 mb-8 border border-[#E6DACE]">
                <strong>Catatan Penting:</strong> Pembayaran dilakukan langsung di kasir saat Anda tiba. Tunjukkan halaman ini (atau screenshot) kepada staf kami.
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button onclick="window.print()" class="flex-1 bg-[#6B1D22] hover:bg-[#521518] text-white py-3 rounded-lg font-semibold transition text-center">
                    🖨️ Cetak / Simpan PDF
                </button>
                <a href="{{ route('home') }}" class="flex-1 border-2 border-[#6B1D22] text-[#6B1D22] hover:bg-[#6B1D22] hover:text-white py-3 rounded-lg font-semibold transition text-center">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<!-- CSS Khusus untuk Print -->
<style>
    @media print {
        body { background-color: white; }
        nav, footer, button, a { display: none !important; }
        .shadow-lg { box-shadow: none !important; border: 1px solid #ccc; }
    }
</style>
@endsection