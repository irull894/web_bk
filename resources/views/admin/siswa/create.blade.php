@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/siswa">Data Siswa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Siswa</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-gray-800">Registrasi Siswa Baru</h2>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary py-3">
                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-user-plus me-2"></i>Lengkapi Data Siswa</h6>
                </div>
                <div class="card-body p-4">
                    <form action="/admin/siswa/store" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan nama siswa..." required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" class="form-control" placeholder="Contoh: 2026001" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kelas</label>
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: X-IPA-1" required>
                                
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Gorontalo" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                            
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap siswa..." required></textarea>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Wali / Orang Tua</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                    <select name="user_id" class="form-select" required>
                                        <option value="" selected disabled>-- Cari & Pilih Orang Tua --</option>
                                        @foreach($ortu as $o)
                                            <option value="{{ $o->id }}">{{ $o->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-text">Pastikan data orang tua sudah terdaftar di sistem.</div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="/admin/siswa" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow">
                                <i class="fas fa-save me-1"></i> Simpan Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection