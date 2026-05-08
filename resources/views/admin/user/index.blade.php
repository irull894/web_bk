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
            font-size: 1.5rem;
        }
        .page-header p {
            font-size: 0.85rem;
        }
    }

    /* Buttons */
    .btn-tambah {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 0.75rem;
        color: white;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(72, 187, 120, 0.3);
        color: white;
    }

    @media (min-width: 576px) {
        .btn-tambah {
            padding: 10px 25px;
            font-size: 0.85rem;
        }
    }

    /* Stats Summary */
    .stats-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .stat-badge {
        background: white;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 500;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    @media (min-width: 576px) {
        .stat-badge {
            padding: 8px 18px;
            font-size: 0.8rem;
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
    .table-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: #f8f9fc;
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

    /* User Avatar */
    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-name {
        font-weight: 600;
        color: #2d3748;
    }

    .user-email {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .user-email i {
        color: #a0aec0;
        font-size: 0.8rem;
    }

    /* Badge Roles */
    .badge-role {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .badge-admin {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
    }

    .badge-guru {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
    }

    .badge-orangtua {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }

    .badge-default {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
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

    .action-group {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    /* Mobile Card Styles */
    .user-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .user-card:hover {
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

    .card-avatar {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-avatar img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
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
        color: rgba(0, 0, 0, 0.7);
        font-size: 0.7rem;
        border-top: 1px solid rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container-custom">
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-users-cog me-2"></i>Manajemen User</h2>
                <p>Kelola hak akses dan akun pengguna sistem</p>
            </div>
            <a href="/admin/user/create" class="btn-tambah">
                <i class="fas fa-plus-circle me-2"></i> Tambah User
            </a>
        </div>
    </div>

    <!-- Stats Summary -->
    @php
        $totalUsers = $data->total();
        $adminCount = $data->where('role', 'admin')->count();
        $guruCount = $data->where('role', 'guru')->count();
        $ortuCount = $data->where('role', 'orang_tua')->count();
    @endphp
    
    <div class="stats-summary">
        <div class="stat-badge">
            <i class="fas fa-users text-primary"></i>
            <strong>Total: {{ $totalUsers }}</strong>
        </div>
        <div class="stat-badge">
            <i class="fas fa-user-shield text-danger"></i>
            Admin: {{ $adminCount }}
        </div>
        <div class="stat-badge">
            <i class="fas fa-chalkboard-user text-info"></i>
            Guru: {{ $guruCount }}
        </div>
        <div class="stat-badge">
            <i class="fas fa-user-friends text-success"></i>
            Orang Tua: {{ $ortuCount }}
        </div>
    </div>

    <!-- DESKTOP TABLE VIEW -->
    <div class="desktop-table">
        <div class="table-card">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="px-3">Nama</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="px-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=667eea&color=fff&bold=true&size=35" 
                                         class="user-avatar" 
                                         alt="{{ $item->name }}">
                                    <span class="user-name">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="user-email">
                                    <i class="fas fa-envelope"></i>
                                    <span>{{ $item->email }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->role == 'admin')
                                    <span class="badge-role badge-admin">
                                        <i class="fas fa-user-shield"></i> Admin
                                    </span>
                                @elseif($item->role == 'guru')
                                    <span class="badge-role badge-guru">
                                        <i class="fas fa-chalkboard-user"></i> Guru
                                    </span>
                                @elseif($item->role == 'orang_tua')
                                    <span class="badge-role badge-orangtua">
                                        <i class="fas fa-user-friends"></i> Orang Tua
                                    </span>
                                @else
                                    <span class="badge-role badge-default">
                                        <i class="fas fa-user"></i> {{ ucfirst($item->role) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="action-group">
                                    <a href="/admin/user/{{ $item->id }}/edit" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="/admin/user/{{ $item->id }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete delete-btn" 
                                                data-name="{{ $item->name }}" 
                                                data-role="{{ $item->role }}"
                                                data-id="{{ $item->id }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="fas fa-users-slash"></i>
                                <h5>Belum Ada Data User</h5>
                                <p>Silakan tambahkan user melalui tombol "Tambah User"</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($data->total() > 0)
            <div class="pagination-container">
                <div class="showing-info">
                    <i class="fas fa-eye me-1"></i>
                    Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} 
                    dari {{ $data->total() }} user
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
        @forelse($data as $item)
        <div class="user-card">
            <div class="card-avatar mb-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($item->name) }}&background=667eea&color=fff&bold=true&size=45" alt="{{ $item->name }}">
                <div>
                    <div class="fw-bold">{{ $item->name }}</div>
                    @if($item->role == 'admin')
                        <span class="badge-role badge-admin" style="font-size: 0.6rem; padding: 2px 10px;">Admin</span>
                    @elseif($item->role == 'guru')
                        <span class="badge-role badge-guru" style="font-size: 0.6rem; padding: 2px 10px;">Guru</span>
                    @elseif($item->role == 'orang_tua')
                        <span class="badge-role badge-orangtua" style="font-size: 0.6rem; padding: 2px 10px;">Orang Tua</span>
                    @else
                        <span class="badge-role badge-default" style="font-size: 0.6rem; padding: 2px 10px;">{{ ucfirst($item->role) }}</span>
                    @endif
                </div>
            </div>
            <div class="card-row">
                <span class="card-label"><i class="fas fa-envelope"></i> Email</span>
                <span class="card-value">{{ $item->email }}</span>
            </div>
            <div class="card-actions">
                <a href="/admin/user/{{ $item->id }}/edit" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="/admin/user/{{ $item->id }}" method="POST" class="delete-form" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn-delete delete-btn" 
                            data-name="{{ $item->name }}" 
                            data-role="{{ $item->role }}"
                            data-id="{{ $item->id }}"
                            style="width: 100%;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state text-center">
            <i class="fas fa-users-slash"></i>
            <h5>Belum Ada Data User</h5>
            <p>Silakan tambahkan user melalui tombol "Tambah User"</p>
        </div>
        @endforelse
        
        @if($data->total() > 0)
        <div class="pagination-container mt-3" style="background: transparent; border-top: none;">
            <div class="showing-info">
                <i class="fas fa-eye me-1"></i>
                Menampilkan {{ $data->firstItem() }} - {{ $data->lastItem() }} 
                dari {{ $data->total() }} user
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
            const userName = this.getAttribute('data-name');
            const userRole = this.getAttribute('data-role');
            
            let roleText = '';
            if (userRole === 'admin') roleText = 'Admin';
            else if (userRole === 'guru') roleText = 'Guru';
            else if (userRole === 'orang_tua') roleText = 'Orang Tua';
            else roleText = userRole;
            
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                html: `User <strong>${userName}</strong> (${roleText}) akan dihapus secara permanen!`,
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
                        text: 'Sedang menghapus data user',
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