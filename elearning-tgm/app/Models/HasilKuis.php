<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    protected $table = 'hasil_kuis';
    protected $fillable = ['kuis_id', 'siswa_id', 'jawaban_json', 'mulai_pada', 'skor', 'selesai_pada'];

    protected $casts = [
        'jawaban_json' => 'array',
        'mulai_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    /** Hanya hasil yang sudah benar-benar dikumpulkan (bukan sesi kuis yang masih berjalan). */
    public function scopeSelesai($query)
    {
        return $query->whereNotNull('selesai_pada');
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
