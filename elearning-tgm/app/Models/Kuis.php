<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    protected $table = 'kuis';
    protected $fillable = ['pengajaran_id', 'pertemuan', 'judul', 'durasi_menit', 'jadwal_mulai', 'jadwal_selesai'];

    protected $casts = [
        'jadwal_mulai' => 'datetime',
        'jadwal_selesai' => 'datetime',
    ];

    public function pengajaran()
    {
        return $this->belongsTo(Pengajaran::class);
    }

    public function soalKuis()
    {
        return $this->hasMany(SoalKuis::class);
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class);
    }
}
