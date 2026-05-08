<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\Absensi;
use App\Models\Konseling;

class OrtuController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['nilai', 'absensi'])
            ->where('user_id', auth()->id())
            ->get();

        return view('ortu.dashboard', compact('siswa'));
    }

    public function nilai($id)
    {
        $siswa = Siswa::findOrFail($id);

        // 🔐 SECURITY
        if ($siswa->user_id != auth()->id()) {
            abort(403);
        }

        $nilai = Nilai::where('siswa_id', $id)->get();

        return view('ortu.ortunilai', compact('nilai', 'siswa'));
    } // ✅ INI YANG TADI KURANG

    public function absensi($id)
    {
        $siswa = Siswa::findOrFail($id);

        // 🔐 SECURITY
        if ($siswa->user_id != auth()->id()) {
            abort(403);
        }

        $absensi = Absensi::where('siswa_id', $id)->get();

        return view('ortu.ortuabsen', compact('absensi', 'siswa'));
    }

    public function konseling($id)
    {
    $siswa = Siswa::findOrFail($id);

    // 🔐 keamanan (WAJIB)
    if ($siswa->user_id != auth()->id()) {
        abort(403);
    }

    $konseling = Konseling::where('siswa_id', $id)->get();

    return view('ortu.ortukonseling', compact('konseling', 'siswa'));
}
}