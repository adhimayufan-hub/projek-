<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Game;
use Carbon\Carbon;
use Illuminate\Http\Request; // <--- TAMBAHKAN BARIS INI

class DashboardController extends Controller {
    public function index() {
        $hariIni = Carbon::today();
        
        $totalReservasi = Reservasi::whereDate('tanggal', $hariIni)->count();
        $reservasiPending = Reservasi::where('status', 'Pending')->count();
        $totalGame = Game::count();
        
        // Laporan Reservasi Terbaru
        $reservasiTerbaru = Reservasi::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('totalReservasi', 'reservasiPending', 'totalGame', 'reservasiTerbaru'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi) {
        $request->validate(['status' => 'required|in:Diterima,Ditolak']);
        $reservasi->update(['status' => $request->status]);
        return back()->with('success', 'Status reservasi diperbarui.');
    }

        // Tambahkan method ini di dalam class DashboardController
    public function show(Reservasi $reservasi)
    {
        return view('admin.reservasi.show', compact('reservasi'));
    }

    
}