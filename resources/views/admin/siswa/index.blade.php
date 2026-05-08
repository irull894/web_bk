@extends('layouts.app')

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
        font-size: 0.75rem;
    }

    @media (min-width: 768px) {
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 0.75rem;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        color: white;
    }

    @media (min-width: 576px) {
        .btn-tambah {
            padding: 10px 25px;
            font-size: 0.85rem;
        }
    }

    /* Filter Card */
    .filter-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    @media (min-width: 576px) {
        .filter-card {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .filter-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-title i {
        color: #667eea;
    }

    .filter-controls form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    @media (min-width: 576px) {
        .filter-controls form {
            flex-direction: row;
            align-items: center;
        }
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-group label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #4a5568;
    }

    .filter-input {
        padding: 8px 12px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.8rem;
        background: white;
        min-width: 180px;
    }

    .filter-input:focus {
        border-color: #667eea;
        outline: none;
    }

    .btn-filter, .btn-reset {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 500;
        text-align: center;
        border: none;
        cursor: pointer;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-reset {
        background: #64748b;
    }

    .btn-filter:hover, .btn-reset:hover {
        transform: translateY(-2px);
    }

    /* Active Filter */
    .active-filter-container {
        background: #eff6ff;
        border-radius: 10px;
        padding: 10px 15px;
        margin-bottom: 20px;
    }

    .active-filter {
        background: #e0e7ff;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #4f46e5;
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
    .table-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

    .table-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-header h6 {
        font-weight: 700;
        color: #667eea;
        margin: 0;
        font-size: 0.9rem;
    }

    .info-badge {
        background: #e0e7ff;
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 0.7rem;
        color: #4f46e5;
        font-weight: 600;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: #f8fafc;
    }

    .data-table thead th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.8rem;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Badge */
    .badge-nis {
        background: #edf2f7;
        color: #4a5568;
        padding: 4px 10px;
        border-radius: 20px;
        font-family: monospace;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .kelas-badge {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        color: #667eea;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }

    /* Buttons Action */
    .btn-edit, .btn-delete {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        border: 1px solid transparent;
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
    .siswa-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .siswa-card:hover {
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

    /* Pagination */
    .pagination-container {
        background: white;
        padding: 12px 15px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .showing-info {
        font-size: 0.7rem;
        color: #64748b;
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

    .empty-state h5 {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 5px;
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
        color: rgba(41, 14, 14, 0.7);
        font-size: 0.7rem;
        border-top: 1px solid rgba(36, 14, 14, 0.2);
    }
</style>

<div class="container-custom">
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-user-graduate me-2"></i>Data Siswa</h2>
                <p>Kelola data seluruh siswa yang terdaftar di sekolah</p>
            </div>
            <a href="/admin/siswa/create" class="btn-tambah">
                <i class="fas fa-plus me-2"></i> Tambah Siswa
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i> Filter Data
        </div>
        
        <div class="filter-controls">
            <form method="GET" action="/admin/siswa" class="d-flex flex-wrap gap-2">
                <div class="filter-group">
                    <label><i class="fas fa-book me-1"></i>Kelas:</label>
                    <input type="text" 
                           name="kelas" 
                           class="filter-input" 
                           placeholder="Cth: 10, 11, 12..." 
                           value="{{ request('kelas') }}">
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="/admin/siswa" class="btn-reset">
                        <i class="fas fa-sync-alt me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Filter -->
    @if(request('kelas'))
    <div class="active-filter-container">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span style="font-weight: 600; font-size: 0.7rem;"><i class="fas fa-filter me-1"></i>Filter aktif:</span>
            <span class="active-filter"><i class="fas fa-book"></i> Kelas {{ request('kelas') }}</span>
        </div>
    </div>
    @endif

    <!-- DESKTOP TABLE VIEW -->
    <div class="desktop-table">
        <div class="table-card">
            <div class="table-header">
                <h6><i class="fas fa-table me-2"></i>Daftar Seluruh Siswa</h6>
                @if($data->total() > 0)
                    <span class="info-badge">
                        <i class="fas fa-users me-1"></i> {{ $data->total() }} Siswa
                    </span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Orang Tua</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $siswa)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-user-graduate text-primary"></i>
                                    <strong>{{ $siswa->nama }}</strong>
                                </div>
                            </td>
                            <td><span class="badge-nis">{{ $siswa->nis }}</span></td>
                            <td><span class="kelas-badge">{{ $siswa->kelas }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="fas fa-user-circle text-muted"></i>
                                    <span>{{ $siswa->orangTua->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="/admin/siswa/{{ $siswa->id }}/edit" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="/admin/siswa/{{ $siswa->id }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete delete-btn" data-name="{{ $siswa->nama }}" data-id="{{ $siswa->id }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($data->isEmpty())
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                <h5>Belum Ada Data Siswa</h5>
                                <p>Silakan tambahkan data siswa melalui tombol "Tambah Siswa"</p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            @if($data->total() > 0)
            <div class="pagination-container">
                <div class="showing-info">
                    <i class="fas fa-eye me-1"></i>
                    Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} 
                    dari {{ $data->total() }} data
                </div>
                <div>
                    {{ $data->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- MOBILE CARD VIEW -->
    <div class="mobile-cards">
        @forelse($data as $siswa)
        <div class="siswa-card">
            <div class="card-row">
                <span class="card-label"><i class="fas fa-user"></i> Nama</span>
                <span class="card-value"><strong>{{ $siswa->nama }}</strong></span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-id-card"></i> NIS</span>
                <span class="card-value">{{ $siswa->nis }}</span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-book"></i> Kelas</span>
                <span class="card-value">{{ $siswa->kelas }}</span>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-user-friends"></i> Orang Tua</span>
                <span class="card-value">{{ $siswa->orangTua->name ?? '-' }}</span>
            </div>
            <div class="card-actions">
                <a href="/admin/siswa/{{ $siswa->id }}/edit" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="/admin/siswa/{{ $siswa->id }}" method="POST" class="delete-form" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn-delete delete-btn" data-name="{{ $siswa->nama }}" data-id="{{ $siswa->id }}" style="width: 100%;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state text-center">
            <i class="fas fa-folder-open"></i>
            <h5>Belum Ada Data Siswa</h5>
            <p>Silakan tambahkan data siswa melalui tombol "Tambah Siswa"</p>
        </div>
        @endforelse
        
        @if($data->total() > 0)
        <div class="pagination-container mt-3" style="background: transparent; border-top: none;">
            <div class="showing-info">
                <i class="fas fa-eye me-1"></i>
                Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} 
                dari {{ $data->total() }} data
            </div>
            <div>
                {{ $data->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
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
            
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Data siswa "${namaSiswa}" akan dihapus secara permanen!`,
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
                        text: 'Sedang menghapus data siswa',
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