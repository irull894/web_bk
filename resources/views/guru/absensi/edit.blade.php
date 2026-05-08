@extends('layouts.teacher')

@section('title', 'Edit Absensi')

@section('content')
<style>
    .form-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
    
    .info-card {
        background: #fef3c7;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border-left: 4px solid #f59e0b;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .info-card i {
        font-size: 24px;
        color: #d97706;
    }
    
    .info-card .info-text {
        flex: 1;
    }
    
    .info-card .info-text strong {
        color: #92400e;
    }
    
    .info-card .info-text p {
        margin: 0;
        color: #78350f;
        font-size: 0.85rem;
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
        color: #f59e0b;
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
        border-color: #f59e0b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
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
    
    .btn-update {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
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
        border-left: 4px solid #f59e0b;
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
    
    .current-badge {
        display: inline-block;
        background: #fef3c7;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: #92400e;
        margin-left: 10px;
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
        
        .btn-update, .btn-batal {
            padding: 10px 20px;
            font-size: 0.8rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .info-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="container-fluid px-4">
    <!-- Header -->
    <div class="form-header">
        <h2>
            <i class="fas fa-edit me-2"></i> Edit Absensi Siswa
        </h2>
        <p>Perbarui data absensi siswa yang sudah ada</p>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <i class="fas fa-info-circle"></i>
        <div class="info-text">
            <strong>Sedang Mengedit:</strong>
            <p>Siswa: <strong>{{ $absensi->siswa->nama ?? '-' }}</strong> | 
               Tanggal: <strong>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d/m/Y') }}</strong> | 
               Status saat ini: <strong>{{ ucfirst($absensi->status) }}</strong></p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('guru.absensi.update', $absensi->id) }}" method="POST" id="absensiForm">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user-graduate"></i> Siswa
                    <span class="required">*</span>
                </label>
                <select name="siswa_id" class="form-control" required>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ $absensi->siswa_id == $s->id ? 'selected' : '' }}>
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
                <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
                @error('tanggal')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-flag-checkered"></i> Status
                    <span class="required">*</span>
                    <span class="current-badge">Status saat ini: {{ ucfirst($absensi->status) }}</span>
                </label>
                <select name="status" id="statusSelect" class="form-control" required>
                    <option value="hadir" {{ $absensi->status == 'hadir' ? 'selected' : '' }}>✅ Hadir</option>
                    <option value="izin" {{ $absensi->status == 'izin' ? 'selected' : '' }}>📝 Izin</option>
                    <option value="sakit" {{ $absensi->status == 'sakit' ? 'selected' : '' }}>🤒 Sakit</option>
                    <option value="alpha" {{ $absensi->status == 'alpha' ? 'selected' : '' }}>❌ Alpha</option>
                </select>
                @error('status')
                    <small style="color: #ef4444; font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</small>
                @enderror
            </div>
        
            
            <!-- Preview Status Baru -->
            <div class="status-preview" id="statusPreview">
                <div class="preview-text">
                    <i class="fas fa-eye"></i> Preview Status Baru
                </div>
                <div class="preview-value" id="previewStatus"></div>
                <div id="statusChange" style="font-size: 0.75rem; margin-top: 8px;"></div>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i> Update Absensi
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
    const statusChange = document.getElementById('statusChange');
    const currentStatus = '{{ $absensi->status }}';
    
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
        const currentConfig = statusConfig[currentStatus];
        
        if (config) {
            statusPreview.style.display = 'block';
            previewStatus.innerHTML = `${config.icon} ${config.text}`;
            previewStatus.style.background = config.bg;
            previewStatus.style.color = config.color;
            
            // Tampilkan perubahan
            if (status !== currentStatus) {
                statusChange.innerHTML = `<span style="color: #f59e0b;">⚠️ Akan berubah dari ${currentConfig.icon} ${currentConfig.text} menjadi ${config.icon} ${config.text}</span>`;
            } else {
                statusChange.innerHTML = `<span style="color: #64748b;">✨ Tidak ada perubahan status</span>`;
            }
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