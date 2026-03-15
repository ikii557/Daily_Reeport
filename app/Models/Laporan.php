<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tempat;

class Laporan extends Model
{
    protected $fillable = [
        'tanggal',
        'jam',
        'lokasi',
        'jumlah_tempat'
    ];

    public function tempat()
    {
        return $this->hasMany(Tempat::class);
    }
}
