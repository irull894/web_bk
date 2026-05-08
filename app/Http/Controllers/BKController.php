<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Siswa;
use App\Models\Konseling;

class BKController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->kelas;

        $listKelas = Siswa::select('kelas')->distinct()->pluck('kelas');

        $query = Siswa::query();

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $siswa = $query->paginate(5);

        return view('bk.dashboard', compact('siswa', 'listKelas', 'kelas'));
    }

    public function create($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('bk.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        // 🔥 simpan data konseling
        $konseling = Konseling::create([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'masalah' => $request->masalah,
            'solusi' => $request->solusi,
        ]);

        // 🔥 ambil siswa + relasi orang tua
        $siswa = Siswa::with('orangTua')->find($request->siswa_id);

        $ortu = $siswa->orangTua;

        // 📲 kirim WA
        if ($ortu && $ortu->no_hp) {

            $message = "Yth Orang Tua,\n".
                       "Kami informasikan bahwa terdapat laporan BK baru.\n\n".
                       "Nama Siswa: ".$siswa->nama."\n".
                       "Tanggal: ".$request->tanggal."\n".
                       "Masalah: ".$request->masalah."\n\n".
                       "Silakan cek aplikasi untuk informasi lebih lanjut.\n".
                       "Terima kasih.";

            Http::withHeaders([
                'Authorization' => 'B1mAZehSmFqDB4V66rwJ'
            ])->post('https://api.fonnte.com/send', [
                'target' => $ortu->no_hp,
                'message' => $message
            ]);
        }

        return redirect('/bk')->with('success', 'Catatan berhasil disimpan');
    }

    public function show(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $tahun = $request->tahun;
        $bulan = $request->bulan;

        $query = Konseling::where('siswa_id', $id);

        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        $konseling = $query->orderBy('tanggal', 'desc')->paginate(10);

        return view('bk.show', compact('siswa', 'konseling', 'tahun', 'bulan'));
    }
}