<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;


class SiswaController extends Controller
{
    public function index(Request $request)  // tambahkan Request $request
    {
        $query = Siswa::with('orangTua');
        
        // Filter berdasarkan kelas (bisa di ketik manual)
        if ($request->filled('kelas') && $request->kelas != '') {
            $query->where('kelas', 'like', '%' . $request->kelas . '%');
        }
        
        $data = $query->latest()->paginate(10);
        
        return view('admin.siswa.index', compact('data'));
    }


    public function create()
    {
        $ortu = User::where('role', 'ortu')->get();
        return view('admin.siswa.create', compact('ortu'));
    }

    public function store(Request $request)
    {
        // 1. Masukkan semua aturan validasi di sini
        $request->validate([
            'nama' => 'required',
            'nis' => 'required',
            'kelas' => 'required',
            'user_id' => 'nullable|exists:users,id',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'alamat' => 'required'
        ]);
    
        // 2. Simpan data yang dikirim dari form (input), bukan teks aturan tadi
        Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'user_id' => $request->user_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,

            'password' => bcrypt($request->nis),
        ]);
    
        return redirect('/admin/siswa');
    }

    public function edit($id)
{
    $siswa = Siswa::findOrFail($id);
    $ortu = User::where('role', 'ortu')->get();

    return view('admin.siswa.edit', compact('siswa', 'ortu'));
}

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'user_id' => $request->user_id,
            'jenis_kelamin' => $request->jenis_kelamin,

            'tempat_lahir' => $request->tempat_lahir,
    
            'tanggal_lahir' => $request->tanggal_lahir,
    
            'alamat' => $request->alamat,
    
        ]);

        return redirect('/admin/siswa');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect('/admin/siswa');
    }
    
}