<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuMakanan extends Model
{
    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'kategori',
        'gambar',
        'komposisi',
        'kalori',
        'harga',
        'tanggal_menu',
        'status',
    ];

    protected $casts = [
        'tanggal_menu' => 'date',
        'harga' => 'decimal:2',
    ];

    public function jadwalDistribusis(): HasMany
    {
        return $this->hasMany(JadwalDistribusi::class);
    }
}
