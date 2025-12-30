<?php
// app/Http/Controllers/Admin/PengembalianController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PengembalianController extends Controller
{
    /**
     * Menampilkan form untuk memproses pengembalian buku (Akses dari Peminjaman Index/Show).
     * @param string $id_peminjaman
     */
    public function edit($id_peminjaman)
    {
        // Mencari berdasarkan id_peminjaman dan memuat relasi
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)
                                ->with(['anggota', 'details.buku'])
                                ->firstOrFail();

        // Logika Denda
        // Menggunakan kolom tanggal_kembali
        $tanggal_kembali_seharusnya = Carbon::parse($peminjaman->tanggal_kembali); 
        $tanggal_kembali_aktual = Carbon::now();
        $denda_per_hari = 1000; 

        $hari_terlambat = $tanggal_kembali_aktual->greaterThan($tanggal_kembali_seharusnya)
                            ? $tanggal_kembali_aktual->diffInDays($tanggal_kembali_seharusnya)
                            : 0;
        
        $total_denda = $hari_terlambat * $denda_per_hari;

        // Buku yang belum dikembalikan (status_item = DIPINJAM)
        $buku_belum_kembali = $peminjaman->details->where('status_item', 'DIPINJAM');
        
        if ($buku_belum_kembali->isEmpty()) {
             // Redirect menggunakan id_peminjaman
             return redirect()->route('admin.peminjaman.show', $id_peminjaman)
                              ->with('error', 'Semua buku dalam transaksi ini sudah dikembalikan.');
        }

        return view('admin.peminjaman.pengembalian', compact('peminjaman', 'hari_terlambat', 'total_denda', 'buku_belum_kembali'));
    }

    /**
     * Memproses pengembalian buku, memperbarui stok, dan mengandalkan accessor untuk status header.
     * @param Request $request
     * @param string $id_peminjaman
     */
    public function store(Request $request, $id_peminjaman)
    {
        // Mencari berdasarkan id_peminjaman
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->firstOrFail();

        $request->validate([
            'details_kembali' => 'required|array|min:1', 
            'details_kembali.*' => 'exists:detail_peminjaman,id', 
        ], [
            'details_kembali.required' => 'Pilih setidaknya satu buku untuk dikembalikan.',
        ]);
        
        DB::beginTransaction();
        try {
            // Memastikan details yang di-update milik id_peminjaman ini
            $details_to_update = DetailPeminjaman::whereIn('id', $request->details_kembali)
                                                 ->where('id_peminjaman', $peminjaman->id_peminjaman) 
                                                 ->where('status_item', 'DIPINJAM') 
                                                 ->get();
            
            if ($details_to_update->isEmpty()) {
                throw new \Exception("Tidak ada buku yang valid untuk diproses pengembalian.");
            }

            $tanggal_kembali_aktual = Carbon::now()->format('Y-m-d');
            
            foreach ($details_to_update as $detail) {
                // 1. Update Status Item (detail_peminjaman)
                $detail->update([
                    'status_item' => 'DIKEMBALIKAN',
                    'tanggal_kembali' => $tanggal_kembali_aktual, 
                ]);

                // 2. Tambahkan Stok Buku Tersedia
                Buku::where('no_document', $detail->no_document)->increment('jumlah_tersedia', 1); 
            }

            // 3. Hapus Logika Update Status Header Otomatis:
            // Karena Model Peminjaman sekarang menggunakan accessor (getStatusAttribute) 
            // berdasarkan status_item, kita TIDAK perlu lagi melakukan UPDATE kolom 'status'.
            // Logika if ($sisa_dipinjam == 0) dan $peminjaman->update(['status' => 'DIKEMBALIKAN']) dihilangkan.
            
            DB::commit();
            
            // Redirect menggunakan id_peminjaman
            return redirect()->route('admin.peminjaman.show', $peminjaman->id_peminjaman)
                             ->with('success', count($request->details_kembali) . ' Buku berhasil dikembalikan. Transaksi diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['system_error' => 'Gagal memproses pengembalian: ' . $e->getMessage()]);
        }
    }
}