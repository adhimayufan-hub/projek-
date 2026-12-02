@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#7A0F1F]">Kelola Katalog Game</h1>
        <a href="{{ route('admin.games.create') }}" class="bg-[#7A0F1F] text-white px-4 py-2 rounded-lg hover:bg-[#5a0b16]">+ Tambah Game</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4">Nama Game</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Pemain</th>
                    <th class="p-4">Durasi</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($games as $game)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 font-semibold">{{ $game->nama }}</td>
                    <td class="p-4">{{ $game->kategori->nama ?? '-' }}</td>
                    <td class="p-4">{{ $game->min_pemain }}-{{ $game->max_pemain }} Org</td>
                    <td class="p-4">{{ $game->durasi_menit }} Min</td>
                    <td class="p-4 flex gap-2 justify-center">
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-xs">Edit</a>
                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus game ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada data game.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $games->links() }}</div>
</div>
@endsection