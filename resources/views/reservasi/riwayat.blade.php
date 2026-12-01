@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#7A0F1F]">Riwayat Semua Reservasi</h1>
            <p class="text-sm text-gray-500">Total {{ $reservasis->total() }} reservasi ditemukan.</p>
        </div>
    </div>

    <!-- Form Filter & Pencarian -->
    <form method="GET" action="{{ route('admin.reservasi.riwayat') }}" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Nama / Kode Booking</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau kode..." class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:border-[#7A0F1F] outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg p-2 text-sm focus:border-[#7A0F1F] outline-none">
                <option value="">Semua Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Main</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border border-gray-300 rounded-lg p-2 text-sm focus:border-[#7A0F1F] outline-none">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-[#7A0F1F] text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-[#5a0b16]">Filter</button>
            <a href="{{ route('admin.reservasi.riwayat') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="p-4">Tgl Pengajuan</th>
                        <th class="p-4">Kode Booking</th>
                        <th class="p-4">Nama Pemesan</th>
                        <th class="p-4">Jadwal Main</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $r)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 text-gray-500">{{ $r->created_at->format('d M Y') }}</td>
                        <td class="p-4 font-bold text-[#7A0F1F]">{{ $r->kode_booking }}</td>
                        <td class="p-4">
                            <div class="font-semibold">{{ $r->nama }}</div>
                            <div class="text-xs text-gray-500">{{ $r->no_wa }}</div>
                        </td>
                        <td class="p-4">
                            <div>{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $r->jam_mulai }} WIB</div>
                        </td>
                        <td class="p-4">{{ $r->jenis_kunjungan }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold 
                                {{ $r->status == 'Diterima' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $r->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $r->status == 'Ditolak' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $r->status }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.reservasi.show', $r->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-semibold transition">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">Tidak ada data reservasi yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-gray-100">
            {{ $reservasis->links() }}
        </div>
    </div>
</div>
@endsection