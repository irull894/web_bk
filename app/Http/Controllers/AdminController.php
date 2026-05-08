<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSiswa = Siswa::count();

        return view('admin.dashboard', compact('totalUsers', 'totalSiswa'));
    }
}