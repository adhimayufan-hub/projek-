@extends('layouts.admin')
@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#7A0F1F]">Kelola Kategori Game</h1>
        <a href="{{ route('admin.kategori.create') }}" class="bg-[#7A0F1F] text-white px-4 py-2 rounded-lg hover:bg-[#5a0b16]">+ Tambah Kategori</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr><th class="p-4">Nama Kategori</th><th class="p-4 text-center">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 font-semibold">{{ $k->nama }}</td>
                    <td class="p-4 flex gap-2 justify-center">
                        <a href="{{ route('admin.kategori.edit', $k->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-xs">Edit</a>
                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="2" class="p-6 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kategoris->links() }}</div>
</div>
@endsection