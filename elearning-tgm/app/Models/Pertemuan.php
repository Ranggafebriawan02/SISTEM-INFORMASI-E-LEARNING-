<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';

    protected $fillable = ['pengajaran_id', 'nomor', 'judul'];

    public function pengajaran()
    {
        return $this->belongsTo(Pengajaran::class);
    }
}
