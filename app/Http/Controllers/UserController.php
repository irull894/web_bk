<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Tambahkan pagination 10 data per halaman
        $data = User::latest()->paginate(10);
        return view('admin.user.index', compact('data'));
    }

    public function create()
    {
        $kelas = \App\Models\Siswa::select('kelas')
                    ->distinct()
                    ->pluck('kelas');

        return view('admin.user.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'nip' => 'nullable|unique:users,nip',
            'password' => 'required',
            'role' => 'required',
            'kelas' => 'nullable'
        ]);

        // VALIDASI KHUSUS GURU
        if ($request->role == 'guru' && !$request->kelas) {
            return back()->with('error', 'Guru wajib punya kelas');
        }

        User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'kelas' => $request->role == 'guru' ? $request->kelas : null,
            'no_hp' => $request->no_hp // 🔥 TAMBAHKAN INI
        ]);

        return redirect('/admin/user');
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->update([
        'name' => $request->name,

        'nip' => $request->nip,

        'role' => $request->role
    ]);

    return redirect('/admin/user');
}

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/admin/user');
    }
}