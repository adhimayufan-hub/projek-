@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="font-playfair text-4xl text-maroon text-center mb-8">{{ __('messages.reservation_title') }}</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('reservasi.store') }}" method="POST" class="bg-white p-8 rounded-2xl shadow-md border border-gray-100">
        @csrf
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block font-medium mb-2">{{ __('messages.full_name') }} *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
            </div>
            <div>
                <label class="block font-medium mb-2">{{ __('messages.whatsapp') }} *</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" required class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
            </div>
            <div>
                <label class="block font-medium mb-2">{{ __('messages.date') }} *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" required min="{{ date('Y-m-d') }}" class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
            </div>
            <div>
                <label class="block font-medium mb-2">{{ __('messages.time') }} *</label>
                <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" min="10:00" max="22:00" required class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
                <small id="info-jam-buka" class="block text-xs text-gray-500 mt-1">
                    Senin–Kamis: 10.00 – 22.00 WIB | Jumat–Minggu: 10.00 – 00.00 WIB
                </small>
            </div>
            <div>
                <label class="block font-medium mb-2">{{ __('messages.visit_type') }} *</label>
                <select name="jenis_kunjungan" required class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
                    {{-- value harus tetap sama dengan enum di database --}}
                    <option value="Board Game" @selected(old('jenis_kunjungan') === 'Board Game')>Board Game</option>
                    <option value="Mahjong" @selected(old('jenis_kunjungan') === 'Mahjong')>Mahjong</option>
                    <option value="Nongkrong" @selected(old('jenis_kunjungan') === 'Nongkrong')>{{ __('messages.visit_hangout') }}</option>
                </select>
            </div>
            <div>
                <label class="block font-medium mb-2">{{ __('messages.num_people') }} *</label>
                <input type="number" name="jumlah_orang" value="{{ old('jumlah_orang', 1) }}" min="1" max="10" required class="w-full border rounded-lg p-3 focus:border-maroon outline-none">
            </div>
        </div>
        <button type="submit" class="w-full bg-maroon hover:bg-maroon-hover text-white font-bold py-4 rounded-xl mt-8 transition">{{ __('messages.submit_reservation') }}</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputTanggal = document.querySelector('input[name="tanggal"]');
    const inputJam = document.getElementById('jam_mulai');
    const infoJam = document.getElementById('info-jam-buka');

    if (!inputTanggal || !inputJam) return;

    function updateBatasJam() {
        if (!inputTanggal.value) {
            inputJam.min = '10:00';
            inputJam.max = '22:00';
            if (infoJam) infoJam.textContent = 'Senin–Kamis: 10.00 – 22.00 WIB | Jumat–Minggu: 10.00 – 00.00 WIB';
            return;
        }

        const date = new Date(inputTanggal.value + 'T00:00:00');
        const day = date.getDay(); // 0=Minggu, 1=Senin, ..., 5=Jumat, 6=Sabtu
        const isWeekend = (day === 0 || day === 5 || day === 6);

        inputJam.min = '10:00';
        if (isWeekend) {
            inputJam.max = '23:59';
            if (infoJam) infoJam.textContent = 'Jumat–Minggu: 10.00 – 00.00 WIB';
        } else {
            inputJam.max = '22:00';
            if (infoJam) infoJam.textContent = 'Senin–Kamis: 10.00 – 22.00 WIB';
        }
    }

    inputTanggal.addEventListener('change', updateBatasJam);
    updateBatasJam();
});
</script>
@endsection