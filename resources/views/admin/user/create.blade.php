@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/user">Manajemen User</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah User</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-gray-800">Buat Akun Baru</h2>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success text-uppercase small">Detail Autentikasi</h6>
                </div>
                <div class="card-body p-4">
                    <form action="/admin/user/store" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">username</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                            
                                    <input type="text"
                                           name="nip"
                                           class="form-control"
                                           placeholder="Masukan username">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                </div>
                                <div class="form-text mt-1 small">Gunakan kombinasi huruf dan angka.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Role / Hak Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                    <select name="role" id="role" class="form-select" required>
                                        <option value="" disabled selected>Pilih Role...</option>
                                        <option value="admin">Admin</option>
                                        <option value="ortu">Orang Tua</option>
                                        <option value="guru">Guru</option>
                                        <option value="guru_bk">Guru BK</option>
                                    </select>
                                </div>
                            </div>

                            <!-- 🔥 FIELD KELAS -->
                            <div class="col-md-6 mb-3" id="kelasField" style="display: none;">
                                <label class="form-label fw-bold">Kelas (khusus guru)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-school"></i></span>
                                    <select name="kelas" class="form-select">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k }}">{{ $k }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <input type="text" name="no_hp" placeholder="Nomor WhatsApp">

                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end align-items-center">
                            <a href="/admin/user" class="btn btn-link text-muted text-decoration-none me-3">Batal</a>
                            <button type="submit" class="btn btn-success px-5 shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="alert alert-info border-0 shadow-sm" role="alert">
                <h5 class="alert-heading"><i class="fas fa-shield-alt me-2"></i>Keamanan Akun</h5>
                <hr>
                <p class="mb-0 small">User yang baru dibuat akan langsung aktif. Pastikan email yang didaftarkan valid agar user bisa melakukan reset password di masa mendatang.</p>
            </div>
        </div>
    </div>
</div>

<!-- 🔥 SCRIPT -->
<script>
document.getElementById('role').addEventListener('change', function() {
    let kelasField = document.getElementById('kelasField');

    if (this.value === 'guru') {
        kelasField.style.display = 'block';
    } else {
        kelasField.style.display = 'none';
    }
});
</script>

@endsection