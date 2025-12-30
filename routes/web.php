<?php

use Illuminate\Support\Facades\Route;

// Import semua Controller yang dibutuhkan
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TampilanController;
use App\Http\Controllers\Admin\BukuController; 
use App\Http\Controllers\Admin\AnggotaController; 
use App\Http\Controllers\Admin\PeminjamanController; 
use App\Http\Controllers\Admin\DashboardController; // [PENTING] Tambahkan Import Ini

/*
|--------------------------------------------------------------------------
| Web Routes - PERPUSTAKAAN STMI
|--------------------------------------------------------------------------
*/

// --- 0. ROUTE PUBLIK UTAMA ---
Route::get('/', [TampilanController::class, 'index'])->name('home');


// --- 1. ROUTE PUBLIK (Profil & Informasi) ---
Route::prefix('tampilan')->group(function () {
    Route::get('/sejarah', [TampilanController::class, 'sejarah'])->name('tampilan.sejarah');
    Route::get('/visi-misi', [TampilanController::class, 'visiMisi'])->name('tampilan.visi-misi');
    Route::get('/tujuan-fungsi', [TampilanController::class, 'tujuanFungsi'])->name('tampilan.tujuan-fungsi');
    Route::get('/struktur-organisasi', [TampilanController::class, 'strukturOrganisasi'])->name('tampilan.struktur-organisasi');
    Route::get('/peraturan-tata-tertib', [TampilanController::class, 'peraturanTataTertib'])->name('tampilan.peraturan-tata-tertib');
});

// Route Layanan & E-Resources
Route::get('/layanan', [TampilanController::class, 'layanan'])->name('tampilan.layanan');
Route::get('/e-resources', [TampilanController::class, 'eResources'])->name('e-resources');


// --- 2. ROUTE OTENTIKASI ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login'); 
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});


// --- 3. ROUTE ADMIN (Proteksi Middleware Auth) ---
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () { 
    
    // Dashboard Admin
    // [PERBAIKAN] Diarahkan ke DashboardController agar variabel statistik terkirim ke view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Anggota
    Route::resource('anggota', AnggotaController::class); 

    // CRUD Buku
    Route::resource('buku', BukuController::class); 
    Route::get('buku/search-by-id', [BukuController::class, 'searchById'])->name('buku.search.id'); 

    // Transaksi Peminjaman
    Route::resource('peminjaman', PeminjamanController::class)
        ->only(['index', 'create', 'store', 'show', 'edit'])
        ->parameters(['peminjaman' => 'id_peminjaman']); 
    
    // Update Status Pengembalian
    // [KONSISTENSI] Gunakan nama method yang sesuai dengan PeminjamanController (updatePengembalian)
    Route::post('peminjaman/{id_peminjaman}/process-return', [PeminjamanController::class, 'updatePengembalian'])
        ->name('peminjaman.updatePengembalian');
});