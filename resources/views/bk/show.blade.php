<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Riwayat Konseling - {{ $siswa->nama }}</title>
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
        
        .riwayat-container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .riwayat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
        }
        
        .riwayat-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(45deg);
        }
        
        .riwayat-body {
            padding: 20px;
        }
        
        /* Student Card */
        .student-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        
        .student-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .student-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .student-avatar i {
            font-size: 24px;
            color: white;
        }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .form-label-custom {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 6px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-select-custom {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.8rem;
        }
        
        .form-select-custom:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-size: 0.75rem;
        }
        
        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-reset {
            background: #64748b;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-size: 0.75rem;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-reset:hover {
            background: #475569;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-size: 0.75rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-back:hover {
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        /* Stat Card */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            height: 100%;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 0.65rem;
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
            padding: 10px 12px;
            border: none;
            font-size: 0.75rem;
        }
        
        .table-custom tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }
        
        .table-custom tbody td {
            padding: 10px 12px;
            vertical-align: middle;
            font-size: 0.75rem;
        }
        
        .tanggal-cell {
            font-weight: 600;
            color: #4a5568;
            white-space: nowrap;
        }
        
        .tanggal-cell small {
            font-weight: normal;
            font-size: 0.65rem;
            color: #94a3b8;
        }
        
        .masalah-text {
            background: #fee2e2;
            padding: 6px 10px;
            border-radius: 8px;
            margin-bottom: 0;
            font-size: 0.7rem;
            line-height: 1.4;
        }
        
        .solusi-text {
            background: #d1fae5;
            padding: 6px 10px;
            border-radius: 8px;
            margin-bottom: 0;
            font-size: 0.7rem;
            line-height: 1.4;
        }
        
        /* Mobile Card Styles */
        .konseling-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        
        .konseling-card:hover {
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
        
        .card-problem {
            background: #fee2e2;
            padding: 10px;
            border-radius: 8px;
            margin: 8px 0;
        }
        
        .card-solution {
            background: #d1fae5;
            padding: 10px;
            border-radius: 8px;
            margin: 8px 0;
        }
        
        .card-problem p, .card-solution p {
            margin: 0;
            font-size: 0.7rem;
            line-height: 1.4;
        }
        
        .card-title {
            font-size: 0.65rem;
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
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
        
        .filter-info {
            background: #e0f2fe;
            border-radius: 10px;
            padding: 8px 15px;
            margin-bottom: 20px;
            font-size: 0.7rem;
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
            .riwayat-body {
                padding: 15px;
            }
            .student-avatar {
                width: 45px;
                height: 45px;
            }
            .student-avatar i {
                font-size: 20px;
            }
            .stat-number {
                font-size: 1.2rem;
            }
            .btn-filter, .btn-reset, .btn-back {
                padding: 6px 16px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="riwayat-container">
            <!-- Header -->
            <div class="riwayat-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-hand-holding-heart fa-2x"></i>
                            <div>
                                <h3 class="mb-0" style="font-size: 1.2rem;">
                                    <i class="fas fa-history me-2"></i>Riwayat Konseling
                                </h3>
                                <p class="mb-0 mt-1 opacity-75 small">Data bimbingan konseling siswa</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <span class="badge bg-light text-dark p-2" style="font-size: 0.7rem;">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ now()->isoFormat('dddd, D MMMM YYYY') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="riwayat-body">
                <!-- Info Siswa -->
                <div class="student-card">
                    <div class="row align-items-center g-2">
                        <div class="col-auto">
                            <div class="student-avatar">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted text-uppercase" style="font-size: 0.6rem;">Nama Siswa</small>
                                    <h5 class="mb-0" style="font-size: 0.9rem;">{{ $siswa->nama }}</h5>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted text-uppercase" style="font-size: 0.6rem;">Kelas</small>
                                    <h5 class="mb-0" style="font-size: 0.9rem;">{{ $siswa->kelas }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik Ringkas -->
                @php
                    $totalKonseling = $konseling->total();
                @endphp
                <div class="row g-2 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-calendar-check" style="color: #4299e1; font-size: 1.2rem;"></i>
                            <div class="stat-number">{{ $totalKonseling }}</div>
                            <div class="stat-label">Total Konseling</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-calendar-alt" style="color: #48bb78; font-size: 1.2rem;"></i>
                            <div class="stat-number">
                                {{ $konseling->where('tanggal', '>=', now()->startOfYear())->count() }}
                            </div>
                            <div class="stat-label">Tahun {{ date('Y') }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-calendar-week" style="color: #f59e0b; font-size: 1.2rem;"></i>
                            <div class="stat-number">
                                {{ $konseling->where('tanggal', '>=', now()->startOfMonth())->count() }}
                            </div>
                            <div class="stat-label">Bulan Ini</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Form -->
                <div class="filter-card">
                    <form method="GET" action="" id="filterForm">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-sm-5 col-md-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-calendar me-1"></i>Pilih Tahun
                                </label>
                                <select name="tahun" class="form-select-custom" onchange="this.form.submit()">
                                    <option value="">-- Semua Tahun --</option>
                                    @for($i = date('Y'); $i >= 2020; $i--)
                                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                            📅 {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12 col-sm-5 col-md-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-moon me-1"></i>Pilih Bulan
                                </label>
                                <select name="bulan" class="form-select-custom" onchange="this.form.submit()">
                                    <option value="">-- Semua Bulan --</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ date('F', mktime(0,0,0,$i,1)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12 col-sm-2 col-md-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn-filter flex-grow-1">
                                        <i class="fas fa-search me-1"></i>Filter
                                    </button>
                                    <a href="{{ url('/bk/show/'.$siswa->id) }}" class="btn-reset">
                                        <i class="fas fa-sync-alt me-1"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Filter Info -->
                @if($tahun || $bulan)
                <div class="filter-info">
                    <i class="fas fa-filter me-1"></i>
                    <strong>Filter aktif:</strong>
                    @if($tahun) Tahun {{ $tahun }} @endif
                    @if($tahun && $bulan) & @endif
                    @if($bulan) Bulan {{ date('F', mktime(0,0,0,$bulan,1)) }} @endif
                    <span class="badge bg-primary ms-1">{{ $totalKonseling }} data</span>
                </div>
                @endif

                <!-- DESKTOP TABLE VIEW -->
                <div class="desktop-table">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-calendar-alt me-1"></i>Tanggal</th>
                                        <th><i class="fas fa-exclamation-triangle me-1"></i>Masalah</th>
                                        <th><i class="fas fa-lightbulb me-1"></i>Solusi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($konseling as $k)
                                    <tr>
                                        <td class="tanggal-cell">
                                            <i class="far fa-calendar-alt me-1 text-primary"></i>
                                            {{ \Carbon\Carbon::parse($k->tanggal)->isoFormat('DD MMM YYYY') }}
                                            <br>
                                            <small>{{ \Carbon\Carbon::parse($k->tanggal)->isoFormat('dddd') }}</small>
                                        </td>
                                        <td>
                                            <div class="masalah-text">
                                                <i class="fas fa-comment-dots me-1 text-danger"></i>
                                                {{ $k->masalah }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="solusi-text">
                                                <i class="fas fa-check-circle me-1 text-success"></i>
                                                {{ $k->solusi }}
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            <i class="fas fa-folder-open"></i>
                                            <h5>Tidak Ada Data Konseling</h5>
                                            <p class="small">Belum terdapat riwayat konseling untuk periode yang dipilih</p>
                                            <a href="{{ url('/bk/create/'.$siswa->id) }}" class="btn btn-primary btn-sm mt-2">
                                                <i class="fas fa-plus-circle me-1"></i>Input Konseling Baru
                                            </a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        @if($konseling->total() > 0)
                        <div class="pagination-wrapper">
                            <div class="showing-info">
                                <i class="fas fa-eye me-1"></i>
                                Menampilkan {{ $konseling->firstItem() }} - {{ $konseling->lastItem() }} 
                                dari {{ $konseling->total() }} data
                            </div>
                            <div>
                                {{ $konseling->appends(request()->query())->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- MOBILE CARD VIEW -->
                <div class="mobile-cards">
                    @forelse($konseling as $k)
                    <div class="konseling-card">
                        <div class="card-row">
                            <span class="card-label"><i class="fas fa-calendar-alt"></i> Tanggal</span>
                            <span class="card-value">
                                {{ \Carbon\Carbon::parse($k->tanggal)->isoFormat('DD MMM YYYY') }}
                                <br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($k->tanggal)->isoFormat('dddd') }}</small>
                            </span>
                        </div>
                        <div class="card-problem">
                            <div class="card-title">
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                                <span>Masalah</span>
                            </div>
                            <p>{{ $k->masalah }}</p>
                        </div>
                        <div class="card-solution">
                            <div class="card-title">
                                <i class="fas fa-lightbulb text-success"></i>
                                <span>Solusi</span>
                            </div>
                            <p>{{ $k->solusi }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state text-center py-4">
                        <i class="fas fa-folder-open fa-3x text-muted mb-2"></i>
                        <h5 class="text-muted">Tidak Ada Data Konseling</h5>
                        <p class="small text-muted">Belum terdapat riwayat konseling untuk periode yang dipilih</p>
                        <a href="{{ url('/bk/create/'.$siswa->id) }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus-circle me-1"></i>Input Konseling Baru
                        </a>
                    </div>
                    @endforelse
                    
                    @if($konseling->total() > 0)
                    <div class="pagination-wrapper mt-3" style="background: transparent; border-top: none;">
                        <div class="showing-info">
                            <i class="fas fa-eye me-1"></i>
                            Menampilkan {{ $konseling->firstItem() }} - {{ $konseling->lastItem() }} 
                            dari {{ $konseling->total() }} data
                        </div>
                        <div>
                            {{ $konseling->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Tombol Kembali -->
                <div class="mt-4">
                    <a href="{{ url('/bk') }}" class="btn-back">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Copyright -->
    <div class="footer-copyright">
        <p>&copy; {{ date('Y') }} BK SCHOOL. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto submit ketika select berubah
        document.querySelectorAll('select[name="tahun"], select[name="bulan"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</body>
</html>