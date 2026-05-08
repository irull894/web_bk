@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/siswa">Data Siswa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Siswa</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-gray-800">Edit Data Siswa</h2>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Pembaruan Data</h6>
                </div>
                <div class="card-body">
                    <form action="/admin/siswa/{{ $siswa->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-primary"></i></span>
                                <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Induk Siswa (NIS)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-id-card text-primary"></i></span>
                                <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}" placeholder="Contoh: 102938" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-school text-primary"></i></span>
                                <input type="text" name="kelas" class="form-control" value="{{ $siswa->kelas }}" placeholder="Contoh: XII RPL 1" required>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Laki-laki"
                                        {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                        
                                    <option value="Perempuan"
                                        {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>
                        
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <input type="text"
                                       name="tempat_lahir"
                                       class="form-control"
                                       value="{{ $siswa->tempat_lahir }}"
                                       placeholder="Contoh: Gorontalo"
                                       required>
                            </div>
                        
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date"
                                       name="tanggal_lahir"
                                       class="form-control"
                                       value="{{ $siswa->tanggal_lahir }}"
                                       required>
                            </div>
                        
                           
                        
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat lengkap siswa..."
                                          required>{{ $siswa->alamat }}</textarea>
                            </div>
                        
                        </div>
                        

                        <div class="mb-4">
                            <label class="form-label fw-bold">Orang Tua</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-users text-primary"></i>
                                </span>
                                <select name="user_id" class="form-select">
                                    <option value="">-- Pilih Orang Tua --</option>
                        
                                    @foreach($ortu as $o)
                                        <option value="{{ $o->id }}" 
                                            {{ $siswa->user_id == $o->id ? 'selected' : '' }}>
                                            {{ $o->name }}
                                        </option>
                                    @endforeach
                        
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-3">
                            <a href="/admin/siswa" class="btn btn-light me-2 text-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold"><i class="fas fa-info-circle me-2 text-info"></i>Tips</h5>
                    <p class="small text-muted">Pastikan NIS siswa tidak duplikat dengan siswa lain. Perubahan pada data siswa akan langsung berpengaruh pada laporan absensi dan nilai.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection