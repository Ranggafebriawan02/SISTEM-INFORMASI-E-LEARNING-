<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remedial extends Model
{
    protected $table = 'remedial';
    protected $fillable = ['nilai_id', 'tugas_remedial', 'file_jawaban', 'nilai_remedial', 'status'];

    public function nilai() { return $this->belongsTo(Nilai::class); }
}
