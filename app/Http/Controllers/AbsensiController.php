<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AbsensiImport;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelasGuru = auth()->user()->kelas;

        // Data untuk dropdown filter
        $siswa = Siswa::where('kelas', $kelasGuru)->get();
        $siswaIds = $siswa->pluck('id');

        // Query awal
        $query = Absensi::with('siswa')
            ->whereIn('siswa_id', $siswaIds);

        // ========== FILTER BERDASARKAN SISWA ==========
        if ($request->filled('siswa_id') && $request->siswa_id != '') {
            $query->where('siswa_id', $request->siswa_id);
        }

        // ========== FILTER BERDASARKAN STATUS (SAKIT, HADIR, IZIN, ALPHA) ==========
        if ($request->filled('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // ========== FILTER BERDASARKAN RANGE TANGGAL ==========
        if ($request->filled('tanggal_mulai') && $request->tanggal_mulai != '') {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai') && $request->tanggal_selesai != '') {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        // ========== FILTER BERDASARKAN BULAN ==========
        if ($request->filled('bulan') && $request->bulan != '') {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // ========== FILTER BERDASARKAN TAHUN ==========
        if ($request->filled('tahun') && $request->tahun != '') {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Eksekusi query
        $absensi = $query->latest('tanggal')->get();

        return view('guru.absensi.index', compact('absensi', 'siswa'));
    }

    public function create()
    {
        $kelasGuru = auth()->user()->kelas;
        $siswa = Siswa::where('kelas', $kelasGuru)->get();

        return view('guru.absensi.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string'
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        if ($siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        // Cek duplikasi absensi
        $exists = Absensi::where('siswa_id', $request->siswa_id)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Absensi untuk siswa ini pada tanggal tersebut sudah ada!');
        }

        Absensi::create([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'guru_id' => Auth::id()
        ]);

        return redirect()->route('guru.absensi.index')
            ->with('success', 'Absensi berhasil disimpan');
    }

    public function edit($id)
    {
        $absensi = Absensi::with('siswa')->findOrFail($id);

        if ($absensi->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        $kelasGuru = auth()->user()->kelas;
        $siswa = Siswa::where('kelas', $kelasGuru)->get();

        return view('guru.absensi.edit', compact('absensi', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string'
        ]);

        $absensi = Absensi::with('siswa')->findOrFail($id);

        if ($absensi->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        // Cek duplikasi kecuali dirinya sendiri
        $exists = Absensi::where('siswa_id', $request->siswa_id)
            ->where('tanggal', $request->tanggal)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Absensi untuk siswa ini pada tanggal tersebut sudah ada!');
        }

        $absensi->update([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('guru.absensi.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $absensi = Absensi::with('siswa')->findOrFail($id);

        if ($absensi->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        $absensi->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        try {
            Excel::import(new AbsensiImport, $request->file('file'));
            return back()->with('success', 'Import absensi berhasil!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
}