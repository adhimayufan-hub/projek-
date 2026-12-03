<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SesiBermain;
use App\Models\Loyalty;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoyaltyController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'reservasi_id' => 'required|exists:reservasis,id',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ]);

        // Simpan Sesi
        $sesi = SesiBermain::create($request->all());

        // Hitung Durasi (Menit)
        $mulai = Carbon::parse($request->waktu_mulai);
        $selesai = Carbon::parse($request->waktu_selesai);
        $durasiMenit = $mulai->diffInMinutes($selesai);

        // LOGIKA LOYALTY: Jika main >= 120 menit (2 jam), tambah 1 stamp
        if ($durasiMenit >= 120) {
            $reservasi = $sesi->reservasi;
            $loyalty = Loyalty::firstOrCreate(['no_wa' => $reservasi->no_wa]);
            $loyalty->increment('stamps');
        }

        return back()->with('success', 'Sesi dicatat. Stamp loyalitas diperbarui jika memenuhi syarat (>= 2 jam).');
    }
}