<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; // 🔥 Ini yang benar, jangan lupa import Request

class GuruController extends Controller
{
    public function index(Request $request) // Tambahkan Request $request
    {
        // 🔥 Ambil data user login
        $user = Auth::user();

        // 🔥 Pastikan guru punya kelas
        if (!$user->kelas) {
            return redirect()->back()->with('error', 'Guru belum memiliki kelas');
        }

        // 🔥 Ambil siswa sesuai kelas guru dengan PAGINATION 10 per halaman
        $siswa = Siswa::where('kelas', $user->kelas)->paginate(10);

        // 🔥 Ambil ID siswa di kelas itu (untuk perhitungan statistik)
        $siswaIds = Siswa::where('kelas', $user->kelas)->pluck('id');

        // 🔥 Rata-rata nilai (khusus kelas guru)
        $rataRataNilai = Nilai::whereIn('siswa_id', $siswaIds)->avg('nilai');
        $rataRataNilai = $rataRataNilai 
            ? round($rataRataNilai, 2) 
            : 0;

        // 🔥 Hitung absensi
        $totalAbsensi = Absensi::whereIn('siswa_id', $siswaIds)->count();

        $hadirCount = Absensi::whereIn('siswa_id', $siswaIds)
            ->where('status', 'hadir')
            ->count();

        $persenKehadiran = $totalAbsensi > 0 
            ? round(($hadirCount / $totalAbsensi) * 100) 
            : 0;

        return view('guru.dashboard', compact(
            'siswa',
            'rataRataNilai',
            'persenKehadiran'
        ));
    }
}