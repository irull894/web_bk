<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard Guru BK</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }

        .dashboard-container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
            margin: 0 auto;
            max-width: 1200px;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(45deg);
        }

        .dashboard-body {
            padding: 20px;
        }

        /* Filter Card */
        .filter-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .filter-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 6px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-label i {
            margin-right: 6px;
            color: #667eea;
        }

        .form-select-custom, .form-input-custom {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s ease;
            background-color: white;
            width: 100%;
            font-size: 0.8rem;
        }

        .form-select-custom:focus, .form-input-custom:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Stat Card */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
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
        }

        .stat-label {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 5px;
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
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table-custom {
            margin-bottom: 0;
            width: 100%;
        }

        .table-custom thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            padding: 12px 15px;
            border: none;
            font-size: 0.8rem;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-custom tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            font-size: 0.8rem;
        }

        /* Student Info Cell */
        .student-name {
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 32px;
            height: 32px;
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

        /* Badge Kelas */
        .kelas-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-block;
        }

        /* Buttons */
        .btn-input, .btn-riwayat {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-input {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }

        .btn-riwayat {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .btn-input:hover, .btn-riwayat:hover {
            transform: translateY(-2px);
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

        .card-avatar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-avatar .avatar-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-avatar .avatar-icon i {
            font-size: 20px;
            color: white;
        }

        .card-avatar .card-name {
            font-weight: 700;
            font-size: 1rem;
            color: #1e293b;
        }

        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            padding-top: 10px;
        }

        .card-actions .btn-input,
        .card-actions .btn-riwayat {
            flex: 1;
            justify-content: center;
        }

        /* Pagination */
        .pagination-wrapper {
            background: #f8fafc;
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
            padding: 5px 10px;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }

        .showing-info {
            font-size: 0.7rem;
            color: #64748b;
        }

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
        }

        /* User Info */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.15);
            padding: 5px 15px 5px 10px;
            border-radius: 40px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar i {
            font-size: 14px;
            color: white;
        }

        .user-name {
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 14px;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Footer */
        .footer-copyright {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            color: rgba(255,255,255,0.7);
            font-size: 0.7rem;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        @media (max-width: 576px) {
            .dashboard-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            .header-left .d-flex {
                justify-content: center;
            }
            .header-right {
                justify-content: center;
                flex-wrap: wrap;
            }
            .user-name {
                display: none;
            }
            .stat-number {
                font-size: 1.2rem;
            }
            .stat-icon {
                font-size: 24px;
            }
            .stat-card {
                padding: 10px;
            }
        }
        .dashboard-header {
    position: relative;
    z-index: 1;
}

.dashboard-header::before {
    pointer-events: none;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-container">
            <!-- Header -->
            <div class="dashboard-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="header-left">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-hand-holding-heart fa-2x"></i>
                            <div>
                                <h3 class="mb-0" style="font-size: 1.2rem;">
                                    <i class="fas fa-chalkboard-user me-2"></i>Dashboard Guru BK
                                </h3>
                                <p class="mb-0 mt-1 opacity-75 small">Sistem Informasi Bimbingan & Konseling</p>
                            </div>
                        </div>
                    </div>
                    <div class="header-right d-flex align-items-center gap-3">
                        <div>
                            <span class="badge bg-light text-dark p-2" style="font-size: 0.7rem;">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ now()->isoFormat('dddd, D MMMM YYYY') }}
                            </span>
                        </div>
                       
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <span class="user-name">{{ Auth::user()->name ?? 'Guru BK' }}</span>
                            <form method="POST" action="{{ route('logout') }}" id="logoutForm" class="d-inline">
                                @csrf
                                <button type="button" class="btn-logout" id="logoutBtn">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                       
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="dashboard-body">
                @php
                    $totalSiswa = $siswa->total();
                    $totalKelas = $listKelas->count();
                    $kelasTerpilih = $kelas ?: 'Semua Kelas';
                @endphp

                <!-- Statistik Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users fa-2x" style="color: #667eea;"></i>
                            </div>
                            <div class="stat-number">{{ $totalSiswa }}</div>
                            <div class="stat-label">Total Siswa</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-book fa-2x" style="color: #48bb78;"></i>
                            </div>
                            <div class="stat-number">{{ $totalKelas }}</div>
                            <div class="stat-label">Total Kelas</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-filter fa-2x" style="color: #ed8936;"></i>
                            </div>
                            <div class="stat-number" style="font-size: 0.9rem;">{{ $kelasTerpilih }}</div>
                            <div class="stat-label">Filter Aktif</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Form -->
                <div class="filter-card">
                    <form method="GET" action="{{ url('/bk') }}" id="filterForm">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5 col-sm-12">
                                <label class="filter-label">
                                    <i class="fas fa-filter"></i>Filter Berdasarkan Kelas
                                </label>
                                <select name="kelas" class="form-select form-select-custom" onchange="this.form.submit()">
                                    <option value="">-- Semua Kelas --</option>
                                    @foreach($listKelas as $k)
                                        <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>
                                            📚 {{ $k }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <label class="filter-label">
                                    <i class="fas fa-search"></i>Cepat Cari
                                </label>
                                <input type="text" id="searchInput" class="form-input-custom" placeholder="Ketik nama siswa...">
                            </div>
                            <div class="col-md-3 col-sm-12">
                                <button type="button" id="resetFilter" class="btn btn-secondary w-100" style="border-radius: 8px; padding: 8px; font-size: 0.75rem;">
                                    <i class="fas fa-sync-alt me-2"></i>Reset Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- DESKTOP TABLE VIEW -->
                <div class="desktop-table">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th style="width: 50%"><i class="fas fa-user"></i> Nama</th>
                                        <th style="width: 25%"><i class="fas fa-book"></i> Kelas</th>
                                        <th style="width: 25%"><i class="fas fa-cogs"></i> Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="siswaTableBodyDesktop">
                                    @forelse($siswa as $s)
                                    <tr>
                                        <td>
                                            <div class="student-name">
                                                <div class="student-avatar">
                                                    <i class="fas fa-user-graduate"></i>
                                                </div>
                                                {{ $s->nama }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="kelas-badge">
                                                <i class="fas fa-graduation-cap me-1"></i>{{ $s->kelas }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ url('/bk/create/' . $s->id) }}" class="btn-input">
                                                    <i class="fas fa-plus-circle me-1"></i>Input
                                                </a>
                                                <a href="{{ url('/bk/show/' . $s->id) }}" class="btn-riwayat">
                                                    <i class="fas fa-history me-1"></i>Riwayat
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            <i class="fas fa-folder-open fa-3x text-muted mb-2 d-block"></i>
                                            <h5>Tidak Ada Data Siswa</h5>
                                            <p class="text-muted small">Belum terdapat data siswa untuk kelas yang dipilih</p>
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

                <!-- MOBILE CARD VIEW -->
                <div class="mobile-cards">
                    @forelse($siswa as $s)
                    <div class="siswa-card" data-nama="{{ strtolower($s->nama) }}">
                        <div class="card-avatar">
                            <div class="avatar-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="card-name">{{ $s->nama }}</div>
                        </div>
                        <div class="card-row">
                            <span class="card-label"><i class="fas fa-book"></i> Kelas</span>
                            <span class="card-value">{{ $s->kelas }}</span>
                        </div>
                        <div class="card-actions">
                            <a href="{{ url('/bk/create/' . $s->id) }}" class="btn-input">
                                <i class="fas fa-plus-circle me-1"></i>Input
                            </a>
                            <a href="{{ url('/bk/show/' . $s->id) }}" class="btn-riwayat">
                                <i class="fas fa-history me-1"></i>Riwayat
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state text-center py-4">
                        <i class="fas fa-folder-open fa-3x text-muted mb-2"></i>
                        <h5 class="text-muted">Tidak Ada Data Siswa</h5>
                        <p class="text-muted small">Belum terdapat data siswa untuk kelas yang dipilih</p>
                    </div>
                    @endforelse
                    
                    @if($siswa->total() > 0)
                    <div class="pagination-wrapper mt-3" style="background: transparent; border-top: none;">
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
        </div>
    </div>

    <!-- Footer Copyright -->
    <div class="footer-copyright">
        <p>&copy; {{ date('Y') }} BK SCHOOL. All rights reserved.</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter tabel berdasarkan input pencarian untuk Desktop
        const searchInput = document.getElementById('searchInput');
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchValue = this.value.toLowerCase();
                
                // Untuk Desktop
                const desktopRows = document.querySelectorAll('#siswaTableBodyDesktop tr');
                desktopRows.forEach(row => {
                    const namaSiswa = row.cells[0]?.textContent.toLowerCase() || '';
                    if (namaSiswa.includes(searchValue)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Untuk Mobile
                const mobileCards = document.querySelectorAll('.siswa-card');
                mobileCards.forEach(card => {
                    const namaSiswa = card.getAttribute('data-nama') || '';
                    if (namaSiswa.includes(searchValue)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }

        // Reset filter
        const resetBtn = document.getElementById('resetFilter');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                // Reset kelas filter
                const kelasSelect = document.querySelector('select[name="kelas"]');
                if (kelasSelect) kelasSelect.value = '';
                document.getElementById('filterForm').submit();
            });
        }

        // Logout
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Yakin ingin logout?',
                    text: 'Anda akan keluar dari sistem!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '<i class="fas fa-sign-out-alt me-2"></i>Ya, Logout!',
                    cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Sedang logout...',
                            text: 'Mohon tunggu sebentar',
                            icon: 'info',
                            showConfirmButton: false,
                            didOpen: () => { Swal.showLoading(); }
                        });
                        setTimeout(() => {
                            document.getElementById('logoutForm').submit();
                        }, 500);
                    }
                });
            });
        }
    </script>
</body>
</html>