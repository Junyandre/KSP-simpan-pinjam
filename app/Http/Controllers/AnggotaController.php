<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Menampilkan semua data anggota & Fitur Pencarian Nama/Alamat
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        // Logika pencarian data anggota
        $anggota = Anggota::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('alamat', 'like', "%{$search}%");
        })->latest()->get();

        return view('anggota.index', compact('anggota', 'search'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Menyimpan data anggota baru + Validasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'alamat'     => 'required|string',
            'no_telepon' => 'required|string|max:20',
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')->with('success', 'Data Anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Memperbarui data anggota + Validasi
     */
    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'alamat'     => 'required|string',
            'no_telepon' => 'required|string|max:20',
        ]);

        $anggota->update($request->all());

        return redirect()->route('anggota.index')->with('success', 'Data Anggota berhasil diperbarui!');
    }

    /**
     * Menghapus data anggota
     */
    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data Anggota berhasil dihapus!');
    }
}