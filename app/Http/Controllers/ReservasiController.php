<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function create()
    {
        return view('reservasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jenis_kunjungan' => 'required|in:Board Game,Mahjong,Nongkrong',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        // 1: VALIDASI JAM OPERASIONAL
        // Senin - Kamis (1-4): 10.00 - 22.00 WIB
        // Jumat - Minggu (5,6,0): 10.00 - 00.00 WIB
        $tanggal = Carbon::parse($request->tanggal);
        $hari = $tanggal->dayOfWeek; // 0=Minggu, 1=Senin, ... 5=Jumat, 6=Sabtu
        $jamStr = substr($request->jam_mulai, 0, 5); // format "HH:MM"

        $isWeekend = in_array($hari, [5, 6, 0]);

        if ($isWeekend) {
            $validJam = ($jamStr >= '10:00' && $jamStr <= '23:59') || $jamStr === '00:00';
            $jamTutup = 24;
        } else {
            $validJam = ($jamStr >= '10:00' && $jamStr <= '22:00');
            $jamTutup = 22;
        }

        if (!$validJam) {
            return back()
                ->withErrors(['jam_mulai' => __('messages.err_closing_hours', ['hour' => $jamTutup])])
                ->withInput();
        }

        // 2: VALIDASI KAPASITAS MEJA
        // Total 11 Meja.
        // Hitung berapa reservasi yang statusnya Diterima/Pending di tanggal & jam yang bentrok
        $bentrok = Reservasi::where('tanggal', $request->tanggal)
            ->where('jam_mulai', $request->jam_mulai)
            ->whereIn('status', ['Pending', 'Diterima'])
            ->count();

        if ($bentrok >= 11) {
            return back()
                ->withErrors(['jam_mulai' => __('messages.err_table_full')])
                ->withInput();
        }

        // Simpan Data
        $validated['kode_booking'] = 'TT-' . strtoupper(Str::random(5));
        $validated['status'] = 'Pending';

        $reservasi = Reservasi::create($validated);

        return redirect()->route('reservasi.invoice', $reservasi->id)
                        ->with('success', 'Reservasi berhasil dibuat!');
    }

    public function invoice($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        return view('reservasi.invoice', compact('reservasi'));
    }

    public function cekForm()
    {
        return view('reservasi.cek');
    }

    public function cekStatus(Request $request)
    {
        $request->validate(['kode_booking' => 'required']);
        $reservasi = Reservasi::where('kode_booking', $request->kode_booking)->first();
        return view('reservasi.cek', compact('reservasi'));
    }
}