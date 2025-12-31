@extends('layouts.app')

@section('title', 'Detail BTS - ' . ($transceiver->site_name ?: 'BTS #' . $transceiver->id))

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-eye fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Detail BTS</h1>
                            <small class="text-muted">User: MukarramLuthfiAlManfaluti | {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('transceivers.index') }}" class="btn btn-cancel text-white btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-check-circle me-1"></i>{{ session('success') }}</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-exclamation-triangle me-1"></i>{{ session('error') }}</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Single Card Layout - All Sections -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-4">
            <div class="row g-4">
                
                <!-- LEFT COLUMN - Basic Info + Location -->
                <div class="col-lg-6">
                    
                    <!-- Basic Information -->
                    <div class="form-section p-3 mb-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>Informasi Dasar
                        </h6>
                        
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-sm">Nomor BTS</label>
                                <div class="display-value">{{ $transceiver->no ?: 'Belum diatur' }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Site ID</label>
                                <div class="display-value">{{ $transceiver->site_id ?: 'Tidak ada' }}</div>
                            </div>
                        </div>
                        
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-sm">Nama Site</label>
                                <div class="display-value-large">{{ $transceiver->site_name ?: 'Nama belum diatur' }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Pemilik Menara</label>
                                <div class="display-value-large">{{ $transceiver->pemilik_menara }}</div>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label-sm">Alamat Lengkap</label>
                            <div class="display-address">{{ $transceiver->alamat }}</div>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="form-section p-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-map-marker-alt text-success me-2"></i>Lokasi
                        </h6>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label-sm">Kecamatan</label>
                                <div class="display-value">{{ $transceiver->administrativeRegion->kecamatan->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">{{ $transceiver->administrativeRegion->type ?? 'Desa/Kelurahan' }}</label>
                                <div class="display-value">{{ $transceiver->administrativeRegion->name ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">Latitude</label>
                                <div class="display-value">{{ $transceiver->latitude ? number_format($transceiver->latitude, 6) : 'Tidak ada' }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Longitude</label>
                                <div class="display-value">{{ $transceiver->longitude ? number_format($transceiver->longitude, 6) : 'Tidak ada' }}</div>
                            </div>
                        </div>
                        
                        @if($transceiver->latitude && $transceiver->longitude)
                            @php
                                $coordinateValid = ($transceiver->latitude >= -90 && $transceiver->latitude <= 90) && 
                                                 ($transceiver->longitude >= -180 && $transceiver->longitude <= 180);
                            @endphp
                            
                            <div class="coordinate-info mt-2">
                                @if($coordinateValid)
                                    <small class="text-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Koordinat valid | 
                                        <a href="https://www.google.com/maps?q={{ $transceiver->latitude }},{{ $transceiver->longitude }}" 
                                           target="_blank" class="text-primary">Lihat di Google Maps</a>
                                    </small>
                                @else
                                    <small class="text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Koordinat diluar rentang normal
                                    </small>
                                @endif
                            </div>
                        @else
                            <div class="coordinate-info mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Koordinat GPS belum diinput
                                </small>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- RIGHT COLUMN - Status + Timestamps -->
                <div class="col-lg-6">
                    
                    <!-- Status Section -->
                    <div class="form-section p-3 mb-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-signal text-warning me-2"></i>Status
                        </h6>
                        
                        <div class="mb-3">
                            <label class="form-label-sm">Status Operasional</label>
                            <div class="status-display mt-2">
                                @if($transceiver->status == 'Aktif')
                                    <div class="status-badge status-active">
                                        <i class="fas fa-check-circle me-1"></i>
                                        {{ $transceiver->status }}
                                        <small class="d-block">BTS beroperasi normal</small>
                                    </div>
                                @elseif($transceiver->status == 'Dalam Perbaikan')
                                    <div class="status-badge status-maintenance">
                                        <i class="fas fa-tools me-1"></i>
                                        {{ $transceiver->status }}
                                        <small class="d-block">BTS sedang diperbaiki</small>
                                    </div>
                                @else
                                    <div class="status-badge status-inactive">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $transceiver->status }}
                                        <small class="d-block">BTS tidak beroperasi</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timestamps Section -->
                    <div class="form-section p-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-clock text-info me-2"></i>Informasi Waktu
                        </h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">Dibuat</label>
                                <div class="display-value">{{ $transceiver->created_at->setTimezone('Asia/Jakarta')->format('d M Y') }}</div>
                                <small class="text-muted">{{ $transceiver->created_at->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</small>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Diupdate</label>
                                <div class="display-value">{{ $transceiver->updated_at->setTimezone('Asia/Jakarta')->format('d M Y') }}</div>
                                <small class="text-muted">{{ $transceiver->updated_at->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</small>
                            </div>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                Dikelola oleh: MukarramLuthfiAlManfaluti
                            </small>
                        </div>
                        
                        <div class="mt-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Data BTS ID: {{ $transceiver->id }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Info Bar -->
            <div class="mt-4 pt-3 border-top">
                <div class="text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Terakhir dilihat: {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 bg-danger text-white">
                <h6 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-trash fa-3x text-danger mb-3"></i>
                <h5>Yakin ingin menghapus BTS ini?</h5>
                <p class="text-muted mb-3" id="deleteBtsName">-</p>
                <div class="alert alert-warning border-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Data yang dihapus tidak dapat dikembalikan!
                    </small>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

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
    
    .display-value-large {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        background: rgba(255, 255, 255, 0.7);
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        min-height: 35px;
        display: flex;
        align-items: center;
    }
    
    .display-address {
        font-size: 13px;
        color: #495057;
        background: rgba(255, 255, 255, 0.7);
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        min-height: 60px;
        line-height: 1.4;
    }
    
    .status-display {
        text-align: center;
    }
    
    .status-badge {
        padding: 15px 20px;
        border-radius: 10px;
        color: white;
        font-size: 14px;
        font-weight: 600;
    }
    
    .status-badge.status-active {
        background: linear-gradient(45deg, #28a745, #20c997);
    }
    
    .status-badge.status-inactive {
        background: linear-gradient(45deg, #dc3545, #c82333);
    }
    
    .status-badge.status-maintenance {
        background: linear-gradient(45deg, #ffc107, #e0a800);
        color: #000;
    }
    
    .status-badge small {
        font-size: 11px;
        opacity: 0.9;
        font-weight: normal;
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
        .col-lg-6:first-child {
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
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Enhanced delete confirmation
function deleteTransceiver(id, name) {
    document.getElementById('deleteBtsName').textContent = name;
    document.getElementById('deleteForm').action = `/transceivers/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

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
@endsection