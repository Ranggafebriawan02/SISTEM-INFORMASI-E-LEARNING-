<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';
    protected $fillable = ['nama_mapel', 'kkm', 'aktif_elearning'];

    /** Lima mata pelajaran fokus e-learning sesuai batasan masalah. */
    public const ELEARNING_MAPELS = [
        'Bahasa Indonesia',
        'Bahasa Inggris',
        'Matematika',
        'Kimia',
        'Informatika',
    ];

    public static function isElearningMapel(string $namaMapel): bool
    {
        return in_array(trim($namaMapel), self::ELEARNING_MAPELS, true);
    }

    public function scopeAktifElearning($query)
    {
        return $query->where('aktif_elearning', true);
    }

    public function pengajaran()
    {
        return $this->hasMany(Pengajaran::class);
    }
}
