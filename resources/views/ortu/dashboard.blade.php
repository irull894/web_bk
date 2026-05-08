<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard Orang Tua</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }

        /* Container Responsif */
        .dashboard-container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            padding: 20px;
            margin: 15px;
        }

        @media (min-width: 768px) {
            .dashboard-container {
                padding: 30px;
                margin: 30px auto;
                max-width: 1200px;
            }
        }

        /* Header */
        .header-title {
            color: #4a5568;
            border-left: 5px solid #667eea;
            padding-left: 15px;
        }

        .header-title h2 {
            margin-bottom: 5px;
            font-size: 1.2rem;
        }

        .header-title p {
            margin-bottom: 0;
            font-size: 0.7rem;
        }

        @media (min-width: 576px) {
            .header-title h2 {
                font-size: 1.4rem;
            }
            .header-title p {
                font-size: 0.75rem;
            }
        }

        @media (min-width: 768px) {
            .header-title h2 {
                font-size: 1.6rem;
            }
            .header-title p {
                font-size: 0.8rem;
            }
        }

        /* Profile Section */
        .profile-section {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 5px 12px;
            border-radius: 40px;
            transition: all 0.3s ease;
            background: #f8f9fc;
            border: 1px solid #e2e8f0;
        }

        .profile-name-side {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.75rem;
        }

        .profile-name-side i {
            color: #667eea;
            margin-right: 4px;
        }

        .profile-avatar {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-avatar i {
            font-size: 14px;
            color: white;
        }

        @media (min-width: 576px) {
            .profile-section {
                gap: 10px;
                padding: 6px 15px;
            }
            .profile-name-side {
                font-size: 0.8rem;
            }
            .profile-avatar {
                width: 35px;
                height: 35px;
            }
            .profile-avatar i {
                font-size: 16px;
            }
        }

        /* Welcome Card */
        .card-welcome {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 16px;
            border: none;
            margin-bottom: 20px;
        }

        .card-welcome h4 {
            font-size: 1rem;
        }

        @media (min-width: 576px) {
            .card-welcome h4 {
                font-size: 1.1rem;
            }
        }

        @media (min-width: 768px) {
            .card-welcome h4 {
                font-size: 1.2rem;
            }
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            border: none;
            transition: transform 0.3s ease;
            cursor: pointer;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-icon {
            font-size: 1.3rem;
            color: #667eea;
        }

        .stat-number {
            font-size: 1.3rem;
            font-weight: 700;
            margin-top: 6px;
            margin-bottom: 4px;
            color: #2d3748;
        }

        .stat-card p {
            font-size: 0.65rem;
        }

        @media (min-width: 576px) {
            .stat-icon {
                font-size: 1.6rem;
            }
            .stat-number {
                font-size: 1.5rem;
            }
        }

        @media (min-width: 768px) {
            .stat-icon {
                font-size: 1.8rem;
            }
            .stat-number {
                font-size: 1.8rem;
            }
            .stat-card p {
                font-size: 0.75rem;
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
        .table-container {
            background: white;
            border-radius: 16px;
            overflow-x: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .table {
            margin-bottom: 0;
            min-width: 500px;
        }

        .table thead th {
            background: #667eea;
            color: white;
            font-weight: 600;
            border: none;
            padding: 10px 12px;
            font-size: 0.7rem;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 10px 12px;
            vertical-align: middle;
            color: #4a5568;
            font-size: 0.7rem;
        }

        @media (min-width: 576px) {
            .table thead th {
                padding: 12px 15px;
                font-size: 0.75rem;
            }
            .table tbody td {
                padding: 12px 15px;
                font-size: 0.75rem;
            }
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
            font-size: 0.65rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
        }

        .card-value {
            font-size: 0.75rem;
            font-weight: 500;
            color: #1e293b;
            text-align: right;
        }

        .card-header-card {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-avatar i {
            font-size: 20px;
            color: white;
        }

        .card-name {
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
        }

        .card-actions .btn-detail,
        .card-actions .btn-nilai,
        .card-actions .btn-absensi,
        .card-actions .btn-konseling {
            flex: 1;
            justify-content: center;
            text-align: center;
        }

        /* Badges & Buttons */
        .badge-kelas {
            background: #48bb78;
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 500;
            display: inline-block;
            white-space: nowrap;
        }

        @media (min-width: 576px) {
            .badge-kelas {
                padding: 4px 10px;
                font-size: 0.7rem;
            }
        }

        .btn-detail, .btn-nilai, .btn-absensi, .btn-konseling {
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 0.6rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            text-decoration: none;
            white-space: nowrap;
        }

        @media (min-width: 576px) {
            .btn-detail, .btn-nilai, .btn-absensi, .btn-konseling {
                padding: 4px 12px;
                font-size: 0.65rem;
                gap: 4px;
            }
        }

        .btn-detail { background: #667eea; color: white; border: none; }
        .btn-detail:hover { background: #764ba2; transform: translateY(-2px); color: white; }

        .btn-nilai { background: #4299e1; color: white; }
        .btn-nilai:hover { background: #3182ce; transform: translateY(-2px); color: white; }

        .btn-absensi { background: #48bb78; color: white; }
        .btn-absensi:hover { background: #38a169; transform: translateY(-2px); color: white; }

        .btn-konseling { background: #ed8936; color: white; }
        .btn-konseling:hover { background: #dd6b20; transform: translateY(-2px); color: white; }

        /* Alert */
        .alert-custom {
            border-radius: 12px;
            font-size: 0.65rem;
            padding: 8px 12px;
        }

        @media (min-width: 576px) {
            .alert-custom {
                font-size: 0.7rem;
                padding: 10px 15px;
            }
        }

        footer {
            text-align: center;
            margin-top: 20px;
            color: white;
            padding: 10px;
            font-size: 0.65rem;
        }

        @media (min-width: 576px) {
            footer {
                font-size: 0.7rem;
                padding: 15px;
            }
        }

        /* Modal Responsif */
        .modal-dialog {
            margin: 10px;
        }

        @media (min-width: 576px) {
            .modal-dialog {
                margin: 1.75rem auto;
            }
        }

        .modal-body .table-borderless td {
            padding: 5px;
            font-size: 0.75rem;
        }

        /* Grid spacing */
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
</head>
<body>
    <div class="container-fluid p-0">
        <div class="dashboard-container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 mb-md-4">
                <div class="header-title">
                    <h2><i class="fas fa-chalkboard-user me-2"></i>Dashboard Orang Tua</h2>
                    <p>Pantau perkembangan pendidikan anak Anda</p>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <div class="profile-section" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="profile-name-side">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name ?? 'Orang Tua' }}
                        </div>
                        <div class="profile-avatar">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <i class="fas fa-chevron-down" style="font-size: 10px; color: #a0aec0;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 12px;">
                        <li><h6 class="dropdown-header">
                            <i class="fas fa-user me-2"></i> {{ Auth::user()->name ?? 'Orang Tua' }}
                        </h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger" 
                                onclick="return confirm('Yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </ul>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="card card-welcome shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-8">
                            <h4 class="mb-2"><i class="fas fa-graduation-cap me-2"></i>Selamat Datang!</h4>
                            <p class="mb-0 small">Berikut adalah data anak Anda yang terdaftar di sistem. Pantau terus perkembangan mereka.</p>
                        </div>
                        <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                            <i class="fas fa-children fa-2x fa-md-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-sm-4">
                    <div class="card stat-card shadow-sm text-center h-100">
                        <div class="card-body p-2 p-sm-3">
                            <i class="fas fa-users stat-icon"></i>
                            <div class="stat-number">{{ count($siswa) }}</div>
                            <p class="text-muted mb-0 small">Total Anak</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-4">
                    <div class="card stat-card shadow-sm text-center h-100">
                        <div class="card-body p-2 p-sm-3">
                            <i class="fas fa-star stat-icon"></i>
                            <div class="stat-number">85</div>
                            <p class="text-muted mb-0 small">Rata-rata Nilai</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-sm-4">
                    <div class="card stat-card shadow-sm text-center h-100">
                        <div class="card-body p-2 p-sm-3">
                            <i class="fas fa-calendar-alt stat-icon"></i>
                            <div class="stat-number">92%</div>
                            <p class="text-muted mb-0 small">Kehadiran</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Anak -->
            <h4 class="mb-3 fs-6 fw-bold"><i class="fas fa-table me-2 text-primary"></i>Data Anak</h4>

            <!-- DESKTOP TABLE VIEW -->
            <div class="desktop-table">
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user me-1"></i> Nama</th>
                                    <th><i class="fas fa-book me-1"></i> Kelas</th>
                                    <th><i class="fas fa-id-card me-1"></i> NISN</th>
                                    <th><i class="fas fa-cogs me-1"></i> Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="siswaTableBodyDesktop">
                                @forelse($siswa as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->nama }}</strong>
                                        @if($item->nama_panggilan)
                                            <br><small class="text-muted">{{ $item->nama_panggilan }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-kelas">
                                            <i class="fas fa-graduation-cap me-1"></i>{{ $item->kelas }}
                                        </span>
                                    </td>
                                    <td>
                                        <code>{{ $item->nis }}</code>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-detail btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $loop->index }}">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </button>
                                            <a href="/ortu/nilai/{{ $item->id }}" class="btn-nilai btn-sm">
                                                <i class="fas fa-book me-1"></i> Nilai
                                            </a>
                                            <a href="/ortu/absensi/{{ $item->id }}" class="btn-absensi btn-sm">
                                                <i class="fas fa-calendar me-1"></i> Absensi
                                            </a>
                                            <a href="/ortu/konseling/{{ $item->id }}" class="btn-konseling btn-sm">
                                                <i class="fas fa-notes-medical me-1"></i> Konseling
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-user-graduate fa-3x text-muted mb-2 d-block"></i>
                                        <h5 class="text-muted fs-6">Belum ada data anak</h5>
                                        <p class="text-muted small">Silakan hubungi admin sekolah untuk menambahkan data anak Anda.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MOBILE CARD VIEW -->
            <div class="mobile-cards" id="siswaCardBody">
                @forelse($siswa as $item)
                <div class="siswa-card" data-nama="{{ strtolower($item->nama) }}">
                    <div class="card-header-card">
                        <div class="card-avatar">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="card-name">
                            {{ $item->nama }}
                            @if($item->nama_panggilan)
                                <br><small class="text-muted">{{ $item->nama_panggilan }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="card-row">
                        <span class="card-label"><i class="fas fa-book"></i> Kelas</span>
                        <span class="card-value">{{ $item->kelas }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label"><i class="fas fa-id-card"></i> NISN</span>
                        <span class="card-value"><code>{{ $item->nis }}</code></span>
                    </div>
                    <div class="card-actions">
                        <button class="btn-detail btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $loop->index }}">
                            <i class="fas fa-eye me-1"></i>Detail
                        </button>
                        <a href="/ortu/nilai/{{ $item->id }}" class="btn-nilai btn-sm">
                            <i class="fas fa-book me-1"></i> Nilai
                        </a>
                        <a href="/ortu/absensi/{{ $item->id }}" class="btn-absensi btn-sm">
                            <i class="fas fa-calendar me-1"></i> Absensi
                        </a>
                        <a href="/ortu/konseling/{{ $item->id }}" class="btn-konseling btn-sm">
                            <i class="fas fa-notes-medical me-1"></i> Konseling
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="fas fa-user-graduate fa-3x text-muted mb-2 d-block"></i>
                    <h5 class="text-muted fs-6">Belum ada data anak</h5>
                    <p class="text-muted small">Silakan hubungi admin sekolah untuk menambahkan data anak Anda.</p>
                </div>
                @endforelse
            </div>

            <!-- Informasi Tambahan -->
            <div class="row g-3 mt-3">
                <div class="col-12 col-md-6">
                    <div class="alert alert-info alert-custom border-0 mb-0" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Data diperbarui secara real-time.
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="alert alert-warning alert-custom border-0 mb-0" role="alert">
                        <i class="fas fa-envelope me-2"></i>
                        <strong>Butuh Bantuan?</strong> Hubungi pihak sekolah.
                    </div>
                </div>
            </div>
        </div>
        
        <footer>
            <p class="mb-0">&copy; {{ date('Y') }} BK SCHOOL. All rights reserved.</p>
        </footer>
    </div>

    <!-- Modal Detail untuk setiap siswa -->
    @foreach($siswa as $index => $item)
    <div class="modal fade" id="detailModal{{ $index }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white py-2 py-sm-3">
                    <h5 class="modal-title fs-6 fs-sm-5">
                        <i class="fas fa-user-graduate me-2"></i>Detail Data Siswa
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3 p-sm-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-3x fa-sm-4x text-primary"></i>
                    </div>
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%"><strong>Nama Lengkap</strong></td>
                            <td>: {{ $item->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kelas</strong></td>
                            <td>: {{ $item->kelas }}</td>
                        </tr>
                        <tr>
                            <td><strong>NISN</strong></td>
                            <td>: {{ $item->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
                            <td>: {{ $item->jenis_kelamin ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tempat, Tanggal Lahir</strong></td>
                            <td>: {{ $item->tempat_lahir ?? '-' }}, {{ $item->tanggal_lahir ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>: {{ $item->alamat ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer py-2 py-sm-3">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <a href="/ortu/nilai/{{ $item->id }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-book me-1"></i>Lihat Nilai
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>