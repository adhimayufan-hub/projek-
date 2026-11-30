<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Game;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin (Statistik & Reservasi Terbaru)
     */
    public function index()
    {
        $hariIni = Carbon::today();
        
        // Statistik
        $totalReservasi = Reservasi::whereDate('tanggal', $hariIni)->count();
        $reservasiPending = Reservasi::where('status', 'Pending')->count();
        $totalGame = Game::count();
        
        // 5 Reservasi Terbaru untuk ditampilkan di tabel dashboard
        $reservasiTerbaru = Reservasi::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('totalReservasi', 'reservasiPending', 'totalGame', 'reservasiTerbaru'));
    }

    /**
     * Menampilkan Halaman Detail Reservasi
     */
    public function show(Reservasi $reservasi)
    {
        // Mengirim data reservasi yang dipilih ke view detail
        return view('admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Mengubah Status Reservasi (Diterima / Ditolak)
     */
    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        // Validasi input status
        $request->validate([
            'status' => 'required|in:Diterima,Ditolak'
        ]);
        
        // Update status di database
        $reservasi->update(['status' => $request->status]);
        
        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Status reservasi berhasil diperbarui menjadi: ' . $request->status);
    }

    /**
     * Menampilkan Halaman Riwayat Semua Reservasi (Dengan Filter & Pencarian)
     */
    public function riwayat(Request $request)
    {
        $query = Reservasi::query();

        // Filter Pencarian (Nama atau Kode Booking)
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_booking', 'like', '%' . $request->search . '%');
            });
        }

        // Filter Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter Tanggal Main
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Ambil data dengan pagination (15 per halaman)
        $reservasis = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.reservasi.riwayat', compact('reservasis'));
    }
}