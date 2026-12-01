@extends('layouts.admin')
@section('content')
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold text-[#7A0F1F] mb-6">Edit Kategori</h1>
    <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        @csrf @method('PUT')
        <div class="mb-6">
            <label class="block font-medium mb-2">Nama Kategori</label>
            <input type="text" name="nama" value="{{ $kategori->nama }}" class="w-full border rounded-lg p-3" required>
        </div>
        <div class="flex gap-4">
            <button type="submit" class="bg-[#7A0F1F] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#5a0b16]">Update</button>
            <a href="{{ route('admin.kategori.index') }}" class="border border-gray-300 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection