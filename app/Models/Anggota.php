<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    
    protected $table = 'anggota'; 
    
    // PENTING: Menggunakan kolom non-standar 'no_anggota' sebagai Primary Key
    protected $primaryKey = 'no_anggota'; 
    
    // Asumsi 'no_anggota' di DB adalah BIGINT AUTO INCREMENT
    public $incrementing = true; 
    
    // Jika 'no_anggota' adalah INT/BIGINT
    protected $keyType = 'int'; 
    
    protected $fillable = [
        'nama',
        'alamat',
        'no_telp',
        'status',
        'no_identitas',
        // Jika sebelumnya menggunakan nim_nip, pastikan itu diganti atau dihapus dari fillable lama
    ];

    /**
     * Catatan: Jika ada relasi (misal: Pinjaman), definisi relasi diletakkan di sini.
     */
    public function peminjaman()
    {
        // Relasi ke tabel Peminjaman
        return $this->hasMany(Peminjaman::class, 'anggota_id', 'no_anggota');
    }
}