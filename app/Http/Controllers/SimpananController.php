<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use App\Models\Anggota;
use Illuminate\Http\Request;

class SimpananController extends Controller
{
    /**
     * Menampilkan riwayat simpanan beserta data Anggota (Eager Loading)
     */
    public function index()
    {
        $simpanan = Simpanan::with('anggota')->latest()->get();
        return view('simpanan.index', compact('simpanan'));
    }

    public function create()
    {
        // Ambil data semua anggota untuk dijadikan pilihan select option di form
        $anggota = Anggota::orderBy('nama', 'asc')->get();
        return view('simpanan.create', compact('anggota'));
    }

    /**
     * Menyimpan transaksi simpanan baru + Validasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'anggota_id'     => 'required|exists:anggotas,id',
            'jenis_simpanan' => 'required|string',
            'jumlah'         => 'required|numeric|min:0',
        ]);

        Simpanan::create($request->all());

        return redirect()->route('simpanan.index')->with('success', 'Transaksi Simpanan berhasil dicatat!');
    }

    public function edit(Simpanan $simpanan)
    {
        $anggota = Anggota::orderBy('nama', 'asc')->get();
        return view('simpanan.edit', compact('simpanan', 'anggota'));
    }

    /**
     * Memperbarui data transaksi simpanan + Validasi
     */
    public function update(Request $request, Simpanan $simpanan)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'anggota_id'     => 'required|exists:anggotas,id',
            'jenis_simpanan' => 'required|string',
            'jumlah'         => 'required|numeric|min:0',
        ]);

        $simpanan->update($request->all());

        return redirect()->route('simpanan.index')->with('success', 'Data Simpanan berhasil diperbarui!');
    }

    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();

        return redirect()->route('simpanan.index')->with('success', 'Data Simpanan berhasil dihapus!');
    }
}