<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan Ringkasan Data Utama Koperasi di Dashboard
     */
    public function index()
    {
        // 1. Menghitung jumlah total anggota terdaftar
        $jumlahAnggota = Anggota::count();

        // 2. Menghitung total seluruh uang simpanan yang masuk
        $totalSimpanan = Simpanan::sum('jumlah');

        // 3. Menghitung total plafon dana pinjaman yang dikeluarkan
        $totalPinjaman = Pinjaman::sum('jumlah_pinjaman');

        // 4. Menghitung total dana angsuran/cicilan yang sudah dibayarkan
        $totalAngsuran = Angsuran::sum('jumlah_bayar');

        // Mengirimkan keempat variabel data di atas ke file view dashboard
        return view('dashboard', compact(
            'jumlahAnggota', 
            'totalSimpanan', 
            'totalPinjaman', 
            'totalAngsuran'
        ));
    }
}