<?php

namespace App\Imports;

use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class AbsensiImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // 🔥 Skip header
            if ($index == 0) continue;

            $siswa = Siswa::where('nis', $row[0])->first();

            if (!$siswa) continue;

            Absensi::create([
                'siswa_id' => $siswa->id,
                'tanggal' => is_numeric($row[1]) 
    ? Date::excelToDateTimeObject($row[1])->format('Y-m-d') 
    : $row[1],
                'status' => strtolower($row[2]), // biar aman
                'guru_id' => auth()->id(),
            ]);
        }
    }
}