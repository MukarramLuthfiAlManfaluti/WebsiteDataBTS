@extends('layouts.app')

@section('title', 'Detail ' . $administrativeRegion->type . ' - ' . $administrativeRegion->name)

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
                            <h1 class="h4 mb-0 text-primary">Detail {{ $administrativeRegion->type }} {{ $administrativeRegion->name }}</h1>
                            <small class="text-muted">User: MukarramLuthfiAlManfaluti | {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('administrative-regions.index') }}" class="btn btn-cancel text-white btn-sm">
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
                
                <!-- LEFT COLUMN - Basic Info + Statistics -->
                <div class="col-lg-6">
                    
                    <!-- Basic Information -->
                    <div class="form-section p-3 mb-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>Informasi Dasar
                        </h6>
                        
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-sm">ID {{ $administrativeRegion->type }}</label>
                                <div class="display-value">#{{ $administrativeRegion->id }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Nama {{ $administrativeRegion->type }}</label>
                                <div class="display-value-large">{{ $administrativeRegion->name }}</div>
                            </div>
                        </div>
                        
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">Tipe</label>
                                <div class="display-value">
                                    @if($administrativeRegion->type == 'Desa')
                                        <span class="badge bg-success">🌾 {{ $administrativeRegion->type }}</span>
                                    @else
                                        <span class="badge bg-info">🏢 {{ $administrativeRegion->type }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Kecamatan</label>
                                <div class="display-value">{{ $administrativeRegion->kecamatan->name }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Information -->
                    <div class="form-section p-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-chart-bar text-success me-2"></i>Statistik BTS
                        </h6>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label-sm">Total BTS</label>
                                <div class="display-value">{{ $stats['total_transceivers'] ?? 0 }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">BTS Aktif</label>
                                <div class="display-value">{{ $stats['active_transceivers'] ?? 0 }}</div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">BTS Tidak Aktif</label>
                                <div class="display-value">{{ $stats['inactive_transceivers'] ?? 0 }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Dalam Perbaikan</label>
                                <div class="display-value">{{ $stats['maintenance_transceivers'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN - Timestamps + Quick Info -->
                <div class="col-lg-6">
                    
                    <!-- Timestamps Section -->
                    <div class="form-section p-3 mb-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-clock text-info me-2"></i>Informasi Waktu
                        </h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">Dibuat</label>
                                <div class="display-value">{{ $administrativeRegion->created_at->setTimezone('Asia/Jakarta')->format('d M Y') }}</div>
                                <small class="text-muted">{{ $administrativeRegion->created_at->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</small>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">Diupdate</label>
                                <div class="display-value">{{ $administrativeRegion->updated_at->setTimezone('Asia/Jakarta')->format('d M Y') }}</div>
                                <small class="text-muted">{{ $administrativeRegion->updated_at->setTimezone('Asia/Jakarta')->format('H:i:s') }} WIB</small>
                            </div>
                        </div>
                        
                        <div class="row g-2 mt-2">
                            <div class="col-12">
                                <div class="coordinate-info">
                                    <small class="text-success">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $administrativeRegion->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links Section -->
                    <div class="form-section p-3">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-link text-warning me-2"></i>Tautan Terkait
                        </h6>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-12">
                                <label class="form-label-sm">Kecamatan Induk</label>
                                <div class="display-value">
                                    <a href="{{ route('kecamatan.show', $administrativeRegion->kecamatan) }}" class="text-decoration-none">
                                        <i class="fas fa-map-marked-alt text-primary me-2"></i>
                                        {{ $administrativeRegion->kecamatan->name }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-sm">Total {{ $administrativeRegion->type }}</label>
                                <div class="display-value">
                                    <a href="{{ route('administrative-regions.index') }}?kecamatan_id={{ $administrativeRegion->kecamatan_id }}" class="text-decoration-none">
                                        {{ $administrativeRegion->kecamatan->administrativeRegions()->where('type', $administrativeRegion->type)->count() }} {{ $administrativeRegion->type }}
                                    </a>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label-sm">BTS di Kecamatan</label>
                                <div class="display-value">
                                    <a href="{{ route('transceivers.index') }}?kecamatan_id={{ $administrativeRegion->kecamatan_id }}" class="text-decoration-none">
                                        {{ $administrativeRegion->kecamatan->transceivers()->count() }} BTS
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- BTS List -->
    @if($administrativeRegion->transceivers && $administrativeRegion->transceivers->count() > 0)
    <div class="card form-card shadow-lg mt-3">
        <div class="card-body p-4">
            <h6 class="section-title mb-3">
                <i class="fas fa-broadcast-tower text-primary me-2"></i>Daftar BTS Sites ({{ $administrativeRegion->transceivers->count() }})
            </h6>
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="8%" class="text-center">#</th>
                            <th>Site ID</th>
                            <th>Nama Site</th>
                            <th>No BTS</th>
                            <th width="15%" class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($administrativeRegion->transceivers as $index => $bts)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td><strong>{{ $bts->site_id ?: 'N/A' }}</strong></td>
                            <td>{{ $bts->site_name ?: 'Nama belum diatur' }}</td>
                            <td>{{ $bts->no ?: 'Belum diatur' }}</td>
                            <td class="text-center">
                                @if($bts->status == 'Aktif')
                                    <span class="badge bg-success">{{ $bts->status }}</span>
                                @elseif($bts->status == 'Tidak Aktif')
                                    <span class="badge bg-danger">{{ $bts->status }}</span>
                                @else
                                    <span class="badge bg-warning">{{ $bts->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('transceivers.show', $bts) }}" 
                                       class="btn btn-outline-info btn-xs" title="Detail" data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('transceivers.edit', $bts) }}" 
                                       class="btn btn-outline-warning btn-xs" title="Edit" data-bs-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card form-card shadow-lg mt-3">
        <div class="card-body p-4 text-center">
            <i class="fas fa-broadcast-tower fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada data BTS</h5>
            <p class="text-muted">Belum ada BTS yang terdaftar di {{ $administrativeRegion->type }} ini</p>
            <a href="{{ route('transceivers.create') }}" class="btn btn-save text-white">
                <i class="fas fa-plus me-2"></i>Tambah BTS
            </a>
        </div>
    </div>
    @endif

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
    
    /* Table Styles */
    .table th {
        border: none;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 8px;
        background: linear-gradient(45deg, #343a40, #495057) !important;
    }
    
    .table td {
        border: none;
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    .btn-xs {
        padding: 2px 6px;
        font-size: 10px;
        border-radius: 4px;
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