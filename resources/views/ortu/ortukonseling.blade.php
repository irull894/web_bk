<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Catatan Konseling Siswa</title>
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
            padding-bottom: 30px;
        }
        
        .container-custom {
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px;
        }
        
        /* Header */
        .header-title {
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .header-title h2 {
            color: #667eea;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .header-title p {
            color: #64748b;
            font-size: 0.7rem;
            margin-bottom: 0;
        }
        
        @media (min-width: 576px) {
            .header-title h2 {
                font-size: 1.5rem;
            }
            .header-title p {
                font-size: 0.8rem;
            }
        }
        
        @media (min-width: 768px) {
            .header-title h2 {
                font-size: 1.8rem;
            }
        }
        
        /* Info Card */
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
        
        .info-label {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        
        .info-value {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        @media (min-width: 576px) {
            .info-card {
                padding: 20px;
            }
            .info-value {
                font-size: 0.9rem;
            }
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
            font-size: 1.4rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .stat-label {
            font-size: 0.65rem;
            color: #64748b;
        }
        
        .stat-icon {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        @media (min-width: 576px) {
            .stats-grid {
                gap: 15px;
            }
            .stat-number {
                font-size: 1.6rem;
            }
            .stat-label {
                font-size: 0.7rem;
            }
        }
        
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .stat-number {
                font-size: 1.8rem;
            }
        }
        
        /* Timeline Card */
        .timeline-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .card-header-simple {
            background: #667eea;
            color: white;
            padding: 12px 15px;
        }
        
        .card-header-simple h5 {
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0;
        }
        
        .timeline-body {
            padding: 15px;
        }
        
        .timeline-item {
            border-left: 3px solid #667eea;
            margin-bottom: 20px;
            padding-left: 15px;
            position: relative;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -7px;
            top: 0;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #667eea;
            border: 2px solid white;
        }
        
        .timeline-date {
            font-size: 0.7rem;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .problem-box {
            background: #fee2e2;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
        }
        
        .problem-box p {
            font-size: 0.75rem;
            margin: 0;
            color: #991b1b;
        }
        
        .solution-box {
            background: #d1fae5;
            border-radius: 10px;
            padding: 10px;
        }
        
        .solution-box p {
            font-size: 0.75rem;
            margin: 0;
            color: #065f46;
        }
        
        .box-title {
            font-size: 0.7rem;
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        @media (min-width: 768px) {
            .timeline-body {
                padding: 20px;
            }
            .timeline-item {
                padding-left: 20px;
            }
            .problem-box p, .solution-box p {
                font-size: 0.8rem;
            }
            .box-title {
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
        
        .empty-state h5 {
            font-size: 1rem;
            color: #4a5568;
            margin-bottom: 5px;
        }
        
        .empty-state p {
            font-size: 0.75rem;
            color: #718096;
        }
        
        /* Footer Card */
        .card-footer-simple {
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
            font-size: 0.7rem;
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
        
        /* Info Card Gabungan */
        .info-gabungan-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .info-section {
            padding: 15px;
        }
        
        .info-section:not(:last-child) {
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-section-title {
            font-weight: 600;
            font-size: 0.8rem;
            color: #1e293b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-section-content {
            font-size: 0.7rem;
            color: #64748b;
            line-height: 1.5;
        }
        
        .contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .contact-list li {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .contact-list li i {
            width: 20px;
            color: #667eea;
        }
        
        .tips-bullet {
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }
        
        .tips-bullet i {
            color: #f59e0b;
            margin-top: 2px;
        }
        
        @media (min-width: 576px) {
            .info-section {
                padding: 18px 20px;
            }
            .info-section-title {
                font-size: 0.85rem;
            }
            .info-section-content {
                font-size: 0.75rem;
            }
        }
        
        footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 0.65rem;
            padding: 10px;
        }
        
        @media (min-width: 576px) {
            .btn-back {
                padding: 8px 20px;
                font-size: 0.75rem;
            }
            footer {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <!-- Header -->
        <div class="header-title">
            <i class="fas fa-hand-holding-heart fa-2x mb-2 d-block" style="color: #667eea;"></i>
            <h2><i class="fas fa-comments me-2"></i>Catatan Konseling</h2>
            <p>Pemantauan bimbingan dan konseling siswa</p>
        </div>

        <!-- Info Siswa -->
        <div class="info-card">
            <div class="row align-items-center g-3">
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
            $totalSesi = $konseling->count();
            $bulanTerakhir = $konseling->where('tanggal', '>=', now()->subMonths(1))->count();
            $konselor = $konseling->first()->konselor ?? 'BK';
        @endphp

        <!-- Statistik Konseling -->
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-calendar-check stat-icon" style="color: #3b82f6;"></i>
                <div class="stat-number">{{ $totalSesi }}</div>
                <div class="stat-label">Total Sesi</div>
            </div>
            <div class="stat-item">
                <i class="fas fa-clock stat-icon" style="color: #10b981;"></i>
                <div class="stat-number">{{ $bulanTerakhir }}</div>
                <div class="stat-label">1 Bulan Terakhir</div>
            </div>
            <div class="stat-item">
                <i class="fas fa-user-check stat-icon" style="color: #f59e0b;"></i>
                <div class="stat-number" style="font-size: 0.9rem;">{{ $konselor }}</div>
                <div class="stat-label">Konselor</div>
            </div>
            <div class="stat-item">
                <i class="fas fa-heart stat-icon" style="color: #ef4444;"></i>
                <div class="stat-number">{{ $totalSesi > 0 ? round(($bulanTerakhir / $totalSesi) * 100) : 0 }}%</div>
                <div class="stat-label">Aktifitas</div>
            </div>
        </div>

        <!-- Timeline Riwayat Konseling -->
        <div class="timeline-card">
            <div class="card-header-simple">
                <h5><i class="fas fa-history me-2"></i>Riwayat Bimbingan Konseling</h5>
            </div>
            <div class="timeline-body">
                @forelse($konseling as $k)
                <div class="timeline-item">
                    <div class="timeline-date">
                        <i class="fas fa-calendar-alt me-1"></i> 
                        {{ \Carbon\Carbon::parse($k->tanggal)->isoFormat('DD MMMM YYYY') }}
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <div class="problem-box">
                                <div class="box-title">
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                    <span>Masalah</span>
                                </div>
                                <p>{{ $k->masalah }}</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="solution-box">
                                <div class="box-title">
                                    <i class="fas fa-lightbulb text-success"></i>
                                    <span>Solusi</span>
                                </div>
                                <p>{{ $k->solusi }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($k->catatan_tambahan)
                    <div class="mt-2 small text-muted">
                        <i class="fas fa-sticky-note me-1"></i> {{ $k->catatan_tambahan }}
                    </div>
                    @endif
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-comment-slash"></i>
                    <h5>Belum Ada Catatan Konseling</h5>
                    <p>Belum terdapat sesi bimbingan konseling untuk siswa ini</p>
                </div>
                @endforelse
            </div>
            <div class="card-footer-simple">
                <div>
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Data diperbarui oleh guru BK</small>
                </div>
                <a href="/ortu" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <!-- Info Gabungan: Informasi Konseling, Kontak, Tips -->
        <div class="info-gabungan-card">
            <!-- Informasi Konseling -->
            <div class="info-section">
                <div class="info-section-title">
                    <i class="fas fa-info-circle text-info"></i>
                    <span>Informasi Konseling</span>
                </div>
                <div class="info-section-content">
                    Bimbingan konseling membantu mengatasi kesulitan belajar, masalah pribadi, serta mengembangkan potensi siswa secara optimal.
                </div>
            </div>

            <!-- Kontak Guru BK -->
            <div class="info-section">
                <div class="info-section-title">
                    <i class="fas fa-phone-alt text-success"></i>
                    <span>Kontak Guru BK</span>
                </div>
                <div class="info-section-content">
                    <ul class="contact-list">
                        <li><i class="fas fa-envelope"></i> bk@sekolah.com</li>
                        <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-clock"></i> Senin - Jumat, 08:00 - 15:00</li>
                    </ul>
                </div>
            </div>

            <!-- Tips untuk Orang Tua -->
            <div class="info-section">
                <div class="info-section-title">
                    <i class="fas fa-lightbulb text-warning"></i>
                    <span>💡 Tips untuk Orang Tua</span>
                </div>
                <div class="info-section-content">
                    <div class="tips-bullet">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Luangkan waktu untuk berkomunikasi secara terbuka dengan anak</span>
                    </div>
                    <div class="tips-bullet mt-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Dengarkan keluh kesah mereka tanpa menghakimi</span>
                    </div>
                    <div class="tips-bullet mt-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Jangan ragu berkonsultasi dengan guru BK jika memerlukan bantuan profesional</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p><i class="fas fa-hand-holding-heart me-2"></i>Sistem Informasi Bimbingan Konseling | Peduli Pendidikan Karakter</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>