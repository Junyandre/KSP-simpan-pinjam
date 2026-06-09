<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjaman extends Model
{
    protected $table = 'pinjamans';

    protected $guarded = [];

    /**
     * Relasi ke Anggota (Setiap kontrak pinjaman pasti milik satu Anggota)
     */
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    /**
     * Relasi ke Angsuran (Satu kontrak pinjaman bisa dicicil/diangsur berkali-kali)
     */
    public function angsurans(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'pinjaman_id');
    }
}