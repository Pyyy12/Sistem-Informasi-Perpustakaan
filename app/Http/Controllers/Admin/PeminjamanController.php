<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Mengambil daftar peminjaman.
     */
    public function index()
    {
        $search = request('search');
        
        // PERBAIKAN: Menggunakan 'detailPeminjaman' sesuai nama relasi di Model Peminjaman
        $query = Peminjaman::with(['anggota', 'detailPeminjaman']) 
                            ->orderByDesc('tanggal_pinjam');
        
        if ($search) {
             $query->where('id_peminjaman', 'like', '%' . $search . '%') 
                   ->orWhereHas('anggota', function ($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%')
                          ->orWhere('no_anggota', 'like', '%' . $search . '%');
                   });
        }
        
        $peminjaman = $query->paginate(10)->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman', 'search'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get(); 
        $buku = Buku::where('jumlah_dokumen', '>', 0)->orderBy('judul')->get(); 
        
        $tanggal_pinjam = Carbon::now()->format('Y-m-d');
        $tanggal_kembali = Carbon::now()->addDays(7)->format('Y-m-d'); 

        return view('admin.peminjaman.create', compact('anggota', 'buku', 'tanggal_pinjam', 'tanggal_kembali'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,no_anggota', 
            'buku_dipinjam' => 'required|array|min:1', 
            'buku_dipinjam.*' => 'required|exists:buku,no_document', 
        ]);

        $buku_dipinjam = $request->buku_dipinjam; 
        $no_anggota = $request->anggota_id; 
        $dipinjam_counts = array_count_values($buku_dipinjam);

        DB::beginTransaction();
        try {
            // Cek ketersediaan stok
            $books = Buku::whereIn('no_document', array_keys($dipinjam_counts))->get()->keyBy('no_document');

            foreach ($dipinjam_counts as $no_document => $jumlah_diminta) {
                $buku = $books->get($no_document);
                if (!$buku || $buku->jumlah_dokumen < $jumlah_diminta) {
                    throw ValidationException::withMessages(['buku_dipinjam' => "Stok buku '{$buku->judul}' tidak mencukupi."]);
                }
            }

            // Buat Header Peminjaman
            $peminjaman = Peminjaman::create([
                'no_anggota' => $no_anggota, 
                'tanggal_pinjam' => Carbon::now()->format('Y-m-d'),
                'tanggal_kembali' => Carbon::now()->addDays(7)->format('Y-m-d'),
            ]);

            // Buat Detail Peminjaman & Update Stok
            foreach ($buku_dipinjam as $no_document) {
                // PERBAIKAN: Memanggil relasi detailPeminjaman()
                $peminjaman->detailPeminjaman()->create([
                    'no_document' => $no_document, 
                    'status_item' => 'Dipinjam',
                    'jumlah_pinjam' => 1
                ]);
                
                // Kurangi stok buku
                Buku::where('no_document', $no_document)->decrement('jumlah_dokumen', 1);
            }

            DB::commit();
            return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id_peminjaman)
    {
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)
                                ->with(['anggota', 'detailPeminjaman.buku'])
                                ->firstOrFail();
                                
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit($id_peminjaman)
    {
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)
                                ->with(['anggota', 'detailPeminjaman.buku'])
                                ->firstOrFail();

        $tanggal_batas = Carbon::parse($peminjaman->tanggal_kembali); 
        $hari_terlambat = Carbon::now()->greaterThan($tanggal_batas) ? Carbon::now()->diffInDays($tanggal_batas) : 0;
        $total_denda = $hari_terlambat * 1000;

        $buku_belum_kembali = $peminjaman->detailPeminjaman->where('status_item', 'Dipinjam'); 
        
        if ($peminjaman->status == 'Dikembalikan') {
             return redirect()->route('admin.peminjaman.show', $id_peminjaman)->with('error', 'Semua buku sudah dikembalikan.');
        }

        return view('admin.peminjaman.edit', compact('peminjaman', 'hari_terlambat', 'total_denda', 'buku_belum_kembali'));
    }

    public function updatePengembalian(Request $request, $id_peminjaman)
    {
        $request->validate(['details_kembali' => 'required|array|min:1']);
        
        DB::beginTransaction();
        try {
            foreach ($request->details_kembali as $composite_key) {
                $parts = explode('_', $composite_key);
                if (count($parts) === 2) {
                    $no_doc = $parts[1];

                    // Update detail menggunakan Query Builder untuk keamanan Primary Key
                    DB::table('detail_peminjaman')
                        ->where('id_peminjaman', $id_peminjaman)
                        ->where('no_document', $no_doc)
                        ->where('status_item', 'Dipinjam')
                        ->update(['status_item' => 'Dikembalikan']);

                    // Tambah stok buku
                    Buku::where('no_document', $no_doc)->increment('jumlah_dokumen', 1);
                }
            }

            DB::commit();
            return redirect()->route('admin.peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}