<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';
    protected $fillable = ['pengajaran_id', 'pertemuan', 'judul', 'deskripsi', 'file_path', 'tautan'];

    public function pengajaran()
    {
        return $this->belongsTo(Pengajaran::class);
    }
}
