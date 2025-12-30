<?php

namespace App\Http\Controllers;

use App\Models\User; // Pastikan Model User diimport
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; 
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('auth.login'); 
    }

    /**
     * Menangani proses otentikasi menggunakan ID dan Password (Plain Text).
     */
    public function login(Request $request): RedirectResponse
    {
        // 1. Validasi Input (Sekarang menggunakan 'id' bukan 'email')
        $request->validate([
            'id'       => ['required'],
            'password' => ['required'],
        ]);

        // 2. Cari User Berdasarkan ID secara manual
        $user = User::where('id', $request->id)
                    ->where('password', $request->password) // Cek plain text password
                    ->first();

        // 3. Cek apakah user ditemukan
        if ($user) {
            // Login manual tanpa pengecekan hash password Laravel
            Auth::login($user, $request->boolean('remember'));
            
            $request->session()->regenerate();
            
            return redirect()->intended(route('admin.dashboard'))
                             ->with('success', 'Anda berhasil login.');
        }

        // 4. Otentikasi Gagal
        throw ValidationException::withMessages([
            'id' => 'ID atau password yang Anda masukkan salah.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home'))->with('success', 'Anda telah berhasil logout.');
    }
}