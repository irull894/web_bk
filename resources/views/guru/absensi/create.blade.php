@extends('layouts.teacher')

@section('title', 'Tambah Absensi')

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
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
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
    
    /* Preview Status */
    .status-preview {
        background: #f8fafc;
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
        border-left: 4px solid #667eea;
        display: none;
    }
    
    .preview-text {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 5px;
    }
    
    .preview-value {
        font-size: 1rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        border-radius: 20px;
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
            <i class="fas fa-plus-circle me-2"></i> Tambah Absensi Siswa
        </h2>
        <p>Isi form berikut untuk menambahkan data absensi siswa</p>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('guru.absensi.store') }}" method="POST" id="absensiForm">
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
                    <i class="fas fa-calendar-alt"></i> Tanggal
                    <span class="required">*</span>
                </label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                @error('tanggal')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-flag-checkered"></i> Status
                    <span class="required">*</span>
                </label>
                <select name="status" id="statusSelect" class="form-control" required>
                    <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>✅ Hadir</option>
                    <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>📝 Izin</option>
                    <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>🤒 Sakit</option>
                    <option value="alpha" {{ old('status') == 'alpha' ? 'selected' : '' }}>❌ Alpha</option>
                </select>
                @error('status')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            
            <!-- Preview Status -->
            <div class="status-preview" id="statusPreview">
                <div class="preview-text">
                    <i class="fas fa-eye"></i> Preview Status
                </div>
                <div class="preview-value" id="previewStatus"></div>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save"></i> Simpan Absensi
                </button>
                <a href="{{ route('guru.absensi.index') }}" class="btn-batal">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Status preview
    const statusSelect = document.getElementById('statusSelect');
    const statusPreview = document.getElementById('statusPreview');
    const previewStatus = document.getElementById('previewStatus');
    
    const statusConfig = {
        hadir: {
            icon: '✅',
            text: 'Hadir',
            color: '#10b981',
            bg: '#d1fae5'
        },
        izin: {
            icon: '📝',
            text: 'Izin',
            color: '#3b82f6',
            bg: '#dbeafe'
        },
        sakit: {
            icon: '🤒',
            text: 'Sakit',
            color: '#f59e0b',
            bg: '#fed7aa'
        },
        alpha: {
            icon: '❌',
            text: 'Alpha',
            color: '#ef4444',
            bg: '#fee2e2'
        }
    };
    
    function updateStatusPreview() {
        const status = statusSelect.value;
        const config = statusConfig[status];
        
        if (config) {
            statusPreview.style.display = 'block';
            previewStatus.innerHTML = `${config.icon} ${config.text}`;
            previewStatus.style.background = config.bg;
            previewStatus.style.color = config.color;
        } else {
            statusPreview.style.display = 'none';
        }
    }
    
    // Run on load and on change
    updateStatusPreview();
    statusSelect.addEventListener('change', updateStatusPreview);
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
    });
</script>
@endif
@endsection