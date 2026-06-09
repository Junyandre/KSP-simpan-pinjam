<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Angsuran extends Model
{
    protected $guarded = [];

    /**
     * Relasi balik ke Pinjaman (Setiap slip angsuran pasti mengacu pada satu kontrak Pinjaman)
     */
    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id');
    }
}