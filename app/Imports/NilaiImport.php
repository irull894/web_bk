<?php

namespace App\Imports;

use App\Models\Nilai;
use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;

class NilaiImport implements ToModel
{
    public function model(array $row)
    {
        // Skip header
        if (strtolower($row[0]) == 'nis') return null;

        $siswa = Siswa::where('nis', $row[0])->first();

        if (!$siswa) return null;

        return new Nilai([
            'siswa_id' => $siswa->id,
            'mapel' => $row[1],
            'nilai' => $row[2],
            'guru_id' => auth()->id(),
        ]);
    }
}