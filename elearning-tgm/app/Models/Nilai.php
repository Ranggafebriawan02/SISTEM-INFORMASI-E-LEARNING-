<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['pengajaran_id', 'siswa_id', 'nilai_tugas_luring', 'nilai_uts', 'nilai_uas', 'nilai_akhir'];

    public function pengajaran() { return $this->belongsTo(Pengajaran::class); }
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function remedials() { return $this->hasMany(Remedial::class); }
}
