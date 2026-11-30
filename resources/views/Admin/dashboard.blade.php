@extends('layouts.admin') {{-- Bisa diganti dengan layouts.admin jika sudah ada --}}

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 min-h-screen">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-[#6B1D22]">Dashboard Admin</h1>
            <p class="text-gray-500">Kelola data reservasi Table Tales.</p>
        </div>
        <a href="/" class="text-sm font-semibold text-[#6B1D22] hover:underline">← Kembali ke Website</a>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium">Reservasi Hari Ini</h3>
            <p class="text-4xl font-bold text-[#6B1D22] mt-2">{{ $totalReservasi }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium">Menunggu Konfirmasi</h3>
            <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $reservasiPending }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium">Total Koleksi Game</h3>
            <p class="text-4xl font-bold text-[#6B1D22] mt-2">{{ $totalGame }}</p>
        </div>
    </div>

    <!-- Tabel Reservasi Terbaru -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-[#6B1D22]">Reservasi Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Jadwal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi (Validasi)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasiTerbaru as $r)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-bold text-[#6B1D22]">{{ $r->kode_booking }}</td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $r->nama }}</div>
                            <div class="text-xs text-gray-500">{{ $r->no_wa }}</div>
                        </td>
                        <td class="p-4">
                            <div>{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $r->jam_mulai }} WIB</div>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold 
                                {{ $r->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $r->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $r->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $r->status }}
                            </span>
                        </td>
                        <td class="p-4 flex gap-2 justify-center">
                            <!-- TAMBAHKAN TOMBOL DETAIL INI -->
                            <a href="{{ route('admin.reservasi.show', $r->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold transition">Detail</a>

                            @if($r->status == 'Pending')
                                <form action="{{ route('admin.reservasi.updateStatus', $r->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Diterima">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-semibold transition">Terima</button>
                                </form>
                                <form action="{{ route('admin.reservasi.updateStatus', $r->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="Ditolak">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold transition">Tolak</button>
                                </form>
                            @endif
                        </td>
                                            </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Belum ada data reservasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection