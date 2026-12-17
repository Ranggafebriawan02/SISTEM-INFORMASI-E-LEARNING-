<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensis';
    protected $fillable = ['pengajaran_id', 'siswa_id', 'tanggal', 'pertemuan', 'status', 'keterangan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function pengajaran() { return $this->belongsTo(Pengajaran::class); }
    public function siswa() { return $this->belongsTo(Siswa::class); }
}
