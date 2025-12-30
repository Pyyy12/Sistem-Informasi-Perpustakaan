<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// Import semua model yang digunakan
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Admin dengan statistik dan aktivitas terbaru.
     */
    public function index()
    {
        try {
            // 1. Statistik Koleksi berdasarkan kategori
            // count() langsung pada query builder lebih cepat daripada get()->count()
            $totalBuku = Buku::where('kategori', 'Buku')->count();
            $totalJurnal = Buku::where('kategori', 'Jurnal')->count();
            $totalTA = Buku::where('kategori', 'Tugas Akhir')->count();
            $totalKoleksi = Buku::count();

            // 2. Mengambil 5 aktivitas peminjaman terbaru
            // Eager Loading bertingkat untuk menghindari N+1 Query Problem
            $aktivitasTerbaru = Peminjaman::with(['anggota', 'detailPeminjaman.buku'])
                                ->latest('created_at') // Mengurutkan dari yang terbaru dibuat
                                ->take(5)
                                ->get();

            // 3. Mengirim data ke view
            return view('admin.dashboard', compact(
                'totalBuku', 
                'totalJurnal', 
                'totalTA', 
                'totalKoleksi', 
                'aktivitasTerbaru'
            ));

        } catch (\Exception $e) {
            // Jika ada error (misal tabel belum dimigrasi), akan muncul pesan error yang rapi
            return redirect()->back()->withErrors(['msg' => 'Terjadi kesalahan saat memuat data dashboard: ' . $e->getMessage()]);
        }
    }
}