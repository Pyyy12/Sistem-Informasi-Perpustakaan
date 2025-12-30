<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // PENTING: Untuk fungsi otentikasi
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable // Memastikan model ini dapat digunakan untuk login
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable (kolom yang boleh diisi melalui mass assignment).
     * Kolom 'name', 'email', dan 'password' harus ada di sini.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization (kolom yang disembunyikan saat diubah menjadi array/JSON).
     * 'password' dan 'remember_token' wajib disembunyikan.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast (mengubah tipe data saat diakses/disimpan).
     * 'password' => 'hashed' (Laravel 9/10+) memastikan password akan otomatis di-hash menggunakan BCrypt saat disimpan.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // WAJIB: Memastikan keamanan password.
    ];
}