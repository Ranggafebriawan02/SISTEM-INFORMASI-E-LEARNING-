<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoalKuis extends Model
{
    protected $table = 'soal_kuis';
    protected $fillable = ['kuis_id', 'bank_soal_id', 'bobot'];

    public function kuis()
    {
        return $this->belongsTo(Kuis::class);
    }

    public function bankSoal()
    {
        return $this->belongsTo(BankSoal::class);
    }
}
