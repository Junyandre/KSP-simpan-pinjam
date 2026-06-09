<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login admin/petugas
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses validasi kredensial login admin
     */
    public function login(Request $request)
    {
        // 1. Validasi form input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba cocokkan ke tabel users database, jika cocok otomatis buat session login
        if (Auth::attempt($credentials)) {
            // Regenerasi session untuk mencegah serangan Session Fixation (Security Best Practice)
            $request->session()->regenerate();

            // Redirect ke dashboard utama jika sukses
            return redirect()->intended('/')->with('success', 'Selamat datang kembali, Petugas!');
        }

        // 3. Jika gagal, kembalikan ke form login dengan pesan error validation
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak terdaftar.',
        ])->onlyInput('email');
    }

    /**
     * Memproses pemutusan session / Logout
     */
    public function logout(Request $request)
    {
        // Hapus session login Laravel
        Auth::logout();

        // Hancurkan token session saat ini
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Tendang kembali ke halaman depan login
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}