<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    /**
     * Menampilkan data pinjaman & Fitur Pencarian berdasarkan Nama Anggota
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        // Logika pencarian data pinjaman berdasarkan relasi nama anggota
        $pinjaman = Pinjaman::with('anggota')
            ->when($search, function ($query, $search) {
                return $query->whereHas('anggota', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })->latest()->get();

        return view('pinjaman.index', compact('pinjaman', 'search'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama', 'asc')->get();
        return view('pinjaman.create', compact('anggota'));
    }

    /**
     * Menyimpan data pinjaman baru + Validasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'anggota_id'       => 'required|exists:anggotas,id',
            'jumlah_pinjaman'  => 'required|numeric|min:0',
            'lama_angsuran'    => 'required|integer|min:1',
        ]);

        Pinjaman::create($request->all());

        return redirect()->route('pinjaman.index')->with('success', 'Data Pinjaman baru berhasil diajukan!');
    }

    public function edit(Pinjaman $pinjaman)
    {
        $anggota = Anggota::orderBy('nama', 'asc')->get();
        return view('pinjaman.edit', compact('pinjaman', 'anggota'));
    }

    /**
     * Memperbarui kontrak data pinjaman + Validasi
     */
    public function update(Request $request, Pinjaman $pinjaman)
    {
        $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'anggota_id'       => 'required|exists:anggotas,id',
            'jumlah_pinjaman'  => 'required|numeric|min:0',
            'lama_angsuran'    => 'required|integer|min:1',
        ]);

        $pinjaman->update($request->all());

        return redirect()->route('pinjaman.index')->with('success', 'Data Pinjaman berhasil diubah!');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        $pinjaman->delete();

        return redirect()->route('pinjaman.index')->with('success', 'Data Pinjaman berhasil dihapus dari sistem!');
    }
}