@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/admin/user">Manajemen User</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Profil User</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-edit me-2"></i>Edit Informasi Pengguna
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="/admin/user/{{ $user->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold small">NAMA LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-badge text-muted"></i></span>
                                <input type="text" name="name" class="form-control border-start-0 ps-0" value="{{ $user->name }}" required>
                            </div>
                        </div>

                        <label class="form-label fw-bold small">username</label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-id-card text-muted"></i>
                            </span>
                        
                            <input type="text"
                                   name="nip"
                                   class="form-control border-start-0 ps-0"
                                   value="{{ $user->nip }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">HAK AKSES / ROLE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-shield-alt text-muted"></i></span>
                                <select name="role" class="form-select border-start-0 ps-0">
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                                    <option value="ortu" {{ $user->role == 'ortu' ? 'selected' : '' }}>Orang Tua (Akses Siswa)</option>
                                    <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru (Akses Akademik)</option>
                                </select>
                            </div>
                            <div class="form-text small">Perubahan role akan langsung mengubah izin akses user tersebut.</div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="/admin/user" class="btn btn-light px-4">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow">
                                <i class="fas fa-check-circle me-1"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-3 text-center">
                <p class="text-muted small">
                    <i class="fas fa-lock me-1"></i> Data sensitif dilindungi oleh enkripsi sistem.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection