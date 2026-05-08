<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi Siswa</title>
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
        
        .container-custom {
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px;
        }
        
        /* Header */
        .header-title {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header-title h2 {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .header-title p {
            color: rgba(255,255,255,0.8);
            font-size: 0.8rem;
        }
        
        /* Info Card */
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .info-label {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        
        .info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        .profile-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        
        .profile-avatar i {
            font-size: 24px;
            color: white;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            background: white;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .stat-label {
            font-size: 0.7rem;
            color: #64748b;
        }
        
        .progress-bar-custom {
            height: 6px;
            background: #e2e8f0;
            border-radius: 10px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #10b981;
            border-radius: 10px;
        }
        
        /* Table */
        .table-wrapper {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 400px;
        }
        
        .data-table th {
            background: #10b981;
            color: white;
            padding: 12px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }
        
        .data-table td {
            padding: 10px;
            font-size: 0.8rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover {
            background: #f8fafc;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .status-hadir {
            background: #10b98120;
            color: #10b981;
        }
        
        .status-sakit {
            background: #3b82f620;
            color: #3b82f6;
        }
        
        .status-izin {
            background: #f59e0b20;
            color: #f59e0b;
        }
        
        .status-alpha {
            background: #ef444420;
            color: #ef4444;
        }
        
        /* Footer Table */
        .table-footer {
            background: #f8fafc;
            padding: 12px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            border-top: 1px solid #e2e8f0;
        }
        
        .btn-back {
            background: #667eea;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.75rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        
        .btn-back:hover {
            background: #5a67d8;
            color: white;
        }
        
        /* Alert */
        .alert-info-custom {
            background: #e0f2fe;
            border-radius: 12px;
            padding: 12px 15px;
            margin-top: 20px;
            font-size: 0.75rem;
            border-left: 3px solid #0ea5e9;
        }
        
        footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 0.7rem;
            padding: 10px;
        }
        
        /* Desktop */
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .header-title h2 {
                font-size: 1.8rem;
            }
            
            .info-card {
                padding: 20px;
            }
            
            .info-value {
                font-size: 1rem;
            }
        }
        
        /* Mobile */
        @media (max-width: 576px) {
            .container-custom {
                padding: 10px;
            }
            
            .stat-number {
                font-size: 1.2rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 6px;
                font-size: 0.7rem;
            }
            
            .btn-back {
                padding: 5px 12px;
                font-size: 0.7rem;
            }
            
            .table-footer {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <!-- Header -->
        <div class="header-title">
            <h2><i class="fas fa-calendar-check me-2"></i>Data Absensi Siswa</h2>
            <p>Pantau kehadiran putra/putri Anda</p>
        </div>

        <!-- Info Siswa -->
        <div class="info-card">
            <div class="row align-items-center g-2">
                <div class="col-3 col-md-2 text-center">
                    <div class="profile-avatar">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
                <div class="col-9 col-md-10">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="info-value">{{ $siswa->nama }}</div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Kelas</div>
                            <div class="info-value"><span class="badge bg-primary">{{ $siswa->kelas }}</span></div>
                        </div>
                        <div class="col-6 mt-1">
                            <div class="info-label">NISN</div>
                            <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
                        </div>
                        <div class="col-6 mt-1">
                            <div class="info-label">Semester</div>
                            <div class="info-value">Genap 2023/2024</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Kehadiran -->
        @php
            $total = $absensi->count();
            $hadir = $absensi->where('status', 'hadir')->count();
            $izin = $absensi->where('status', 'izin')->count();
            $sakit = $absensi->where('status', 'sakit')->count();
            $alpa = $absensi->where('status', 'alpa')->count();
            $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;
        @endphp

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $persentase }}%</div>
                <div class="stat-label">Tingkat Kehadiran</div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" style="width: {{ $persentase }}%"></div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $hadir }}</div>
                <div class="stat-label">Hadir</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $izin }}</div>
                <div class="stat-label">Izin</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $sakit }}</div>
                <div class="stat-label">Sakit</div>
            </div>
        </div>

        <!-- Tabel Riwayat -->
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensi as $index => $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($a->tanggal)->isoFormat('DD MMM YYYY') }}
                            <br>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($a->tanggal)->isoFormat('dddd') }}</small>
                        </td>
                        <td>
                            @if($a->status == 'hadir')
                                <span class="status-badge status-hadir"><i class="fas fa-check-circle me-1"></i>Hadir</span>
                            @elseif($a->status == 'izin')
                                <span class="status-badge status-izin"><i class="fas fa-envelope me-1"></i>Izin</span>
                            @elseif($a->status == 'sakit')
                                <span class="status-badge status-sakit"><i class="fas fa-thermometer-half me-1"></i>Sakit</span>
                            @else
                                <span class="status-badge status-alpha"><i class="fas fa-times-circle me-1"></i>Alpa</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4">
                            <i class="fas fa-folder-open fa-2x text-muted mb-2 d-block"></i>
                            <span class="text-muted">Belum ada data absensi</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">
                <div>
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Total data: {{ $absensi->count() }} hari</small>
                </div>
                <a href="/ortu" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <!-- Informasi -->
        <div class="alert-info-custom">
            <i class="fas fa-lightbulb me-2"></i>
            <strong>Informasi:</strong> Data kehadiran diperbarui setiap hari oleh wali kelas.
        </div>
    </div>

    <footer>
        <p><i class="fas fa-graduation-cap me-2"></i>Sistem Informasi Absensi | Data Real-time</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>