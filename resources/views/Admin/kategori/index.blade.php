@extends('layouts.admin')
@section('content')
<div class="p-3 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-[#7A0F1F]">Kelola Kategori Game</h1>
        <a href="{{ route('admin.kategori.create') }}" class="w-full sm:w-auto text-center bg-[#7A0F1F] text-white px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium hover:bg-[#5a0b16] transition">+ Tambah Kategori</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3.5 sm:p-4 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif
    <div class="w-full overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100">
        <table class="min-w-[420px] w-full text-left text-xs sm:text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3 sm:p-4 bg-gray-50">Nama Kategori</th>
                    <th class="p-3 sm:p-4 whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr class="group border-b hover:bg-gray-50">
                    <td class="p-3 sm:p-4 font-semibold bg-white group-hover:bg-gray-50 whitespace-nowrap">{{ $k->nama }}</td>
                    <td class="p-3 sm:p-4 whitespace-nowrap">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('admin.kategori.edit', $k->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs transition">Edit</a>
                            <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="2" class="p-6 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4 overflow-x-auto">{{ $kategoris->links() }}</div>
</div>
@endsection