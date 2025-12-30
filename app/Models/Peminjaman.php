<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $keyType = 'int';
    public $incrementing = true; 

    protected $fillable = [
        'no_anggota', 
        'tanggal_pinjam',
        'tanggal_kembali',
    ];
    
    // Virtual attribute agar 'status' muncul otomatis saat model dipanggil
    protected $appends = ['status']; 

    /**
     * Relasi ke Anggota
     * Foreign Key: no_anggota | Local Key: no_anggota
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'no_anggota', 'no_anggota');
    }

    /**
     * Relasi ke Detail Peminjaman
     * Menggunakan nama 'detailPeminjaman' agar sinkron dengan DashboardController
     */
    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    /**
     * Accessor Status Virtual
     * Logika: Jika ada salah satu item berstatus 'Dipinjam', maka transaksi dianggap 'Dipinjam'.
     * Jika semua sudah 'Dikembalikan', maka status transaksi menjadi 'Dikembalikan'.
     */
    public function getStatusAttribute()
    {
        // Pastikan relasi detailPeminjaman sudah dimuat untuk performa optimal
        if (!$this->relationLoaded('detailPeminjaman')) {
            $this->load('detailPeminjaman');
        }

        $masihDipinjam = $this->detailPeminjaman
            ->where('status_item', 'Dipinjam')
            ->count();
        
        return ($masihDipinjam > 0) ? 'Dipinjam' : 'Dikembalikan';
    }
}