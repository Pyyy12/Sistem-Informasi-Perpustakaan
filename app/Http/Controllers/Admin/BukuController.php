<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse; 

class BukuController extends Controller
{
    /**
     * Menampilkan daftar semua koleksi buku. (READ - Index)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengubah urutan ke id buku (no_document adalah Primary Key)
        $buku = Buku::orderBy('no_document', 'desc')->paginate(10);
        return view('admin.buku.index', compact('buku'));
    }

    /**
     * Menampilkan formulir untuk membuat buku baru. (CREATE)
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.buku.create');
    }

    /**
     * Menyimpan buku baru ke database. (CREATE - Store)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'nama_penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|digits:4',
            'kode_panggil' => 'nullable|string|max:100|unique:buku,kode_panggil',
            'kategori' => 'nullable|string|max:50',
            // KRITIS: Hanya ada satu kolom stok, yang berarti stok awal sama dengan input
            'jumlah_dokumen' => 'required|integer|min:0', 
        ]);
        
        // KRITIS: Menghapus logika yang menyalin jumlah_dokumen ke jumlah_tersedia
        // Karena kita hanya punya satu kolom stok (jumlah_dokumen)

        Buku::create($validatedData);

        return redirect()->route('admin.buku.index')
                         ->with('success', 'Koleksi buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail buku. (READ - Show)
     *
     * @param  \App\Models\Buku  $buku
     * @return \Illuminate\View\View
     */
    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    /**
     * Menampilkan formulir untuk mengedit buku. (UPDATE - Edit)
     *
     * @param  \App\Models\Buku  $buku
     * @return \Illuminate\View\View
     */
    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    /**
     * Memperbarui data buku di database. (UPDATE)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Buku  $buku
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Buku $buku)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'nama_penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|digits:4',
            'kode_panggil' => [
                'nullable', 
                'string', 
                'max:100', 
                Rule::unique('buku', 'kode_panggil')->ignore($buku->no_document, 'no_document')
            ],
            'kategori' => 'nullable|string|max:50',
            // KRITIS: Hanya ada satu kolom stok
            'jumlah_dokumen' => 'required|integer|min:0', 
        ]);
        
        // PENTING: Jika jumlah dokumen diubah, ini akan langsung memengaruhi stok tersedia.
        // Jika ada buku yang sedang dipinjam, update ini bisa menyebabkan stok negatif.
        
        $buku->update($validatedData);

        return redirect()->route('admin.buku.index')
                         ->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus buku dari database. (DELETE)
     *
     * @param  \App\Models\Buku  $buku
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();
        
        return redirect()->route('admin.buku.index')
                         ->with('success', 'Koleksi buku berhasil dihapus!');
    }

    /**
     * Endpoint API untuk mencari buku berdasarkan No. Dokumen (digunakan oleh AJAX di form peminjaman).
     * KRITIS: Logika ini sekarang hanya mengecek jumlah_dokumen (stok yang tersedia)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchByDocument(Request $request): JsonResponse
    {
        $no_document = $request->get('no_document');

        if (!$no_document) {
            return response()->json(['success' => false, 'message' => 'No. Dokumen wajib diisi.'], 400);
        }

        // KRITIS: Mengganti jumlah_tersedia menjadi jumlah_dokumen
        $buku = Buku::select('no_document', 'judul', 'penulis', 'jumlah_dokumen') 
                    ->where('no_document', $no_document)
                    ->first();

        if ($buku) {
            // KRITIS: Mengecek jumlah_dokumen sebagai stok yang tersedia
            if ($buku->jumlah_dokumen > 0) {
                return response()->json([
                    'success' => true,
                    // Mengubah key 'jumlah_tersedia' di response JSON ke 'jumlah_dokumen'
                    'data' => [
                        'no_document' => $buku->no_document,
                        'judul' => $buku->judul,
                        'penulis' => $buku->penulis,
                        'jumlah_dokumen' => $buku->jumlah_dokumen // Dikirim sebagai stok tersedia
                    ]
                ]);
            } else {
                 return response()->json([
                    'success' => false,
                    'message' => 'Stok buku habis.'
                 ], 404);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Buku tidak ditemukan.'
        ], 404);
    }
}