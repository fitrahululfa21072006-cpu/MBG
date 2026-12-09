<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penyaluran extends Model
{
    protected $fillable = [
        'jadwal_distribusi_id',
        'jumlah_disalurkan',
        'tanggal_penyaluran',
        'jam_penyaluran',
        'petugas',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_penyaluran' => 'date',
    ];

    public function jadwalDistribusi(): BelongsTo
    {
        return $this->belongsTo(JadwalDistribusi::class);
    }
}
