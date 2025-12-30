<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    
    // Menetapkan nama tabel secara eksplisit
    protected $table = 'buku'; 
    
    // Menetapkan Primary Key yang bukan default 'id'
    protected $primaryKey = 'no_document'; 
    
    // Primary Key adalah auto-incrementing integer (bigIncrements)
    public $incrementing = true; 
    protected $keyType = 'int'; 
    
    // Kolom-kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        // Metadata
        'kode_panggil', 
        'judul', 
        'judul_pararel', 
        'judul_lain', 
        'penulis', 
        'penulis_badan', 
        'pertanggungjawaban', 
        'pertanggungjawaban_pararel', 
        'badan_lain', 
        'konferensi', 
        'nama_penerbit', 
        'lokasi_penerbit', 
        'tahun_terbit', 
        'edisi', 
        'seri', 
        
        // Klasifikasi & Deskripsi
        'kategori', 
        'subyek', 
        'bahasa_teks', 
        'media_dokumen', 
        'jenis_dokumen', 
        'lokasi_dokumen', 
        'buku_sumbangan', // ENUM
        'deskripsi_fisik', 
        'resensi', 
        'catatan_umum', 
        'catatan_isi', 
        
        // Administrasi
        'tanggal_ketik', 
        'dokumentalis', 
        
        // Stok
        'jumlah_dokumen', 
        'jumlah_tersedia',
    ];

    // Kolom yang harus diubah ke tipe data tertentu saat diakses
    protected $casts = [
        'tanggal_ketik' => 'date',
        'tahun_terbit' => 'integer',
        'jumlah_dokumen' => 'integer',
        'jumlah_tersedia' => 'integer',
    ];

    // ===============================================
    // RELASI
    // ===============================================

    /**
     * Buku memiliki banyak detail peminjaman.
     * Ini adalah bagian dari relasi One-to-Many.
     */
    public function detailPeminjaman()
    {
        // Ganti Model DetailPeminjaman jika Anda menamainya berbeda
        return $this->hasMany(DetailPeminjaman::class, 'no_document', 'no_document');
    }
}