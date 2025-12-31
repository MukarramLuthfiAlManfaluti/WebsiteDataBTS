@extends('layouts.app')

@section('title', 'Tambah Kecamatan Baru')

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map-marked-alt fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Tambah Kecamatan Baru</h1>
                            <small class="text-muted">User: MukarramLuthfiAlManfaluti | {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('kecamatan.index') }}" class="btn btn-cancel text-white btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-exclamation-triangle me-1"></i>Ada kesalahan dalam pengisian form</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-check-circle me-1"></i>{{ session('success') }}</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Form Card -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-4">
            <form action="{{ route('kecamatan.store') }}" method="POST">
                @csrf
                
                <div class="row g-4">
                    
                    <!-- LEFT COLUMN - Form Fields -->
                    <div class="col-lg-8">
                        
                        <!-- Basic Information Form -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-edit text-primary me-2"></i>Informasi Kecamatan
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name" class="form-label-sm">
                                        Nama Kecamatan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}"
                                           placeholder="Contoh: Amuntai Utara"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Masukkan nama kecamatan yang valid di Kabupaten Hulu Sungai Utara
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        
                           
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" class="btn btn-save text-white">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                                <a href="{{ route('kecamatan.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                        
                    </div>

                    <!-- RIGHT COLUMN - Info & Tips -->
                    <div class="col-lg-4">
                        
                        <!-- Guidelines -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-lightbulb text-info me-2"></i>Panduan
                            </h6>
                            
                            <div class="mb-2">
                                <label class="form-label-sm">Aturan Penamaan</label>
                                <div class="coordinate-info mb-2">
                                    <small class="text-info">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Nama harus unik dan tidak duplikat
                                    </small>
                                </div>
                                <div class="coordinate-info mb-2">
                                    <small class="text-info">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Gunakan nama resmi pemerintahan
                                    </small>
                                </div>
                                <div class="coordinate-info">
                                    <small class="text-info">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Format: Title Case (contoh: Amuntai Utara)
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Examples -->
                        <div class="form-section p-3" style="border-left-color: #28a745;">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>Contoh Benar
                            </h6>
                            
                            <div class="mb-2">
                                <div class="coordinate-info mb-1" style="background: rgba(40, 167, 69, 0.1); border-color: #28a745;">
                                    <small class="text-success">✓ Amuntai Utara</small>
                                </div>
                                <div class="coordinate-info mb-1" style="background: rgba(40, 167, 69, 0.1); border-color: #28a745;">
                                    <small class="text-success">✓ Amuntai Selatan</small>
                                </div>
                                <div class="coordinate-info mb-1" style="background: rgba(40, 167, 69, 0.1); border-color: #28a745;">
                                    <small class="text-success">✓ Babirik</small>
                                </div>
                                <div class="coordinate-info" style="background: rgba(40, 167, 69, 0.1); border-color: #28a745;">
                                    <small class="text-success">✓ Danau Panggang</small>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <label class="form-label-sm">Hindari Format</label>
                                <div class="coordinate-info mb-1" style="background: rgba(220, 53, 69, 0.1); border-color: #dc3545;">
                                    <small class="text-danger">✗ amuntai utara</small>
                                </div>
                                <div class="coordinate-info mb-1" style="background: rgba(220, 53, 69, 0.1); border-color: #dc3545;">
                                    <small class="text-danger">✗ AMUNTAI UTARA</small>
                                </div>
                                <div class="coordinate-info" style="background: rgba(220, 53, 69, 0.1); border-color: #dc3545;">
                                    <small class="text-danger">✗ Kecamatan Amuntai Utara</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    body { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        min-height: 100vh; 
        font-size: 14px;
    }
    
    .form-card { 
        background: rgba(255, 255, 255, 0.95); 
        backdrop-filter: blur(10px); 
        border: none; 
        border-radius: 15px; 
    }
    
    .form-section { 
        background: rgba(248, 249, 250, 0.8); 
        border-radius: 10px; 
        border-left: 4px solid #007bff; 
    }
    
    .section-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 12px;
    }
    
    .form-label-sm {
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 4px;
        color: #495057;
    }
    
    .form-control-sm, .form-select-sm {
        font-size: 13px;
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .form-control-sm:focus, .form-select-sm:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        background: rgba(255, 255, 255, 1);
    }
    
    .btn-save { 
        background: linear-gradient(45deg, #28a745, #20c997); 
        border: none; 
        border-radius: 8px; 
        font-size: 14px;
    }
    
    .btn-cancel { 
        background: linear-gradient(45deg, #6c757d, #495057); 
        border: none; 
        border-radius: 8px; 
        font-size: 14px;
    }
    
    .coordinate-info {
        background: rgba(255, 243, 205, 0.7);
        border-radius: 6px;
        padding: 8px;
        border: 1px solid #ffc107;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .col-lg-8:first-child {
            margin-bottom: 20px;
        }
    }
    
    @media (min-width: 1200px) {
        .container-fluid {
            max-width: 1140px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto focus on name field
    document.getElementById('name').focus();
});

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.querySelector('.btn-close')) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    });
}, 5000);
</script>
@endpush