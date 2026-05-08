@extends('layouts.app')

@section('content')
<style>
    /* Additional custom styles */
    .border-left-primary {
        border-left: 4px solid #4e73df;
    }
    .border-left-success {
        border-left: 4px solid #1cc88a;
    }
    .border-left-info {
        border-left: 4px solid #36b9cc;
    }
    .border-left-warning {
        border-left: 4px solid #f6c23e;
    }
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .welcome-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .welcome-icon i {
        font-size: 24px;
        color: white;
    }
    .stat-number {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 0;
        color: #5a5c69;
    }
    .stat-title {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #4e73df;
    }
    
    /* Quick Actions */
    .quick-action-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        cursor: pointer;
    }
    .quick-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .quick-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Info Cards */
    .info-card {
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .info-card:hover {
        transform: translateY(-3px);
    }
    
    @media (max-width: 768px) {
        .stat-number {
            font-size: 22px;
        }
        .quick-icon {
            width: 45px;
            height: 45px;
        }
    }
</style>

<div class="container py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div class="d-flex align-items-center gap-3 mb-3 mb-md-0">
            <div class="welcome-icon">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div>
                <h1 class="fw-bold h3 mb-0 text-gray-800">Dashboard Admin</h1>
                <p class="text-muted mb-0">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>! Berikut ringkasan hari ini.</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards (Hanya 2 yang ada datanya) -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card stat-card shadow h-100 border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="stat-title mb-1">TOTAL USERS</h6>
                            <p class="stat-number mb-0">{{ $totalUsers }}</p>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10">
                            <i class="fas fa-users text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card shadow h-100 border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="stat-title mb-1 text-success">TOTAL SISWA</h6>
                            <p class="stat-number mb-0">{{ $totalSiswa }}</p>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10">
                            <i class="fas fa-user-graduate text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card quick-action-card shadow text-center p-3" onclick="window.location.href='{{ route('admin.siswa') }}'">
                <div class="quick-icon bg-primary bg-opacity-10 mx-auto mb-2">
                    <i class="fas fa-user-graduate fa-2x text-primary"></i>
                </div>
                <h6 class="mb-0">Data Siswa</h6>
                <small class="text-muted">Kelola siswa</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card quick-action-card shadow text-center p-3" onclick="window.location.href='{{ route('admin.user') }}'">
                <div class="quick-icon bg-success bg-opacity-10 mx-auto mb-2">
                    <i class="fas fa-users fa-2x text-success"></i>
                </div>
                <h6 class="mb-0">Data User</h6>
                <small class="text-muted">Kelola user</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card quick-action-card shadow text-center p-3" onclick="window.location.href='/admin/siswa/create'">
                <div class="quick-icon bg-info bg-opacity-10 mx-auto mb-2">
                    <i class="fas fa-plus-circle fa-2x text-info"></i>
                </div>
                <h6 class="mb-0">Tambah Siswa</h6>
                <small class="text-muted">Tambah data siswa</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card quick-action-card shadow text-center p-3" onclick="window.location.href='/admin/user/create'">
                <div class="quick-icon bg-warning bg-opacity-10 mx-auto mb-2">
                    <i class="fas fa-user-plus fa-2x text-warning"></i>
                </div>
                <h6 class="mb-0">Tambah User</h6>
                <small class="text-muted">Tambah user baru</small>
            </div>
        </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow h-100 info-card">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                        <span class="text-muted">Nama Aplikasi</span>
                        <span class="fw-bold">BK SCHOOL</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                        <span class="text-muted">Versi</span>
                        <span class="fw-bold">1.0.0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                        <span class="text-muted">Framework</span>
                        <span class="fw-bold">Laravel {{ Illuminate\Foundation\Application::VERSION }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                        <span class="text-muted">PHP Version</span>
                        <span class="fw-bold">{{ PHP_VERSION }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Database</span>
                        <span class="fw-bold">MySQL</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100 info-card">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-alt me-2"></i>Informasi Login
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="display-4 fw-bold text-primary">{{ now()->format('d') }}</div>
                        <h5 class="mb-0">{{ now()->isoFormat('MMMM Y') }}</h5>
                        <p class="text-muted">{{ now()->isoFormat('dddd') }}</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Login sebagai</span>
                        <span class="fw-bold text-primary">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">Role</span>
                        <span class="fw-bold text-primary">{{ ucfirst(Auth::user()->role) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">Email</span>
                        <span class="fw-bold text-primary">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">Login Terakhir</span>
                        <span class="fw-bold text-primary">{{ now()->format('H:i:s') }} WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Optional: Add click handlers for quick actions
    document.querySelectorAll('.quick-action-card').forEach(card => {
        card.addEventListener('click', function() {
            // Already handled by onclick
        });
    });
</script>
@endsection