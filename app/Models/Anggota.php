<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    // Mengizinkan semua kolom diisi secara massal
    protected $guarded = []; 

    /**
     * Relasi ke model Simpanan (Satu Anggota punya banyak Simpanan)
     */
    public function simpanans(): HasMany
    {
        return $this->hasMany(Simpanan::class, 'anggota_id');
    }

    /**
     * Relasi ke model Pinjaman (Satu Anggota punya banyak kontrak Pinjaman)
     */
    public function pinjamans(): HasMany
    {
        return $this->hasMany(Pinjaman::class, 'anggota_id');
    }
}