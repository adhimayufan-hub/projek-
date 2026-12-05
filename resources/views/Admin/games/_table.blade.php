{{-- Bagian ini di-render ulang oleh pencarian live (lihat index.blade.php) --}}
@if(($search ?? '') !== '')
    <p class="text-xs sm:text-sm text-gray-500 mb-2">{{ $games->total() }} game ditemukan untuk "<span class="font-semibold">{{ $search }}</span>"</p>
@endif

<div class="w-full overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100">
    <table class="min-w-[640px] w-full text-left text-xs sm:text-sm">
        <thead class="bg-gray-50 text-gray-500">
            <tr>
                <th class="p-3 sm:p-4 bg-gray-50">Nama Game</th>
                <th class="p-3 sm:p-4 whitespace-nowrap">Kategori</th>
                <th class="p-3 sm:p-4 whitespace-nowrap">Pemain</th>
                <th class="p-3 sm:p-4 whitespace-nowrap">Durasi</th>
                <th class="p-3 sm:p-4 whitespace-nowrap text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $game)
            <tr class="group border-b hover:bg-gray-50">
                <td class="p-3 sm:p-4 font-semibold bg-white group-hover:bg-gray-50 whitespace-nowrap">{{ $game->nama }}</td>
                <td class="p-3 sm:p-4 whitespace-nowrap">{{ $game->kategori->nama ?? '-' }}</td>
                <td class="p-3 sm:p-4 whitespace-nowrap">{{ $game->min_pemain }}-{{ $game->max_pemain }} Org</td>
                <td class="p-3 sm:p-4 whitespace-nowrap">{{ $game->durasi_menit }} Min</td>
                <td class="p-3 sm:p-4 whitespace-nowrap">
                    <div class="flex gap-2 justify-center">
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs transition">Edit</a>
                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus game ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-6 text-center text-gray-500">
                    {{ ($search ?? '') !== '' ? 'Tidak ada game yang cocok dengan pencarian Anda.' : 'Belum ada data game.' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4 overflow-x-auto">{{ $games->links() }}</div>