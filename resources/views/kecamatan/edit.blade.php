@extends('layouts.app')

@section('title', 'Edit Kecamatan - ' . $kecamatan->name)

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
                            <h1 class="h4 mb-0 text-primary">Edit Kecamatan {{ $kecamatan->name }}</h1>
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
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-check-circle me-1"></i>{{ session('success') }}</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <!-- Current Data Info (optional info card, tetap seragam gaya) -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="section-title mb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Data Saat Ini
                    </h6>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="badge bg-primary">📍 Kecamatan</span>
                        <strong>{{ $kecamatan->name }}</strong>
                        <span class="text-muted">•</span>
                        <span class="text-muted">ID: #{{ $kecamatan->id }}</span>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Dibuat: {{ $kecamatan->created_at->setTimezone('Asia/Jakarta')->format('d M Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-4">
            <form action="{{ route('kecamatan.update', $kecamatan) }}" method="POST">
                @csrf
                @method('PUT')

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
                                           value="{{ old('name', $kecamatan->name) }}"
                                           placeholder="Contoh: Amuntai Utara"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Pastikan nama kecamatan unik dan sesuai data resmi
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons (disamakan dengan create: di luar form-section) -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-save text-white">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('kecamatan.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>    
                        </div>
                    </div>

                    <!-- RIGHT COLUMN - Info & Statistics -->
                    <div class="col-lg-4">
                        <!-- Current Data Summary -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-clipboard-check text-info me-2"></i>Data Saat Ini
                            </h6>
                            <div class="mb-2">
                                <label class="form-label-sm">Nama Kecamatan</label>
                                <div class="display-value">{{ $kecamatan->name }}</div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-sm">ID Kecamatan</label>
                                <div class="display-value">#{{ $kecamatan->id }}</div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-sm">Dibuat</label>
                                <div class="display-value">{{ $kecamatan->created_at->setTimezone('Asia/Jakarta')->format('d M Y') }}</div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-chart-bar text-success me-2"></i>Statistik Data
                            </h6>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label-sm">Desa/Kelurahan</label>
                                    <div class="display-value">{{ $kecamatan->administrativeRegions()->count() ?? 0 }}</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label-sm">BTS Sites</label>
                                    <div class="display-value">{{ $kecamatan->transceivers()->count() ?? 0 }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Warning Notice -->
                        <div class="form-section p-3" style="border-left-color: #ffc107;">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>Perhatian
                            </h6>
                            <div class="coordinate-info mb-2">
                                <small class="text-warning">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Perubahan nama akan mempengaruhi data terkait
                                </small>
                            </div>
                            <div class="coordinate-info mb-2">
                                <small class="text-warning">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Data desa/kelurahan tetap terhubung
                                </small>
                            </div>
                            <div class="coordinate-info">
                                <small class="text-warning">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Data BTS tetap terhubung
                                </small>
                            </div>
                        </div>
                    </div>
                </div> <!-- /row -->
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
    .section-title { font-size: 14px; font-weight: 600; margin-bottom: 12px; }
    .form-label-sm { font-size: 12px; font-weight: 500; margin-bottom: 4px; color: #495057; }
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
    @media (max-width: 992px) { .col-lg-8:first-child { margin-bottom: 20px; } }
    @media (min-width: 1200px) { .container-fluid { max-width: 1140px; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto focus and select text
    const nameInput = document.getElementById('name');
    nameInput?.focus();
    nameInput?.select();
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
