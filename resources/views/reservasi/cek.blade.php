@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16 min-h-screen">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold mb-4">Cek Status Reservasi</h1>
        <p class="text-[#8B6E5A]">Masukkan kode booking Anda untuk melihat detail reservasi.</p>
    </div>

    <!-- Form Pencarian -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('reservasi.cek.post') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            <div class="flex-grow">
                <label class="block font-medium mb-2 text-sm">Kode Booking</label>
                <input type="text" name="kode_booking" placeholder="Contoh: TT-A1B2C" 
                    class="w-full px-4 py-3 border border-[#E6DACE] rounded-lg focus:outline-none focus:border-[#6B1D22]"
                    value="{{ request('kode_booking') }}" required>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-[#6B1D22] hover:bg-[#521518] text-white px-8 py-3 rounded-lg font-semibold transition w-full md:w-auto">
                    Cari Reservasi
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
                    <h2 class="text-2xl font-bold text-[#6B1D22]">Detail Reservasi</h2>
                    <!-- Badge Status -->
                    <span class="px-4 py-1 rounded-full text-sm font-bold
                        {{ $reservasi->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $reservasi->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $reservasi->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ strtoupper($reservasi->status) }}
                    </span>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-gray-500 mb-1">Kode Booking</p>
                        <p class="font-bold text-lg text-[#6B1D22]">{{ $reservasi->kode_booking }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Nama Pemesan</p>
                        <p class="font-semibold">{{ $reservasi->nama }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Tanggal & Jam</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('l, d F Y') }} | {{ $reservasi->jam_mulai }} WIB</p>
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

                <div class="mt-6 pt-4 border-t text-sm text-gray-600 italic">
                    @if($reservasi->status == 'Pending')
                        ⏳ Reservasi Anda sedang menunggu konfirmasi admin.
                    @elseif($reservasi->status == 'Diterima')
                        ✅ Reservasi Anda telah dikonfirmasi! Silakan datang sesuai jadwal.
                    @else
                        ❌ Mohon maaf, reservasi Anda ditolak. Silakan hubungi admin.
                    @endif
                </div>
            </div>
        @else
            <!-- Jika kode booking tidak ditemukan -->
            <div class="bg-red-50 text-red-700 p-6 rounded-2xl text-center border border-red-200">
                Kode booking <strong>{{ request('kode_booking') }}</strong> tidak ditemukan. Pastikan kode sudah benar.
            </div>
        @endif
    @endif
</div>
@endsection