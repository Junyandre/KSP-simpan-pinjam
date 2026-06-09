<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan Cetak Laporan Data Anggota
     */
    public function anggota()
    {
        $anggota = Anggota::latest()->get();
        return view('laporan.anggota', compact('anggota'));
    }

    /**
     * Menampilkan Cetak Laporan Data Simpanan
     */
    public function simpanan()
    {
        $simpanan = Simpanan::with('anggota')->latest()->get();
        return view('laporan.simpanan', compact('simpanan'));
    }

    /**
     * Menampilkan Cetak Laporan Data Pinjaman
     */
    public function pinjaman()
    {
        $pinjaman = Pinjaman::with('anggota')->latest()->get();
        return view('laporan.pinjaman', compact('pinjaman'));
    }

    /**
     * Menampilkan Cetak Laporan Data Angsuran
     */
    public function angsuran()
    {
        $angsuran = Angsuran::with('pinjaman.anggota')->latest()->get();
        return view('laporan.angsuran', compact('angsuran'));
    }
}