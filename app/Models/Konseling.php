<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konseling extends Model
{
    // 🔥 Tambahkan di sini
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'masalah',
        'solusi'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}