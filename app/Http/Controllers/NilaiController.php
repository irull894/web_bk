<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Nilai;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\NilaiImport;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $kelasGuru = auth()->user()->kelas;

        // Data untuk dropdown filter
        $siswa = Siswa::where('kelas', $kelasGuru)->get();
        $siswaIds = $siswa->pluck('id');

        // Query awal
        $query = Nilai::with(['siswa', 'guru'])
            ->whereIn('siswa_id', $siswaIds);

        // ========== FILTER BERDASARKAN SISWA ==========
        if ($request->filled('siswa_id') && $request->siswa_id != '') {
            $query->where('siswa_id', $request->siswa_id);
        }

        // ========== FILTER BERDASARKAN MAPEL (BARU) ==========
        if ($request->filled('mapel') && $request->mapel != '') {
            $query->where('mapel', 'like', '%' . $request->mapel . '%');
        }

        // ========== FILTER BERDASARKAN NILAI MINIMAL ==========
        if ($request->filled('nilai_min') && $request->nilai_min != '') {
            $query->where('nilai', '>=', (int)$request->nilai_min);
        }

        // ========== FILTER BERDASARKAN NILAI MAKSIMAL ==========
        if ($request->filled('nilai_max') && $request->nilai_max != '') {
            $query->where('nilai', '<=', (int)$request->nilai_max);
        }

        // Eksekusi query
        $nilai = $query->latest()->get();

        return view('guru.nilai.index', compact('nilai', 'siswa'));
    }

    public function create()
    {
        $kelasGuru = auth()->user()->kelas;

        $siswa = Siswa::where('kelas', $kelasGuru)->get();

        return view('guru.nilai.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'mapel' => 'required',
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        if ($siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mapel' => $request->mapel,
            'nilai' => $request->nilai,
            'guru_id' => Auth::id()
        ]);

        return redirect()->route('guru.nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nilai = Nilai::with('siswa')->findOrFail($id);

        if ($nilai->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        $kelasGuru = auth()->user()->kelas;
        $siswa = Siswa::where('kelas', $kelasGuru)->get();

        return view('guru.nilai.edit', compact('nilai', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'mapel' => 'required',
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $nilai = Nilai::with('siswa')->findOrFail($id);

        if ($nilai->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        $nilai->update($request->all());

        return redirect()->route('guru.nilai.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $nilai = Nilai::with('siswa')->findOrFail($id);

        if ($nilai->siswa->kelas != auth()->user()->kelas) {
            abort(403);
        }

        $nilai->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv'
    ]);

    Excel::import(new NilaiImport, $request->file('file'));

    return back()->with('success', 'Import nilai berhasil!');
}
}