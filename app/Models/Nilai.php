<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = ['siswa_id', 'mapel', 'nilai' ,'guru_id'];

public function siswa()
{
    return $this->belongsTo(Siswa::class);
}
public function guru()
{
    return $this->belongsTo(\App\Models\User::class, 'guru_id');
}
}
