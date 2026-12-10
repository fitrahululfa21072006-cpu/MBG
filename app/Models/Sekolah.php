<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sekolah extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'kecamatan',
        'kabupaten',
        'nama_kepala_sekolah',
        'no_telepon',
        'jumlah_siswa',
    ];

    public function penerimas(): HasMany
    {
        return $this->hasMany(Penerima::class);
    }

    public function jadwalDistribusis(): HasMany
    {
        return $this->hasMany(JadwalDistribusi::class);
    }

    public function dokumentasis(): HasMany
    {
        return $this->hasMany(Dokumentasi::class);
    }
}
