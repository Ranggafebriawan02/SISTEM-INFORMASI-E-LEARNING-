<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $fillable = ['user_id', 'kode_guru', 'nama', 'nip', 'tugas_tambahan', 'no_hp'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelasPerwalian()
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id');
    }

    public function pengajaran()
    {
        return $this->hasMany(Pengajaran::class);
    }
}
