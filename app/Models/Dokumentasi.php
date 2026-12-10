<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    protected $table = 'dokumentasis';

    protected $fillable = [
        'judul',
        'sekolah_id',
        'kategori',
        'tanggal',
        'gambar',
        'keterangan',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }
}
