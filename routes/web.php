<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\OrtuController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\BKController;
use App\Http\Controllers\OrtuAuthController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'redirect.role']);

require __DIR__.'/auth.php';


// ================= ADMIN =================
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
        Route::get('/siswa/create', [SiswaController::class, 'create']);
        Route::post('/siswa/store', [SiswaController::class, 'store']);

        Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit']);
        Route::put('/siswa/{id}', [SiswaController::class, 'update']);
        Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);

        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::get('/user/create', [UserController::class, 'create']);
        Route::post('/user/store', [UserController::class, 'store']);

        Route::get('/user/{id}/edit', [UserController::class, 'edit']);
        Route::put('/user/{id}', [UserController::class, 'update']);
        Route::delete('/user/{id}', [UserController::class, 'destroy']);
    });


// ================= GURU =================
Route::prefix('guru')
    ->middleware(['auth', 'role:guru'])
    ->name('guru.')
    ->group(function () {

        Route::get('/', [GuruController::class, 'index'])->name('dashboard');

        Route::resource('nilai', NilaiController::class);
        Route::resource('absensi', AbsensiController::class);

        Route::post('/nilai/import', [NilaiController::class, 'import'])->name('nilai.import');
        Route::post('/absensi/import', [AbsensiController::class, 'import'])->name('absensi.import');
    });


// ================= ORTU =================
Route::prefix('ortu')
    ->middleware(['auth', 'role:ortu'])
    ->name('ortu.')
    ->group(function () {

        Route::get('/', [OrtuController::class, 'index'])->name('dashboard');

        Route::get('/nilai/{id}', [OrtuController::class, 'nilai'])->name('nilai');
        Route::get('/absensi/{id}', [OrtuController::class, 'absensi'])->name('absensi');
        Route::get('/konseling/{id}', [OrtuController::class, 'konseling'])->name('konseling');
    });


// ================= BK =================
Route::prefix('bk')
    ->middleware(['auth', 'role:guru_bk'])
    ->name('bk.')
    ->group(function () {

        Route::get('/', [BKController::class, 'index'])->name('dashboard');
        Route::get('/create/{id}', [BKController::class, 'create'])->name('create');
        Route::post('/store', [BKController::class, 'store'])->name('store');
        Route::get('/show/{id}', [BKController::class, 'show'])->name('show');
        
    });



// ================= REDIRECT ROLE =================
Route::get('/redirect', function () {
    return match(auth()->user()->role) {
        'admin' => redirect('/admin'),
        'guru' => redirect('/guru'),
        'guru_bk' => redirect('/bk'),
        'ortu' => redirect('/ortu'),
        default => redirect('/'),
    };
})->middleware('auth')->name('redirect.role');