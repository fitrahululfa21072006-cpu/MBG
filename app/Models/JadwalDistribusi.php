<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalDistribusi extends Model
{
    protected $fillable = [
        'sekolah_id',
        'menu_makanan_id',
        'tanggal_distribusi',
        'jam_distribusi',
        'jumlah_porsi',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_distribusi' => 'date',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function menuMakanan(): BelongsTo
    {
        return $this->belongsTo(MenuMakanan::class);
    }

    public function penyalurans(): HasMany
    {
        return $this->hasMany(Penyaluran::class);
    }
}
