@extends('layouts.teacher')

@section('title', 'Data Nilai Siswa')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 15px;
    }

    /* Header */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        color: white;
    }

    .page-header h2 {
        color: white;
        font-weight: 700;
        margin: 0;
        font-size: 1.2rem;
    }

    .page-header p {
        margin: 5px 0 0;
        opacity: 0.9;
        font-size: 0.8rem;
    }

    @media (min-width: 768px) {
        .page-header {
            padding: 25px;
        }
        .page-header h2 {
            font-size: 1.6rem;
        }
        .page-header p {
            font-size: 0.9rem;
        }
    }

    /* Buttons */
    .btn-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-tambah {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 10px 18px;
        font-size: 0.85rem;
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-import {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        padding: 8px 16px;
        font-size: 0.8rem;
        white-space: nowrap;
    }

    .btn-import:hover {
        color: white;
        box-shadow: 0 4px 10px rgba(14, 165, 233, 0.3);
    }

    /* Import Card */
    .import-card {
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .import-card span {
        font-weight: 600;
        color: #92400e;
        font-size: 0.85rem;
    }

    .import-form-wrapper {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
        margin-top: 10px;
    }

    @media (min-width: 768px) {
        .import-form-wrapper {
            flex-direction: row;
            width: auto;
            margin-top: 0;
        }
    }

    /* Filter Card */
    .filter-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }

    .filter-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-title i {
        color: #667eea;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        align-items: end;
    }

    @media (min-width: 576px) {
        .filter-form {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 992px) {
        .filter-form {
            grid-template-columns: repeat(4, 1fr) auto;
        }
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }

    .filter-select, .filter-input {
        width: 100%;
        padding: 9px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        background: white;
        transition: border-color 0.3s;
    }

    .filter-select:focus, .filter-input:focus {
        border-color: #667eea;
        outline: none;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
        width: 100%;
    }

    .btn-filter, .btn-reset {
        flex: 1;
        padding: 9px 12px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.85rem;
        text-align: center;
        border: none;
        cursor: pointer;
        color: white;
        text-decoration: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-reset {
        background: #64748b;
    }

    /* Active Filter */
    .active-filter-container {
        background: #e0e7ff;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }

    .active-filter {
        background: white;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
    }

    /* Tabel - Card View untuk Mobile */
    @media (max-width: 767px) {
        .desktop-table {
            display: none;
        }
        .mobile-cards {
            display: block;
        }
    }

    @media (min-width: 768px) {
        .desktop-table {
            display: block;
        }
        .mobile-cards {
            display: none;
        }
    }

    /* Desktop Table Styles */
    .table-container {
        background: white;
        border-radius: 12px;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .data-table thead {
        background: #f1f5f9;
    }

    .data-table thead th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.8rem;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .data-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Nilai Badge */
    .nilai-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: bold;
        text-align: center;
        min-width: 60px;
        color: white;
        font-size: 0.8rem;
    }

    /* Buttons Action */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: nowrap;
    }

    .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .btn-edit {
        background: #ffc10720;
        color: #d97706;
        border-color: #ffc10740;
    }

    .btn-delete {
        background: #ef444420;
        color: #dc2626;
        border-color: #ef444440;
    }

    .btn-edit:hover {
        background: #f59e0b;
        color: white;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }

    /* Mobile Card Styles */
    .nilai-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .nilai-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .card-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .card-row:last-child {
        border-bottom: none;
    }

    .card-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }

    .card-value {
        font-size: 0.8rem;
        font-weight: 500;
        color: #1e293b;
        text-align: right;
    }

    .card-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
        padding-top: 10px;
    }

    .card-actions .btn-edit,
    .card-actions .btn-delete {
        flex: 1;
        justify-content: center;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state i {
        font-size: 48px;
        color: #cbd5e0;
        margin-bottom: 15px;
    }

    .empty-state p {
        font-size: 0.85rem;
        color: #718096;
    }

    /* Footer */
    .footer-copyright {
        text-align: center;
        margin-top: 30px;
        padding: 15px;
        color: rgba(255,255,255,0.7);
        font-size: 0.75rem;
        border-top: 1px solid rgba(255,255,255,0.2);
    }
</style>

<div class="container-custom">
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2><i class="fas fa-chart-line me-2"></i> Data Nilai Siswa</h2>
                <p>Kelola dan pantau nilai akademik siswa</p>
            </div>
            <a href="{{ route('guru.nilai.create') }}" class="btn-custom btn-tambah text-white w-100 w-md-auto">
                <i class="fas fa-plus me-2"></i> Tambah Nilai
            </a>
        </div>
    </div>

    <!-- Import Section -->
    <div class="import-card">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-file-excel fa-lg" style="color: #92400e;"></i>
                <span class="ms-2">📥 Import Data Nilai dari Excel</span>
            </div>
            
            <form action="{{ route('guru.nilai.import') }}" method="POST" enctype="multipart/form-data" class="import-form-wrapper">
                @csrf
                <input type="file" name="file" class="form-control" style="font-size: 0.85rem;" accept=".xlsx, .xls, .csv" required>
                <button type="submit" class="btn-custom btn-import text-white">
                    <i class="fas fa-upload me-2"></i> Import
                </button>
            </form>
        </div>
        <small class="text-muted mt-2 d-block" style="font-size: 0.7rem;">
            <i class="fas fa-info-circle me-1"></i> Format file: Excel (.xlsx, .xls) atau CSV
        </small>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i> Filter Nilai
        </div>
        
        <form method="GET" action="{{ route('guru.nilai.index') }}" class="filter-form">
            <div class="filter-group">
                <label><i class="fas fa-user-graduate me-1"></i> Siswa</label>
                <select name="siswa_id" class="filter-select">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-book me-1"></i> Mata Pelajaran</label>
                <input type="text" name="mapel" class="filter-input" placeholder="Cth: Matematika, IPA..." value="{{ request('mapel') }}">
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-chart-line me-1"></i> Nilai Minimal</label>
                <input type="number" name="nilai_min" class="filter-input" placeholder="0" value="{{ request('nilai_min') }}" min="0" max="100">
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-chart-line me-1"></i> Nilai Maksimal</label>
                <input type="number" name="nilai_max" class="filter-input" placeholder="100" value="{{ request('nilai_max') }}" min="0" max="100">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search me-2"></i> Filter
                </button>
                <a href="{{ route('guru.nilai.index') }}" class="btn-reset">
                    <i class="fas fa-sync-alt me-2"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Active Filter -->
    @if(request('siswa_id') || request('mapel') || request('nilai_min') || request('nilai_max'))
    <div class="active-filter-container">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span style="font-weight: 600; font-size: 0.75rem; color: #3730a3;"><i class="fas fa-filter me-1"></i>Filter aktif:</span>
            
            @if(request('siswa_id'))
                @php $selectedSiswa = $siswa->firstWhere('id', request('siswa_id')); @endphp
                <span class="active-filter"><i class="fas fa-user-graduate"></i> {{ $selectedSiswa->nama ?? 'Siswa' }}</span>
            @endif
            
            @if(request('mapel'))
                <span class="active-filter"><i class="fas fa-book"></i> {{ request('mapel') }}</span>
            @endif
            
            @if(request('nilai_min'))
                <span class="active-filter"><i class="fas fa-arrow-up"></i> Min: {{ request('nilai_min') }}</span>
            @endif
            
            @if(request('nilai_max'))
                <span class="active-filter"><i class="fas fa-arrow-down"></i> Max: {{ request('nilai_max') }}</span>
            @endif
        </div>
    </div>
    @endif

    <!-- DESKTOP TABLE VIEW -->
    <div class="desktop-table">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Siswa</th>
                        <th width="20%">Mata Pelajaran</th>
                        <th width="20%">Nilai</th>
                        <th width="15%">Guru</th>
                        <th width="15%" style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilai as $index => $n)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-user-circle text-primary"></i>
                                <strong>{{ $n->siswa->nama }}</strong>
                            </div>
                        </td>
                        <td>
                            <span style="background: #e0e7ff; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; color: #4338ca; white-space: nowrap;">
                                <i class="fas fa-book me-1"></i> {{ $n->mapel }}
                            </span>
                        </td>
                        <td>
                            @php
                                $nilaiColor = '#3b82f6';
                                $grade = 'Cukup';
                                if($n->nilai >= 90) {
                                    $nilaiColor = '#10b981';
                                    $grade = 'A (Sangat Baik)';
                                } elseif($n->nilai >= 80) {
                                    $nilaiColor = '#10b981';
                                    $grade = 'B (Baik)';
                                } elseif($n->nilai >= 70) {
                                    $nilaiColor = '#3b82f6';
                                    $grade = 'C (Cukup)';
                                } elseif($n->nilai >= 60) {
                                    $nilaiColor = '#f59e0b';
                                    $grade = 'D (Kurang)';
                                } else {
                                    $nilaiColor = '#ef4444';
                                    $grade = 'E (Sangat Kurang)';
                                }
                            @endphp
                            <div class="d-flex align-items-center flex-wrap gap-1">
                                <span class="nilai-badge" style="background: {{ $nilaiColor }};">
                                    {{ $n->nilai }}
                                </span>
                                <small class="text-muted" style="font-size: 0.7rem; white-space: nowrap;">({{ $grade }})</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1" style="white-space: nowrap;">
                                <i class="fas fa-chalkboard-user text-muted"></i>
                                <span style="font-size: 0.8rem;">{{ $n->guru->name ?? 'Tidak diketahui' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('guru.nilai.edit', $n->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('guru.nilai.destroy', $n->id) }}" method="POST" class="delete-form m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete delete-btn" 
                                            data-name="{{ $n->siswa->nama }}" 
                                            data-mapel="{{ $n->mapel }}"
                                            data-nilai="{{ $n->nilai }}">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>Belum ada data nilai.</p>
                            <div class="mt-2">
                                <a href="{{ route('guru.nilai.create') }}" class="btn-custom btn-tambah text-white" style="padding: 6px 16px; font-size: 0.75rem;">
                                    <i class="fas fa-plus me-2"></i> Tambah Nilai
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MOBILE CARD VIEW -->
    <div class="mobile-cards">
        @forelse($nilai as $index => $n)
        <div class="nilai-card">
            <div class="card-row">
                <span class="card-label"><i class="fas fa-user"></i> Siswa</span>
                <span class="card-value"><strong>{{ $n->siswa->nama }}</strong></span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-book"></i> Mata Pelajaran</span>
                <span class="card-value">{{ $n->mapel }}</span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-star"></i> Nilai</span>
                <span class="card-value">
                    @php
                        $nilaiColor = '#3b82f6';
                        $grade = 'Cukup';
                        if($n->nilai >= 90) {
                            $nilaiColor = '#10b981';
                            $grade = 'A (Sangat Baik)';
                        } elseif($n->nilai >= 80) {
                            $nilaiColor = '#10b981';
                            $grade = 'B (Baik)';
                        } elseif($n->nilai >= 70) {
                            $nilaiColor = '#3b82f6';
                            $grade = 'C (Cukup)';
                        } elseif($n->nilai >= 60) {
                            $nilaiColor = '#f59e0b';
                            $grade = 'D (Kurang)';
                        } else {
                            $nilaiColor = '#ef4444';
                            $grade = 'E (Sangat Kurang)';
                        }
                    @endphp
                    <span class="nilai-badge" style="background: {{ $nilaiColor }}; font-size: 0.7rem;">
                        {{ $n->nilai }}
                    </span>
                    <small class="text-muted">({{ $grade }})</small>
                </span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-chalkboard-user"></i> Guru</span>
                <span class="card-value">{{ $n->guru->name ?? 'Tidak diketahui' }}</span>
            </div>
            <div class="card-actions">
                <a href="{{ route('guru.nilai.edit', $n->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('guru.nilai.destroy', $n->id) }}" method="POST" class="delete-form" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn-delete delete-btn" 
                            data-name="{{ $n->siswa->nama }}" 
                            data-mapel="{{ $n->mapel }}"
                            data-nilai="{{ $n->nilai }}"
                            style="width: 100%;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state text-center py-4">
            <i class="fas fa-folder-open fa-3x text-muted mb-2"></i>
            <p class="text-muted">Belum ada data nilai.</p>
            <div class="mt-2">
                <a href="{{ route('guru.nilai.create') }}" class="btn-custom btn-tambah text-white" style="padding: 6px 16px; font-size: 0.75rem;">
                    <i class="fas fa-plus me-2"></i> Tambah Nilai
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Footer Copyright -->
<div class="footer-copyright">
    <p>&copy; {{ date('Y') }} BK SCHOOL. All rights reserved.</p>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Delete confirmation with SweetAlert
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.delete-form');
            const namaSiswa = this.getAttribute('data-name');
            const mapel = this.getAttribute('data-mapel');
            const nilai = this.getAttribute('data-nilai');
            
            Swal.fire({
                title: 'Hapus Data Nilai?',
                html: `Data nilai <strong>${mapel}</strong><br>siswa <strong>${namaSiswa}</strong> (${nilai}) akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Sedang menghapus data nilai',
                        icon: 'info',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    setTimeout(() => {
                        form.submit();
                    }, 500);
                }
            });
        });
    });
</script>
@endsection