@extends('layouts.teacher')

@section('title', 'Data Absensi Siswa')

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
        font-size: 1.3rem;
    }

    .page-header p {
        margin: 5px 0 0;
        opacity: 0.9;
        font-size: 0.75rem;
    }

    @media (min-width: 576px) {
        .page-header {
            padding: 25px;
        }
        .page-header h2 {
            font-size: 1.6rem;
        }
        .page-header p {
            font-size: 0.85rem;
        }
    }

    /* Buttons */
    .btn-tambah {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 0.75rem;
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-import {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 0.7rem;
    }

    @media (min-width: 576px) {
        .btn-tambah {
            padding: 10px 25px;
            font-size: 0.85rem;
        }
        .btn-import {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
    }

    /* Import Card */
    .import-card {
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .import-title {
        font-weight: 600;
        color: #92400e;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
    }

    .file-input {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 10px;
        background: white;
        font-size: 0.7rem;
    }

    @media (min-width: 576px) {
        .import-title {
            font-size: 0.9rem;
        }
        .file-input {
            padding: 8px 12px;
            font-size: 0.8rem;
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
        font-size: 0.85rem;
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
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 150px;
    }

    .filter-group label {
        display: block;
        font-size: 0.6rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
    }

    .filter-select {
        width: 100%;
        padding: 8px 10px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.8rem;
        background: white;
    }

    .filter-select:focus {
        border-color: #667eea;
        outline: none;
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.75rem;
    }

    .btn-reset {
        background: #64748b;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.75rem;
        text-decoration: none;
        display: inline-block;
    }

    @media (max-width: 576px) {
        .filter-group {
            min-width: 100%;
        }
        .filter-form {
            flex-direction: column;
        }
        .btn-filter, .btn-reset {
            width: 100%;
            text-align: center;
        }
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
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: #f1f5f9;
    }

    .data-table thead th {
        padding: 10px 12px;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.75rem;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    @media (min-width: 576px) {
        .data-table thead th {
            padding: 12px 16px;
            font-size: 0.8rem;
        }
        .data-table tbody td {
            padding: 12px 16px;
            font-size: 0.85rem;
        }
    }

    /* Mobile Card Styles */
    .absensi-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .absensi-card:hover {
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

    .status-badge-mobile {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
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

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
    }

    @media (min-width: 576px) {
        .status-badge {
            padding: 5px 14px;
            font-size: 0.75rem;
        }
    }

    /* Buttons Action */
    .btn-edit {
        background: #ffc10720;
        color: #ffc107;
        border: 1px solid #ffc10740;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-delete {
        background: #ef444420;
        color: #ef4444;
        border: 1px solid #ef444440;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
    }

    .btn-edit:hover, .btn-delete:hover {
        transform: translateY(-2px);
    }

    .btn-edit:hover {
        background: #ffc107;
        color: white;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }

    @media (min-width: 576px) {
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            font-size: 0.75rem;
        }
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
        font-size: 0.8rem;
        color: #718096;
    }

    /* Footer */
    .footer-copyright {
        text-align: center;
        margin-top: 30px;
        padding: 15px;
        color: rgba(255,255,255,0.7);
        font-size: 0.7rem;
        border-top: 1px solid rgba(255,255,255,0.2);
    }
</style>

<div class="container-custom">
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-calendar-alt me-2"></i> Data Absensi Siswa</h2>
                <p>Kelola dan pantau kehadiran siswa dengan mudah</p>
            </div>
            <a href="{{ route('guru.absensi.create') }}" class="btn-tambah btn text-white">
                <i class="fas fa-plus me-2"></i> Tambah Absensi
            </a>
        </div>
    </div>

    <!-- Import Section -->
    <div class="import-card">
        <div class="import-title">
            <i class="fas fa-file-excel"></i>
            <span>📥 Import Data Absensi dari Excel</span>
        </div>
        <form action="{{ route('guru.absensi.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
            @csrf
            <input type="file" name="file" class="file-input" accept=".xlsx, .xls, .csv" required style="flex: 1;">
            <button type="submit" class="btn-import btn text-white">
                <i class="fas fa-upload me-2"></i> Import
            </button>
        </form>
        <small class="text-muted mt-2 d-block" style="font-size: 0.65rem;">
            <i class="fas fa-info-circle me-1"></i> Format file: Excel (.xlsx, .xls) atau CSV
        </small>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i> Filter Absensi
        </div>
        <form method="GET" action="{{ route('guru.absensi.index') }}" class="filter-form">
            <div class="filter-group">
                <label><i class="fas fa-user-graduate"></i> Pilih Siswa</label>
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
                <label><i class="fas fa-calendar"></i> Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="filter-select" value="{{ request('tanggal_mulai') }}">
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-calendar"></i> Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="filter-select" value="{{ request('tanggal_selesai') }}">
            </div>
            
            <div class="filter-group">
                <label><i class="fas fa-flag-checkered"></i> Status</label>
                <select name="status" class="filter-select">
                    <option value="">-- Semua Status --</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>✅ Hadir</option>
                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>🤒 Sakit</option>
                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>📝 Izin</option>
                    <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>❌ Alpha</option>
                </select>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search me-2"></i> Filter
                </button>
                <a href="{{ route('guru.absensi.index') }}" class="btn-reset">
                    <i class="fas fa-sync-alt me-2"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- DESKTOP TABLE VIEW -->
    <div class="desktop-table">
        <div class="table-container" style="background: white; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensi as $index => $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $a->siswa->nama }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $statusColor = [
                                        'hadir' => '#10b981',
                                        'sakit' => '#f59e0b',
                                        'izin' => '#3b82f6',
                                        'alpha' => '#ef4444'
                                    ][$a->status] ?? '#64748b';
                                @endphp
                                <span class="status-badge" style="background: {{ $statusColor }};">
                                    {{ ucfirst($a->status) }}
                                </span>
                            </td>
                            <td>{{ $a->keterangan ?? '-' }}</td>
                            <td style="text-align: center;">
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <a href="{{ route('guru.absensi.edit', $a->id) }}" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('guru.absensi.destroy', $a->id) }}" method="POST" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete delete-btn" 
                                                data-name="{{ $a->siswa->nama }}" 
                                                data-date="{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>Belum ada data absensi.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MOBILE CARD VIEW -->
    <div class="mobile-cards">
        @forelse($absensi as $index => $a)
        <div class="absensi-card">
            <div class="card-row">
                <span class="card-label"><i class="fas fa-user"></i> Siswa</span>
                <span class="card-value"><strong>{{ $a->siswa->nama }}</strong></span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-calendar"></i> Tanggal</span>
                <span class="card-value">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-flag-checkered"></i> Status</span>
                <span class="card-value">
                    @php
                        $statusColor = [
                            'hadir' => '#10b981',
                            'sakit' => '#f59e0b',
                            'izin' => '#3b82f6',
                            'alpha' => '#ef4444'
                        ][$a->status] ?? '#64748b';
                    @endphp
                    <span class="status-badge-mobile" style="background: {{ $statusColor }};">
                        {{ ucfirst($a->status) }}
                    </span>
                </span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-sticky-note"></i> Keterangan</span>
                <span class="card-value">{{ $a->keterangan ?? '-' }}</span>
            </div>
            <div class="card-actions">
                <a href="{{ route('guru.absensi.edit', $a->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('guru.absensi.destroy', $a->id) }}" method="POST" class="delete-form" style="display: inline; flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn-delete delete-btn" 
                            data-name="{{ $a->siswa->nama }}" 
                            data-date="{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}"
                            style="width: 100%;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>Belum ada data absensi.</p>
            <div class="mt-2">
                <a href="{{ route('guru.absensi.create') }}" class="btn-tambah btn text-white" style="padding: 6px 16px; font-size: 0.7rem;">
                    <i class="fas fa-plus me-2"></i> Tambah Absensi
                </a>
            </div>
        </div>
        @endforelse
    </div>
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
            const tanggal = this.getAttribute('data-date');
            
            Swal.fire({
                title: 'Hapus Data Absensi?',
                html: `Data absensi siswa <strong>${namaSiswa}</strong><br>tanggal <strong>${tanggal}</strong> akan dihapus permanen!`,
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
                        text: 'Sedang menghapus data absensi',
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