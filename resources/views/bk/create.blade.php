<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan BK - Guru BK</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Flatpickr for date picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        
        .form-container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }
        
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(45deg);
        }
        
        .form-body {
            padding: 30px;
        }
        
        .student-card {
            background: #f7fafc;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        
        .student-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .student-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .student-avatar i {
            font-size: 30px;
            color: white;
        }
        
        .form-label-custom {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-label-custom i {
            margin-right: 8px;
            color: #667eea;
        }
        
        .form-control-custom, .form-select-custom {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .form-control-custom:focus, .form-select-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        textarea.form-control-custom {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 16px;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.4);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 16px;
        }
        
        .btn-back:hover {
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .info-bubble {
            background: #ebf8ff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #bee3f8;
        }
        
        .info-bubble i {
            color: #3182ce;
            font-size: 20px;
            margin-right: 10px;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .required-field::after {
            content: '*';
            color: #f56565;
            margin-left: 4px;
        }
        
        .badge-counselor {
            background: #edf2f7;
            color: #4a5568;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .form-body {
                padding: 20px;
            }
            
            .form-header {
                padding: 20px;
            }
            
            .btn-save, .btn-back {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="form-container">
                    <!-- Header -->
                    <div class="form-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-hand-holding-heart fa-3x me-3"></i>
                                    <div>
                                        <h3 class="mb-0">
                                            <i class="fas fa-plus-circle me-2"></i>Tambah Catatan BK
                                        </h3>
                                        <p class="mb-0 mt-1 opacity-75">Input data bimbingan konseling siswa</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 mt-md-0">
                                <span class="badge-counselor">
                                    <i class="fas fa-user-check me-1"></i> Guru BK
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="form-body">
                        <form action="/bk/store" method="POST" id="konselingForm">
                            @csrf
                            <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">

                            <!-- Info Siswa Card -->
                            <div class="student-card">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <div class="student-avatar">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted text-uppercase">Nama Siswa</small>
                                                <h5 class="mb-0">{{ $siswa->nama }}</h5>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted text-uppercase">Kelas</small>
                                                <h5 class="mb-0">{{ $siswa->kelas }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Bubble -->
                            <div class="info-bubble">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle"></i>
                                    <div>
                                        <strong>Petunjuk:</strong>
                                        <small class="text-muted d-block">
                                            Isi form berikut dengan lengkap dan jelas. Data ini akan menjadi riwayat konseling siswa yang dapat dilihat oleh orang tua dan wali kelas.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-4">
                                <label class="form-label-custom required-field">
                                    <i class="fas fa-calendar-alt"></i>Tanggal Konseling
                                </label>
                                <input type="date" 
                                       name="tanggal" 
                                       id="tanggal" 
                                       class="form-control form-control-custom" 
                                       required
                                       value="{{ date('Y-m-d') }}">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>Pilih tanggal pelaksanaan konseling
                                </small>
                            </div>

                            <!-- Masalah -->
                            <div class="mb-4">
                                <label class="form-label-custom required-field">
                                    <i class="fas fa-exclamation-triangle"></i>Masalah / Topik Konseling
                                </label>
                                <textarea name="masalah" 
                                          id="masalah" 
                                          class="form-control form-control-custom" 
                                          rows="4" 
                                          required
                                          placeholder="Ceritakan masalah atau topik yang dibahas dalam konseling..."></textarea>
                                <small class="text-muted">
                                    <i class="fas fa-lightbulb me-1"></i>Jelaskan secara detail permasalahan yang dihadapi siswa
                                </small>
                            </div>

                            <!-- Solusi -->
                            <div class="mb-4">
                                <label class="form-label-custom required-field">
                                    <i class="fas fa-lightbulb"></i>Solusi & Tindak Lanjut
                                </label>
                                <textarea name="solusi" 
                                          id="solusi" 
                                          class="form-control form-control-custom" 
                                          rows="4" 
                                          required
                                          placeholder="Tuliskan solusi yang diberikan dan rencana tindak lanjut..."></textarea>
                                <small class="text-muted">
                                    <i class="fas fa-check-circle me-1"></i>Solusi dan rekomendasi untuk mengatasi masalah
                                </small>
                            </div>

                            <!-- Tombol -->
                            <div class="row mt-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <a href="{{ url('/bk/show/'.$siswa->id) }}" class="btn-back d-block text-center text-decoration-none">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn-save">
                                        <i class="fas fa-save me-2"></i>Simpan Catatan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    
    <script>
        // Initialize date picker with Indonesian locale
        flatpickr("#tanggal", {
            locale: "id",
            dateFormat: "Y-m-d",
            maxDate: "today",
            defaultDate: "today",
            altInput: true,
            altFormat: "d F Y",
            allowInput: true
        });
        
        // Form validation before submit
        document.getElementById('konselingForm').addEventListener('submit', function(e) {
            const tanggal = document.getElementById('tanggal').value;
            const masalah = document.getElementById('masalah').value.trim();
            const solusi = document.getElementById('solusi').value.trim();
            
            if (!tanggal) {
                e.preventDefault();
                alert('Harap pilih tanggal konseling');
                return false;
            }
            
            if (!masalah) {
                e.preventDefault();
                alert('Harap isi masalah/topik konseling');
                document.getElementById('masalah').focus();
                return false;
            }
            
            if (!solusi) {
                e.preventDefault();
                alert('Harap isi solusi dan tindak lanjut');
                document.getElementById('solusi').focus();
                return false;
            }
            
            if (masalah.length < 1) {
                e.preventDefault();
                alert('Masalah harus diisi minimal 10 karakter');
                return false;
            }
            
            if (solusi.length < 1) {
                e.preventDefault();
                alert('Solusi harus diisi minimal 10 karakter');
                return false;
            }
            
            return true;
        });
        
        // Auto resize textarea
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 200) + 'px';
            });
        });
    </script>
</body>
</html>