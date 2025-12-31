@extends('layouts.app')

@section('title', 'Edit ' . $administrativeRegion->type . ' - ' . $administrativeRegion->name)

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center">
                        @if($administrativeRegion->type == 'Desa')
                            <i class="fas fa-tree fa-2x text-success me-3"></i>
                        @else
                            <i class="fas fa-building fa-2x text-primary me-3"></i>
                        @endif
                        <div>
                            <h1 class="h4 mb-0 text-primary">Edit {{ $administrativeRegion->type }} {{ $administrativeRegion->name }}</h1>
                            <small class="text-muted">User: MukarramLuthfiAlManfaluti | {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('administrative-regions.show', $administrativeRegion) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-eye me-1"></i>Detail
                        </a>
                        <a href="{{ route('administrative-regions.index') }}" class="btn btn-cancel text-white btn-sm">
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

    <!-- Current Data Info -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="section-title mb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Data Saat Ini
                    </h6>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        @if($administrativeRegion->type == 'Desa')
                            <span class="badge bg-success">🌾 {{ $administrativeRegion->type }}</span>
                        @else
                            <span class="badge bg-info">🏢 {{ $administrativeRegion->type }}</span>
                        @endif
                        <strong>{{ $administrativeRegion->name }}</strong>
                        <span class="text-muted">•</span>
                        <span class="text-muted">{{ $administrativeRegion->kecamatan->name }}</span>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Dibuat: {{ $administrativeRegion->created_at->setTimezone('Asia/Jakarta')->format('d M Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-4">
            <form action="{{ route('administrative-regions.update', $administrativeRegion) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row g-4">
                    
                    <!-- LEFT COLUMN - Form Fields -->
                    <div class="col-lg-8">
                        
                        <!-- Basic Information Form -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-edit text-primary me-2"></i>Informasi Dasar
                            </h6>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label-sm">
                                        Nama {{ $administrativeRegion->type }} <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $administrativeRegion->name) }}"
                                           placeholder="Contoh: Sungai Pandan"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="type" class="form-label-sm">
                                        Tipe <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-sm @error('type') is-invalid @enderror" 
                                            id="type" 
                                            name="type" 
                                            required>
                                        <option value="">Pilih Tipe</option>
                                        <option value="Desa" {{ old('type', $administrativeRegion->type) == 'Desa' ? 'selected' : '' }}>
                                            🌾 Desa
                                        </option>
                                        <option value="Kelurahan" {{ old('type', $administrativeRegion->type) == 'Kelurahan' ? 'selected' : '' }}>
                                            🏢 Kelurahan
                                        </option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-12">
                                    <label for="kecamatan_id" class="form-label-sm">
                                        Kecamatan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-sm @error('kecamatan_id') is-invalid @enderror" 
                                            id="kecamatan_id" 
                                            name="kecamatan_id" 
                                            required>
                                        <option value="">Pilih Kecamatan</option>
                                        @foreach($kecamatans as $kecamatan)
                                            <option value="{{ $kecamatan->id }}" 
                                                    {{ old('kecamatan_id', $administrativeRegion->kecamatan_id) == $kecamatan->id ? 'selected' : '' }}>
                                                {{ $kecamatan->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kecamatan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" class="btn btn-save text-white">
                                    <i class="fas fa-save me-2"></i>Update Data
                                </button>
                                <a href="{{ route('administrative-regions.show', $administrativeRegion) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                        
                    </div>

                    <!-- RIGHT COLUMN - Info & Warnings -->
                    <div class="col-lg-4">
                        
                        <!-- Change Summary -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-clipboard-check text-info me-2"></i>Ringkasan Data
                            </h6>
                            
                            <div class="mb-2">
                                <label class="form-label-sm">Nama Saat Ini</label>
                                <div class="display-value">{{ $administrativeRegion->name }}</div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-sm">Tipe Saat Ini</label>
                                <div class="display-value">{{ $administrativeRegion->type }}</div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-sm">Kecamatan Saat Ini</label>
                                <div class="display-value">{{ $administrativeRegion->kecamatan->name }}</div>
                            </div>
                        </div>

                        @if($administrativeRegion->transceivers && $administrativeRegion->transceivers->count() > 0)
                        <!-- Warning Notice -->
                        <div class="form-section p-3" style="border-left-color: #ffc107;">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>Perhatian
                            </h6>
                            <div class="coordinate-info mb-2">
                                <small class="text-warning">
                                    <i class="fas fa-broadcast-tower me-1"></i>
                                    {{ $administrativeRegion->type }} ini memiliki <strong>{{ $administrativeRegion->transceivers->count() }} BTS</strong>
                                </small>
                            </div>
                            <small class="text-muted">
                                Pastikan perubahan data tidak mempengaruhi data BTS yang sudah ada.
                            </small>
                        </div>
                        @else
                        <!-- No BTS Info -->
                        <div class="form-section p-3" style="border-left-color: #28a745;">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-info-circle text-success me-2"></i>Status BTS
                            </h6>
                            <div class="coordinate-info mb-2" style="background: rgba(40, 167, 69, 0.1); border-color: #28a745;">
                                <small class="text-success">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Belum ada BTS terdaftar
                                </small>
                            </div>
                            <small class="text-muted">
                                Aman untuk melakukan perubahan data.
                            </small>
                        </div>
                        @endif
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
    
    .display-value {
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        background: rgba(255, 255, 255, 0.7);
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        min-height: 32px;
        display: flex;
        align-items: center;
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
    document.getElementById('name').select();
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
