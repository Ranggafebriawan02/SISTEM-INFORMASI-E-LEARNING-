<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $fillable = ['pengajaran_id', 'pertemuan', 'judul', 'deskripsi', 'lampiran', 'batas_waktu'];

    public function pengajaran()
    {
        return $this->belongsTo(Pengajaran::class);
    }

    public function pengumpulan()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }
}
