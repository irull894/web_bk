@extends('layouts.teacher')

@section('title', 'Tambah Nilai')

@section('content')
<style>
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px 25px;
        border-radius: 16px;
        margin-bottom: 25px;
        color: white;
    }
    
    .form-header h2 {
        color: white;
        font-weight: 700;
        margin: 0;
        font-size: 1.5rem;
    }
    
    .form-header p {
        margin: 5px 0 0;
        opacity: 0.9;
        font-size: 0.85rem;
    }
    
    .form-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.9rem;
    }
    
    .form-label i {
        margin-right: 8px;
        color: #667eea;
    }
    
    .form-label .required {
        color: #ef4444;
        margin-left: 4px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }
    
    .form-control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    select.form-control {
        cursor: pointer;
        background-color: white;
    }
    
    .btn-group {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        flex-wrap: wrap;
    }
    
    .btn-simpan {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-simpan:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .btn-batal {
        background: #64748b;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-batal:hover {
        background: #475569;
        transform: translateY(-2px);
        color: white;
    }
    
    /* Nilai Preview */
    .nilai-preview {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
        border-left: 4px solid #667eea;
    }
    
    .preview-text {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 5px;
    }
    
    .preview-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #667eea;
    }
    
    @media (max-width: 768px) {
        .form-card {
            padding: 20px;
        }
        
        .form-header {
            padding: 15px 20px;
        }
        
        .form-header h2 {
            font-size: 1.2rem;
        }
        
        .btn-simpan, .btn-batal {
            padding: 10px 20px;
            font-size: 0.8rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="container-fluid px-4">
    <!-- Header -->
    <div class="form-header">
        <h2>
            <i class="fas fa-plus-circle me-2"></i> Tambah Nilai Siswa
        </h2>
        <p>Isi form berikut untuk menambahkan data nilai siswa</p>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('guru.nilai.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user-graduate"></i> Siswa
                    <span class="required">*</span>
                </label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} - {{ $s->kelas }}
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-book"></i> Mata Pelajaran
                    <span class="required">*</span>
                </label>
                <input type="text" name="mapel" class="form-control" value="{{ old('mapel') }}" 
                       placeholder="Contoh: Matematika, Bahasa Indonesia, IPA..." required>
                @error('mapel')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-star"></i> Nilai
                    <span class="required">*</span>
                </label>
                <input type="number" name="nilai" id="nilaiInput" step="0.01" min="0" max="100" 
                       class="form-control" value="{{ old('nilai') }}" 
                       placeholder="0 - 100" required>
                @error('nilai')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            <!-- Preview Nilai -->
            <div class="nilai-preview" id="nilaiPreview" style="display: none;">
                <div class="preview-text">
                    <i class="fas fa-chart-line"></i> Preview Nilai
                </div>
                <div class="preview-value" id="previewValue">-</div>
                <div id="previewGrade" style="font-size: 0.8rem; margin-top: 5px;"></div>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('guru.nilai.index') }}" class="btn-batal">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Nilai preview dengan grade
    const nilaiInput = document.getElementById('nilaiInput');
    const nilaiPreview = document.getElementById('nilaiPreview');
    const previewValue = document.getElementById('previewValue');
    const previewGrade = document.getElementById('previewGrade');
    
    if (nilaiInput) {
        nilaiInput.addEventListener('input', function() {
            const nilai = parseFloat(this.value);
            
            if (!isNaN(nilai) && nilai >= 0 && nilai <= 100) {
                nilaiPreview.style.display = 'block';
                previewValue.textContent = nilai;
                
                let grade = '';
                let color = '';
                
                if (nilai >= 90) {
                    grade = 'A+ (Sangat Baik)';
                    color = '#10b981';
                } else if (nilai >= 85) {
                    grade = 'A (Sangat Baik)';
                    color = '#10b981';
                } else if (nilai >= 80) {
                    grade = 'A- (Baik)';
                    color = '#10b981';
                } else if (nilai >= 75) {
                    grade = 'B+ (Baik)';
                    color = '#3b82f6';
                } else if (nilai >= 70) {
                    grade = 'B (Cukup)';
                    color = '#3b82f6';
                } else if (nilai >= 65) {
                    grade = 'B- (Cukup)';
                    color = '#3b82f6';
                } else if (nilai >= 60) {
                    grade = 'C+ (Cukup)';
                    color = '#f59e0b';
                } else if (nilai >= 55) {
                    grade = 'C (Kurang)';
                    color = '#f59e0b';
                } else if (nilai >= 50) {
                    grade = 'C- (Kurang)';
                    color = '#ef4444';
                } else {
                    grade = 'D (Sangat Kurang)';
                    color = '#ef4444';
                }
                
                previewGrade.innerHTML = `<span style="color: ${color};">🎓 ${grade}</span>`;
                previewValue.style.color = color;
            } else if (this.value === '') {
                nilaiPreview.style.display = 'none';
            }
        });
    }
</script>
@endsection