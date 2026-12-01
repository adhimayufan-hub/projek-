<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
     public function create() {
        return view('reservasi.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jenis_kunjungan' => 'required|in:Board Game,Mahjong,Nongkrong',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        // 1: VALIDASI JAM OPERASIONAL
        $tanggal = Carbon::parse($request->tanggal);
        $jam = Carbon::parse($request->jam_mulai);
        $hari = $tanggal->dayOfWeek; // 0=Minggu, 1=Senin, ... 5=Jumat, 6=Sabtu
        
        // Senin-Kamis (1-4): Tutup jam 22.00. Jumat-Minggu (5,6,0): Tutup jam 00.00
        $jamTutup = ($hari >= 1 && $hari <= 4) ? 22 : 24; 
        if ($jam->hour >= $jamTutup) {
            return back()->withErrors(['jam_mulai' => 'Jam reservasi melebihi jam operasional (Tutup: ' . $jamTutup . '.00)'])->withInput();
        }

        // 2: VALIDASI KAPASITAS MEJA
        // Total 11 Meja.  
        // Hitung berapa reservasi yang statusnya Diterima/Pending di tanggal & jam yang bentrok
        $bentrok = Reservasi::where('tanggal', $request->tanggal)
            ->where('jam_mulai', $request->jam_mulai)
            ->whereIn('status', ['Pending', 'Diterima'])
            ->count();

        if ($bentrok >= 11) {
            return back()->withErrors(['jam_mulai' => 'Maaf, meja pada jam tersebut sudah penuh. Silakan pilih jam lain.'])->withInput();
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

    public function cekForm() {
        return view('reservasi.cek');
    }

    public function cekStatus(Request $request) {
        $request->validate(['kode_booking' => 'required']);
        $reservasi = Reservasi::where('kode_booking', $request->kode_booking)->first();
        return view('reservasi.cek', compact('reservasi'));
    }

}
