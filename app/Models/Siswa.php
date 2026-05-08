<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nama',
        'nis',
        'kelas',
        'user_id',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'password'
    ];

    public function orangTua()
{
    return $this->belongsTo(User::class, 'user_id');
}
public function nilai()
{
    return $this->hasMany(Nilai::class);
}

public function absensi()
{
    return $this->hasMany(Absensi::class);
}

public function konseling()
{
    return $this->hasMany(Konseling::class);
}
}
