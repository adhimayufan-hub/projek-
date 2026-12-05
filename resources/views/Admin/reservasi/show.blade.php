@extends('layouts.admin')

@section('content')
<div class="p-3 sm:p-6 max-w-4xl mx-auto">
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-[#7A0F1F] hover:underline mb-4 sm:mb-6 inline-block">
        &larr; Kembali ke Dashboard
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header Status -->
        <div class="bg-[#F7F0DC] p-4 sm:p-6 border-b border-[#E6DACE] flex justify-between items-center flex-wrap gap-3 sm:gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#7A0F1F]">Detail Reservasi</h1>
                <p class="text-xs sm:text-sm text-gray-600">Kode Booking: <strong>{{ $reservasi->kode_booking }}</strong></p>
            </div>
            <span class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-bold
                {{ $reservasi->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                {{ $reservasi->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $reservasi->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                {{ strtoupper($reservasi->status) }}
            </span>
        </div>

        <!-- Isi Detail -->
        <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            <!-- Kolom Kiri: Data Pemesan -->
            <div>
                <h3 class="font-bold text-base sm:text-lg mb-3 sm:mb-4 text-[#7A0F1F] border-b pb-2">Data Pemesan</h3>
                <table class="w-full text-xs sm:text-sm">
                    <tr>
                        <td class="py-2 text-gray-500 w-2/5 sm:w-1/3 align-top">Nama Lengkap</td>
                        <td class="py-2 font-semibold break-words">: {{ $reservasi->nama }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-500 align-top">No. WhatsApp</td>
                        <td class="py-2 font-semibold break-all">: {{ $reservasi->no_wa }}</td>
                    </tr>
                </table>
                
                <!-- Tombol Hubungi via WA -->
                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $reservasi->no_wa) }}?text=Halo%20{{ urlencode($reservasi->nama) }},%20konfirmasi%20reservasi%20Anda%20di%20Table%20Tales%20dengan%20kode%20{{ $reservasi->kode_booking }}" target="_blank" class="mt-4 w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 sm:py-2 rounded-lg text-xs sm:text-sm font-semibold transition">
                    💬 Hubungi via WhatsApp
                </a>
            </div>

            <!-- Kolom Kanan: Detail Jadwal -->
            <div>
                <h3 class="font-bold text-base sm:text-lg mb-3 sm:mb-4 text-[#7A0F1F] border-b pb-2">Detail Jadwal & Kunjungan</h3>
                <table class="w-full text-xs sm:text-sm">
                    <tr>
                        <td class="py-2 text-gray-500 w-2/5 sm:w-1/3 align-top">Tanggal Main</td>
                        <td class="py-2 font-semibold">: {{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('l, d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-500 align-top">Jam Mulai</td>
                        <td class="py-2 font-semibold">: {{ $reservasi->jam_mulai }} WIB</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-500 align-top">Jenis Kunjungan</td>
                        <td class="py-2 font-semibold">: {{ $reservasi->jenis_kunjungan }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-500 align-top">Jumlah Orang</td>
                        <td class="py-2 font-semibold">: {{ $reservasi->jumlah_orang }} Orang</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-500 align-top">Waktu Pengajuan</td>
                        <td class="py-2 font-semibold">: {{ $reservasi->created_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Tombol Aksi (Validasi) -->
        <div class="bg-gray-50 p-4 sm:p-6 border-t border-gray-100 flex flex-col sm:flex-row gap-3 sm:gap-4">
            @if($reservasi->status == 'Pending')
                <form action="{{ route('admin.reservasi.updateStatus', $reservasi->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="Diterima">
                    <button type="submit" class="w-full sm:w-auto bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
                        ✅ Terima Reservasi
                    </button>
                </form>
                <form action="{{ route('admin.reservasi.updateStatus', $reservasi->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="Ditolak">
                    <button type="submit" class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
                        ❌ Tolak Reservasi
                    </button>
                </form>
            @else
                <p class="text-gray-500 italic text-sm">Reservasi ini sudah diproses ({{ $reservasi->status }}).</p>
            @endif
        </div>
    </div>
</div>
@endsection