<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Http\Request;

class AngsuranController extends Controller
{
    /**
     * Menampilkan semua data angsuran (Membaca relasi bertingkat ke Anggota)
     */
    public function index()
    {
        // Mengambil data angsuran berserta data induk pinjaman dan kakeknya (anggota)
        $angsuran = Angsuran::with('pinjaman.anggota')->latest()->get();
        return view('angsuran.index', compact('angsuran'));
    }

    public function create()
    {
        // Mengambil data kontrak pinjaman untuk dipilih di form dropdown
        $pinjaman = Pinjaman::with('anggota')->latest()->get();
        return view('angsuran.create', compact('pinjaman'));
    }

    /**
     * Menyimpan slip transaksi angsuran + Validasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_bayar' => 'required|date',
            'pinjaman_id'   => 'required|exists:pinjamans,id',
            'jumlah_bayar'  => 'required|numeric|min:0',
        ]);

        Angsuran::create($request->all());

        return redirect()->route('angsuran.index')->with('success', 'Pembayaran Angsuran berhasil diverifikasi!');
    }

    public function edit(Angsuran $angsuran)
    {
        $pinjaman = Pinjaman::with('anggota')->latest()->get();
        return view('angsuran.edit', compact('angsuran', 'pinjaman'));
    }

    /**
     * Memperbarui slip pembayaran angsuran + Validasi
     */
    public function update(Request $request, Angsuran $angsuran)
    {
        $request->validate([
            'tanggal_bayar' => 'required|date',
            'pinjaman_id'   => 'required|exists:pinjamans,id',
            'jumlah_bayar'  => 'required|numeric|min:0',
        ]);

        $angsuran->update($request->all());

        return redirect()->route('angsuran.index')->with('success', 'Data Angsuran berhasil diperbarui!');
    }

    public function destroy(Angsuran $angsuran)
    {
        $angsuran->delete();

        return redirect()->route('angsuran.index')->with('success', 'Data Angsuran berhasil dihapus!');
    }
}