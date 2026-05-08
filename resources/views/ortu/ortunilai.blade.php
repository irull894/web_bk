<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Siswa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            padding-bottom: 30px;
        }
        
        .container-custom {
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px;
        }
        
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
        
        .student-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        
        .student-avatar i {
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
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .stat-label {
            font-size: 0.7rem;
            color: #64748b;
        }
        
        .stat-icon {
            font-size: 24px;
            margin-bottom: 5px;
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
            border-radius: 10px;
        }
        
        .progress-fill.bg-success { background: #10b981; }
        .progress-fill.bg-primary { background: #3b82f6; }
        .progress-fill.bg-warning { background: #f59e0b; }
        .progress-fill.bg-danger { background: #ef4444; }
        
        /* Ranking Card */
        .ranking-card {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }
        
        .ranking-card .stat-number {
            color: white;
        }
        
        /* Grafik */
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .chart-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .chart-container {
            height: 250px;
        }
        
        /* Ringkasan */
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .summary-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 12px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.8rem;
        }
        
        /* Tabel */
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
            background: #3b82f6;
            color: white;
            padding: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }
        
        .data-table td {
            padding: 8px 10px;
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
        
        /* Nilai Badge */
        .nilai-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
        }
        
        .nilai-sangat-baik { background: #10b981; }
        .nilai-baik { background: #3b82f6; }
        .nilai-cukup { background: #f59e0b; }
        .nilai-kurang { background: #ef4444; }
        
        /* Footer Table */
        .table-footer {
            background: #f8fafc;
            padding: 10px 15px;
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
        
        /* Legend */
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.7rem;
        }
        
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }
        
        /* Desktop */
        @media (min-width: 768px) {
            .container-custom {
                padding: 20px;
            }
            
            .header-title h2 {
                font-size: 1.8rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .info-card {
                padding: 20px;
            }
            
            .info-value {
                font-size: 1rem;
            }
            
            .summary-card {
                padding: 20px;
            }
        }
        
        /* Mobile */
        @media (max-width: 576px) {
            .stats-grid {
                gap: 10px;
            }
            
            .stat-number {
                font-size: 1.2rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 6px 8px;
                font-size: 0.7rem;
            }
            
            .nilai-badge {
                padding: 3px 8px;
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
            <h2><i class="fas fa-graduation-cap me-2"></i>Data Nilai Siswa</h2>
            <p>Pantau perkembangan akademik putra/putri Anda</p>
        </div>

        <!-- Info Siswa -->
        <div class="info-card">
            <div class="row align-items-center g-2">
                <div class="col-3 col-md-2 text-center">
                    <div class="student-avatar">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
                <div class="col-9 col-md-10">
                    <div class="row">
                        <div class="col-6 col-md-4">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="info-value">{{ $siswa->nama }}</div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="info-label">Kelas</div>
                            <div class="info-value"><span class="badge bg-primary">{{ $siswa->kelas }}</span></div>
                        </div>
                        <div class="col-6 col-md-4 mt-1 mt-md-0">
                            <div class="info-label">NISN</div>
                            <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $totalNilai = $nilai->sum('nilai');
            $rataRata = $nilai->count() > 0 ? round($totalNilai / $nilai->count(), 2) : 0;
            $nilaiTertinggi = $nilai->max('nilai');
            $nilaiTerendah = $nilai->min('nilai');
            $mataPelajaran = $nilai->pluck('mapel')->toArray();
            $angkaNilai = $nilai->pluck('nilai')->toArray();
            
            $lulus = $nilai->where('nilai', '>=', 75)->count();
            $tidakLulus = $nilai->where('nilai', '<', 75)->count();
            
            if ($rataRata >= 85) {
                $predikat = "Sangat Baik";
                $warnaPredikat = "success";
            } elseif ($rataRata >= 75) {
                $predikat = "Baik";
                $warnaPredikat = "primary";
            } elseif ($rataRata >= 60) {
                $predikat = "Cukup";
                $warnaPredikat = "warning";
            } else {
                $predikat = "Perlu Bimbingan";
                $warnaPredikat = "danger";
            }
        @endphp

        <!-- Statistik Nilai -->
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-chart-line stat-icon" style="color: #3b82f6;"></i>
                <div class="stat-number">{{ $rataRata }}</div>
                <div class="stat-label">Rata-rata Nilai</div>
                <div class="progress-bar-custom">
                    <div class="progress-fill bg-{{ $warnaPredikat }}" style="width: {{ min(100, $rataRata) }}%"></div>
                </div>
            </div>
            <div class="stat-item">
                <i class="fas fa-trophy stat-icon" style="color: #f59e0b;"></i>
                <div class="stat-number">{{ $nilaiTertinggi }}</div>
                <div class="stat-label">Nilai Tertinggi</div>
            </div>
            <div class="stat-item">
                <i class="fas fa-chart-simple stat-icon" style="color: #ef4444;"></i>
                <div class="stat-number">{{ $nilaiTerendah }}</div>
                <div class="stat-label">Nilai Terendah</div>
            </div>
            <div class="stat-item ranking-card">
                <i class="fas fa-star stat-icon"></i>
                <div class="stat-number">{{ $predikat }}</div>
                <div class="stat-label">Predikat</div>
            </div>
        </div>

        <!-- Grafik Nilai -->
        @if($nilai->count() > 0)
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-bar me-2" style="color: #3b82f6;"></i>Grafik Perkembangan Nilai
            </div>
            <div class="chart-container">
                <canvas id="nilaiChart"></canvas>
            </div>
        </div>
        @endif

        <!-- Ringkasan Kelulusan & Keterangan -->
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-6">
                <div class="summary-card">
                    <div class="summary-title">
                        <i class="fas fa-check-circle me-2 text-success"></i>Status Kelulusan
                    </div>
                    <div class="summary-item">
                        <span>Lulus (≥ 75)</span>
                        <span class="fw-bold">{{ $lulus }} Mapel</span>
                    </div>
                    <div class="progress-bar-custom mb-2">
                        <div class="progress-fill bg-success" style="width: {{ $nilai->count() > 0 ? ($lulus / $nilai->count()) * 100 : 0 }}%"></div>
                    </div>
                    <div class="summary-item">
                        <span>Tidak Lulus (< 75)</span>
                        <span class="fw-bold">{{ $tidakLulus }} Mapel</span>
                    </div>
                    <div class="progress-bar-custom">
                        <div class="progress-fill bg-danger" style="width: {{ $nilai->count() > 0 ? ($tidakLulus / $nilai->count()) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="summary-card">
                    <div class="summary-title">
                        <i class="fas fa-clipboard-list me-2 text-primary"></i>Keterangan Nilai
                    </div>
                    <div class="legend-item mb-1">
                        <div class="legend-color" style="background: #10b981;"></div>
                        <span>90 - 100 (Sangat Baik)</span>
                    </div>
                    <div class="legend-item mb-1">
                        <div class="legend-color" style="background: #3b82f6;"></div>
                        <span>75 - 89 (Baik)</span>
                    </div>
                    <div class="legend-item mb-1">
                        <div class="legend-color" style="background: #f59e0b;"></div>
                        <span>60 - 74 (Cukup)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #ef4444;"></div>
                        <span>< 60 (Kurang)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Nilai -->
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Nilai</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilai as $index => $n)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><div class="text-start"><i class="fas fa-book me-2 text-primary"></i>{{ $n->mapel }}</div></td>
                        <td>
                            @php
                                $nilaiAngka = $n->nilai;
                                if ($nilaiAngka >= 85) $kelasNilai = "nilai-sangat-baik";
                                elseif ($nilaiAngka >= 75) $kelasNilai = "nilai-baik";
                                elseif ($nilaiAngka >= 60) $kelasNilai = "nilai-cukup";
                                else $kelasNilai = "nilai-kurang";
                            @endphp
                            <span class="nilai-badge {{ $kelasNilai }}">{{ $nilaiAngka }}</span>
                        </td>
                        <td>
                            @if($n->nilai >= 75)
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Lulus</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Tidak Lulus</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-folder-open fa-2x text-muted mb-2 d-block"></i>
                            <span class="text-muted">Belum ada data nilai</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">
                <div>
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Total mata pelajaran: {{ $nilai->count() }}</small>
                </div>
                <a href="/ortu" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Informasi -->
        <div class="alert-info-custom">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Informasi:</strong> KKM (Kriteria Ketuntasan Minimal) untuk semua mata pelajaran adalah <strong>75</strong>.
        </div>
    </div>

    <footer>
        <p><i class="fas fa-graduation-cap me-2"></i>Sistem Informasi Nilai Sekolah | Data Real-time</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if($nilai->count() > 0)
    <script>
        const ctx = document.getElementById('nilaiChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($mataPelajaran) !!},
                datasets: [{
                    label: 'Nilai',
                    data: {!! json_encode($angkaNilai) !!},
                    backgroundColor: function(context) {
                        const value = context.dataset.data[context.dataIndex];
                        if (value >= 85) return '#10b981';
                        if (value >= 75) return '#3b82f6';
                        if (value >= 60) return '#f59e0b';
                        return '#ef4444';
                    },
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.raw;
                                let status = '';
                                if (value >= 85) status = ' (Sangat Baik)';
                                else if (value >= 75) status = ' (Baik)';
                                else if (value >= 60) status = ' (Cukup)';
                                else status = ' (Kurang)';
                                return 'Nilai: ' + value + status;
                            }
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, title: { display: true, text: 'Nilai' } },
                    x: { title: { display: true, text: 'Mata Pelajaran' } }
                }
            }
        });
    </script>
    @endif
</body>
</html>