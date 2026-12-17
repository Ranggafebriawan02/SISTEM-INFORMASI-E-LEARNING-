<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';
    protected $fillable = ['nama_mapel', 'kkm', 'aktif_elearning'];

    public function pengajaran()
    {
        return $this->hasMany(Pengajaran::class);
    }
}
