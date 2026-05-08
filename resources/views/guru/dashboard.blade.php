@extends('layouts.teacher')

@section('title', 'Dashboard Guru')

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

    /* Welcome Card */
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        color: white;
    }

    .welcome-card h2 {
        color: white;
        font-weight: 700;
        margin-bottom: 8px;
        font-size: 1.3rem;
    }

    .welcome-card p {
        opacity: 0.9;
        margin-bottom: 0;
        font-size: 0.8rem;
    }

    @media (min-width: 576px) {
        .welcome-card {
            padding: 25px;
        }
        .welcome-card h2 {
            font-size: 1.5rem;
        }
        .welcome-card p {
            font-size: 0.85rem;
        }
    }

    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .stat-icon {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.7rem;
    }

    @media (min-width: 576px) {
        .stat-card {
            padding: 20px;
        }
        .stat-icon {
            font-size: 35px;
        }
        .stat-number {
            font-size: 1.8rem;
        }
        .stat-label {
            font-size: 0.75rem;
        }
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .card-header-simple {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        background: white;
    }

    .card-header-simple h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    @media (min-width: 576px) {
        .card-header-simple {
            padding: 20px;
        }
        .card-header-simple h3 {
            font-size: 1.1rem;
        }
    }

    /* Search Input */
    .search-input {
        padding: 6px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.75rem;
        transition: all 0.3s ease;
        width: 180px;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    @media (min-width: 576px) {
        .search-input {
            padding: 8px 12px;
            font-size: 0.8rem;
            width: 220px;
        }
    }

    /* Table */
    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .data-table thead {
        background: #f8fafc;
    }

    .data-table thead th {
        padding: 10px 12px;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.7rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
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

    /* Badge */
    .kelas-badge {
        background: #e0e7ff;
        color: #4338ca;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        display: inline-block;
    }

    @media (min-width: 576px) {
        .kelas-badge {
            padding: 4px 12px;
            font-size: 0.7rem;
        }
    }

    /* Buttons */
    .btn-nilai, .btn-absensi {
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.65rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-nilai {
        background: #3b82f6;
        color: white;
    }

    .btn-nilai:hover {
        background: #2563eb;
        transform: translateY(-2px);
        color: white;
    }

    .btn-absensi {
        background: #10b981;
        color: white;
    }

    .btn-absensi:hover {
        background: #059669;
        transform: translateY(-2px);
        color: white;
    }

    @media (min-width: 576px) {
        .btn-nilai, .btn-absensi {
            padding: 6px 14px;
            font-size: 0.7rem;
            gap: 5px;
        }
    }

    /* Avatar */
    .student-avatar {
        width: 30px;
        height: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .student-avatar i {
        font-size: 14px;
        color: white;
    }

    @media (min-width: 576px) {
        .student-avatar {
            width: 35px;
            height: 35px;
        }
        .student-avatar i {
            font-size: 16px;
        }
    }

    /* Pagination */
    .pagination-wrapper {
        background: white;
        padding: 12px 15px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pagination {
        margin: 0;
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }

    .pagination .page-item .page-link {
        padding: 4px 10px;
        border-radius: 6px;
        color: #4a5568;
        border: 1px solid #e2e8f0;
        font-size: 0.7rem;
    }

    .pagination .page-item .page-link:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .pagination .page-item.active .page-link {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .showing-info {
        font-size: 0.7rem;
        color: #64748b;
    }

    @media (min-width: 576px) {
        .pagination-wrapper {
            padding: 15px 20px;
        }
        .pagination .page-item .page-link {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        .showing-info {
            font-size: 0.8rem;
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

    /* Grid */
    .row.g-3 {
        --bs-gutter-y: 0.75rem;
        --bs-gutter-x: 0.75rem;
    }

    @media (min-width: 768px) {
        .row.g-3 {
            --bs-gutter-y: 1rem;
            --bs-gutter-x: 1rem;
        }
    }
</style>

<div class="container-custom">
    <!-- Welcome Section -->
    <div class="welcome-card">
        <h2>
            <i class="fas fa-chalkboard-user me-2"></i> Dashboard Guru
        </h2>
        <p>Selamat datang di panel guru. Kelola nilai dan absensi siswa dengan mudah.</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-number">{{ $siswa->total() }}</div>
                <div class="stat-label">Total Siswa</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-number">{{ $rataRataNilai ?? '0' }}</div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-number">{{ $persenKehadiran ?? '0' }}%</div>
                <div class="stat-label">Kehadiran</div>
            </div>
        </div>
    </div>

    <!-- Daftar Siswa -->
    <div class="table-card">
        <div class="card-header-simple">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3><i class="fas fa-users me-2"></i> Daftar Siswa</h3>
                <input type="text" id="searchSiswa" class="search-input" placeholder="🔍 Cari nama siswa...">
            </div>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">No</th>
                        <th style="width: 45%">Nama Siswa</th>
                        <th style="width: 20%">Kelas</th>
                        <th style="width: 25%; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="siswaTableBody">
                    @forelse($siswa as $index => $s)
                    <tr>
                        <td>{{ $siswa->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="student-avatar">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <strong>{{ $s->nama }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="kelas-badge">
                                <i class="fas fa-graduation-cap me-1"></i> {{ $s->kelas }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                <a href="{{ route('guru.nilai.index', ['siswa_id' => $s->id]) }}" class="btn-nilai">
                                    <i class="fas fa-edit"></i> Input Nilai
                                </a>
                                <a href="{{ route('guru.absensi.index', ['siswa_id' => $s->id]) }}" class="btn-absensi">
                                    <i class="fas fa-calendar-alt"></i> Input Absensi
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="fas fa-users-slash"></i>
                                <p>Belum ada data siswa.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($siswa->total() > 0)
        <div class="pagination-wrapper">
            <div class="showing-info">
                <i class="fas fa-eye me-1"></i>
                Menampilkan {{ $siswa->firstItem() }} - {{ $siswa->lastItem() }} 
                dari {{ $siswa->total() }} siswa
            </div>
            <div>
                {{ $siswa->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    // Fitur pencarian siswa (client-side)
    const searchInput = document.getElementById('searchSiswa');
    const tableBody = document.getElementById('siswaTableBody');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = tableBody.querySelectorAll('tr');
            
            rows.forEach(row => {
                const namaCell = row.cells[1];
                const namaSiswa = namaCell ? namaCell.textContent.toLowerCase() : '';
                
                if (namaSiswa.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
</script>
@endsection