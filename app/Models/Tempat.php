<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Laporan;

class Tempat extends Model
{
    protected $fillable = [
        'laporan_id',
        'nama_tempat',
        'kendala',
        'kondisi',
        'foto'
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }
}
