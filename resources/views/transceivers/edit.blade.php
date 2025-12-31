@extends('layouts.app')

@section('title', 'Edit BTS - ' . ($transceiver->site_name ?: 'BTS #' . $transceiver->id))

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Edit Data BTS</h1>
                            <small class="text-muted">{{ $transceiver->site_name ?: 'BTS #' . $transceiver->id }} | ID: {{ $transceiver->id }}</small>
                            <small class="text-muted d-block">User: MukarramLuthfiAlManfaluti | {{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                    </div>
                </div>
                <!-- 🔥 FIX: TAMBAHKAN KEMBALI COL-LG-4 YANG HILANG -->
                <div class="col-lg-4 text-end">
                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2" role="alert">
            <small><i class="fas fa-exclamation-triangle me-1"></i><strong>Error:</strong> {{ $errors->first() }}</small>
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    <!-- Compact Main Form -->
    <form action="{{ route('transceivers.update', $transceiver) }}" method="POST" id="transceiverForm" novalidate>
        @csrf
        @method('PUT')
        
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
                                    <label for="no" class="form-label-sm">Nomor BTS</label>
                                    <input type="text" class="form-control form-control-sm @error('no') is-invalid @enderror" 
                                           id="no" name="no" value="{{ old('no', $transceiver->no) }}" placeholder="BTS-001">
                                    @error('no')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6">
                                    <label for="site_id" class="form-label-sm required-field">Site ID</label>
                                    <input type="text" class="form-control form-control-sm @error('site_id') is-invalid @enderror" 
                                           id="site_id" name="site_id" value="{{ old('site_id', $transceiver->site_id) }}" 
                                           placeholder="HSU001" required>
                                    @error('site_id')<div class="invalid-feedback d-block"><small>{{ $message }}</small></div>@enderror
                                    <div id="site-id-feedback" class="invalid-feedback" style="display: none;"></div>
                                    <small class="form-text text-muted">Minimal 3 karakter, harus unik</small>
                                </div>
                            </div>
                            
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label for="site_name" class="form-label-sm">Nama Site</label>
                                    <input type="text" class="form-control form-control-sm @error('site_name') is-invalid @enderror" 
                                           id="site_name" name="site_name" value="{{ old('site_name', $transceiver->site_name) }}" placeholder="BTS Amuntai">
                                    @error('site_name')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6">
                                    <label for="pemilik_menara" class="form-label-sm required-field">Pemilik Menara</label>
                                    <input type="text" class="form-control form-control-sm @error('pemilik_menara') is-invalid @enderror" 
                                           id="pemilik_menara" name="pemilik_menara" value="{{ old('pemilik_menara', $transceiver->pemilik_menara) }}" 
                                           placeholder="PT. Telkomsel" required>
                                    @error('pemilik_menara')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            
                            <div class="mb-2">
                                <label for="alamat" class="form-label-sm required-field">Alamat Lengkap</label>
                                <textarea class="form-control form-control-sm @error('alamat') is-invalid @enderror" 
                                          id="alamat" name="alamat" rows="2" required
                                          placeholder="Alamat lengkap lokasi BTS...">{{ old('alamat', $transceiver->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="form-section p-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-map-marker-alt text-success me-2"></i>Lokasi
                            </h6>
                            
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="kecamatan_id" class="form-label-sm required-field">Kecamatan</label>
                                    <select class="form-select form-select-sm @error('kecamatan_id') is-invalid @enderror" 
                                            id="kecamatan_id" name="kecamatan_id" required>
                                        <option value="">Pilih Kecamatan</option>
                                        @foreach($kecamatans as $kecamatan)
                                            <option value="{{ $kecamatan->id }}" 
                                                    {{ old('kecamatan_id', $transceiver->administrativeRegion->kecamatan_id ?? '') == $kecamatan->id ? 'selected' : '' }}>
                                                {{ $kecamatan->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kecamatan_id')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6">
                                    <label for="administrative_region_id" class="form-label-sm required-field">Desa/Kelurahan</label>
                                    <select class="form-select form-select-sm @error('administrative_region_id') is-invalid @enderror" 
                                            id="administrative_region_id" name="administrative_region_id" required>
                                        <option value="">Pilih Desa/Kelurahan</option>
                                        @foreach($administrativeRegions as $region)
                                            <option value="{{ $region->id }}" 
                                                    data-kecamatan="{{ $region->kecamatan_id }}"
                                                    {{ old('administrative_region_id', $transceiver->administrative_region_id) == $region->id ? 'selected' : '' }}>
                                                {{ $region->name }} ({{ $region->type }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('administrative_region_id')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="latitude" class="form-label-sm">Latitude</label>
                                    <input type="number" class="form-control form-control-sm @error('latitude') is-invalid @enderror" 
                                           id="latitude" name="latitude" step="0.000001" value="{{ old('latitude', $transceiver->latitude) }}" 
                                           placeholder="-2.123456">
                                    @error('latitude')<div class="invalid-feedback d-block"><small>{{ $message }}</small></div>@enderror
                                </div>
                                <div class="col-6">
                                    <label for="longitude" class="form-label-sm">Longitude</label>
                                    <input type="number" class="form-control form-control-sm @error('longitude') is-invalid @enderror" 
                                           id="longitude" name="longitude" step="0.000001" value="{{ old('longitude', $transceiver->longitude) }}" 
                                           placeholder="115.123456">
                                    @error('longitude')<div class="invalid-feedback d-block"><small>{{ $message }}</small></div>@enderror
                                </div>
                            </div>
                            
                            <div class="coordinate-info mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle text-info me-1"></i>
                                    Koordinat opsional. Latitude: -90 s/d 90, Longitude: -180 s/d 180. Koordinat valid akan tampil di peta.
                                    @if($transceiver->latitude || $transceiver->longitude)
                                        <br>Saat ini: {{ $transceiver->latitude ?? 'N/A' }}, {{ $transceiver->longitude ?? 'N/A' }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN - Status + Preview + Actions -->
                    <div class="col-lg-6">
                        
                        <!-- Status Section -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-signal text-warning me-2"></i>Status
                            </h6>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label-sm required-field">Status Operasional</label>
                                <select class="form-select form-select-sm @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="Aktif" {{ old('status', $transceiver->status) == 'Aktif' ? 'selected' : '' }}>
                                        🟢 Aktif
                                    </option>
                                    <option value="Tidak Aktif" {{ old('status', $transceiver->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                                        🔴 Tidak Aktif
                                    </option>
                                    <option value="Dalam Perbaikan" {{ old('status', $transceiver->status) == 'Dalam Perbaikan' ? 'selected' : '' }}>
                                        🟡 Dalam Perbaikan
                                    </option>
                                </select>
                                @error('status')<div class="invalid-feedback-sm">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="current-status-info">
                                <small class="text-muted">
                                    Status saat ini: 
                                    <span class="badge {{ $transceiver->status_badge_class }} status-badge">
                                        @if($transceiver->status == 'Aktif')
                                            <i class="fas fa-signal me-1"></i>
                                        @elseif($transceiver->status == 'Dalam Perbaikan')
                                            <i class="fas fa-tools me-1"></i>
                                        @else
                                            <i class="fas fa-times me-1"></i>
                                        @endif
                                        {{ $transceiver->status }}
                                    </span>
                                </small>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="form-section p-3 mb-3">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-eye text-info me-2"></i>Preview Data
                            </h6>
                            <div class="preview-content">
                                <div class="preview-item mb-1">
                                    <small class="text-muted">Site:</small>
                                    <small id="preview-site" class="fw-bold">{{ $transceiver->site_name ?: $transceiver->site_id ?: '-' }}</small>
                                </div>
                                <div class="preview-item mb-1">
                                    <small class="text-muted">Pemilik:</small>
                                    <small id="preview-owner" class="fw-bold">{{ $transceiver->pemilik_menara ?: '-' }}</small>
                                </div>
                                <div class="preview-item mb-1">
                                    <small class="text-muted">Lokasi:</small>
                                    <small id="preview-location" class="fw-bold">
                                        {{ $transceiver->administrativeRegion->name ?? '-' }}{{ $transceiver->administrativeRegion ? ', ' . $transceiver->administrativeRegion->kecamatan->name : '' }}
                                    </small>
                                </div>
                                <div class="preview-item">
                                    <small class="text-muted">Status:</small>
                                    <small id="preview-status" class="fw-bold">{{ $transceiver->status ?: '-' }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons - Clean Style -->
                        <div class="action-buttons p-3">
                            <div class="d-grid gap-2">
                                <!-- 🔥 WARNA KUNING UNTUK UPDATE BUTTON -->
                                <button type="submit" class="btn btn-update text-dark">
                                    <i class="fas fa-save me-2"></i>Update BTS
                                </button>
                                <a href="{{ route('transceivers.show', $transceiver) }}" class="btn btn-info text-white">
                                    <i class="fas fa-eye me-2"></i>Lihat Detail
                                </a>
                                <a href="{{ route('transceivers.index') }}" class="btn btn-cancel text-white">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Field (*) wajib diisi
                                </small>
                                <div class="mt-1">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Dibuat: {{ $transceiver->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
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
    
    .form-control, .form-select { 
        border-radius: 8px; 
        border: 2px solid #e9ecef; 
        transition: all 0.3s;
        font-size: 13px;
    }
    
    .form-control-sm, .form-select-sm {
        padding: 0.375rem 0.75rem;
        font-size: 13px;
    }
    
    .form-label-sm {
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 4px;
        color: #495057;
    }

    /* 🔥 CLEAN ACTION BUTTONS - NO BORDER */
    .action-buttons {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        /* NO border-left! */
    }

    /* 🔥 CUSTOM YELLOW UPDATE BUTTON */
    .btn-update {
        background: linear-gradient(45deg, #f1c40f, #f39c12);
        border: none;
        border-radius: 8px;
        font-size: 14px;
        color: #000;
        font-weight: 600;
    }

    .btn-update:hover {
        background: linear-gradient(45deg, #f39c12, #e67e22);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        color: #000;
    }
    
    .invalid-feedback-sm {
        font-size: 11px;
        color: #dc3545;
    }
    
    .form-control:focus, .form-select:focus { 
        border-color: #667eea; 
        box-shadow: 0 0 10px rgba(102, 126, 234, 0.3); 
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
    
    .required-field::after { 
        content: " *"; 
        color: #dc3545; 
        font-weight: bold; 
    }
    
    .preview-content {
        background: rgba(255, 255, 255, 0.7);
        border-radius: 6px;
        padding: 12px;
        min-height: 80px;
    }
    
    .preview-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .coordinate-info {
        background: rgba(255, 243, 205, 0.7);
        border-radius: 6px;
        padding: 8px;
        border: 1px solid #ffc107;
    }
    
    .current-status-info {
        background: rgba(255, 255, 255, 0.7);
        border-radius: 6px;
        padding: 8px;
        margin-top: 8px;
    }
    
    .status-badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 500;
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
    // Dynamic dropdown
    document.getElementById('kecamatan_id').addEventListener('change', function() {
        const kecamatanId = this.value;
        const administrativeRegionSelect = document.getElementById('administrative_region_id');
        
        // Filter existing options based on kecamatan
        filterRegions();
        updatePreview();
        
        // Also fetch fresh data from API if available
        if (kecamatanId) {
            fetch(`/api/administrative-regions/${kecamatanId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.regions) {
                        // Update with fresh data
                        administrativeRegionSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';
                        data.regions.forEach(region => {
                            const option = new Option(`${region.name} (${region.type})`, region.id);
                            administrativeRegionSelect.add(option);
                        });
                    }
                    updatePreview();
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback to filtering existing options
                    filterRegions();
                });
        }
    });

    // Filter administrative regions based on kecamatan selection
    function filterRegions() {
        const selectedKecamatan = document.getElementById('kecamatan_id').value;
        const regionSelect = document.getElementById('administrative_region_id');
        const allOptions = regionSelect.querySelectorAll('option');
        
        allOptions.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
                return;
            }
            
            const optionKecamatan = option.getAttribute('data-kecamatan');
            if (!selectedKecamatan || optionKecamatan === selectedKecamatan) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
        
        // Reset selection if current selection is not visible
        const currentSelection = regionSelect.value;
        const currentOption = regionSelect.querySelector(`option[value="${currentSelection}"]`);
        if (currentOption && currentOption.style.display === 'none') {
            regionSelect.value = '';
        }
    }

    // Real-time preview update
    // Site ID validation
    const siteIdInput = document.getElementById('site_id');
    const feedbackDiv = document.getElementById('site-id-feedback');
    const originalSiteId = '{{ $transceiver->site_id }}';
    let checkTimeout;

    siteIdInput.addEventListener('input', function() {
        clearTimeout(checkTimeout);
        const siteId = this.value.trim();
        
        // Reset styling
        this.classList.remove('is-invalid', 'is-valid');
        feedbackDiv.style.display = 'none';
        
        if (siteId.length === 0) {
            this.classList.add('is-invalid');
            feedbackDiv.innerHTML = '<small>Site ID wajib diisi</small>';
            feedbackDiv.style.display = 'block';
            return;
        }
        
        if (siteId.length < 3) {
            this.classList.add('is-invalid');
            feedbackDiv.innerHTML = '<small>Site ID minimal 3 karakter</small>';
            feedbackDiv.style.display = 'block';
            return;
        }
        
        // Check dengan regex
        if (!/^[A-Za-z0-9_-]+$/.test(siteId)) {
            this.classList.add('is-invalid');
            feedbackDiv.innerHTML = '<small>Site ID hanya boleh berisi huruf, angka, underscore, dan dash</small>';
            feedbackDiv.style.display = 'block';
            return;
        }
        
        // Skip check jika sama dengan original
        if (siteId === originalSiteId) {
            this.classList.add('is-valid');
            return;
        }
        
        // Check uniqueness setelah delay
        checkTimeout = setTimeout(() => {
            checkSiteIdUniqueness(siteId);
        }, 500);
    });

    function checkSiteIdUniqueness(siteId) {
        fetch(`{{ route('transceivers.check-site-id') }}?site_id=${encodeURIComponent(siteId)}&id={{ $transceiver->id }}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    siteIdInput.classList.add('is-invalid');
                    feedbackDiv.innerHTML = '<small>Site ID sudah digunakan, silakan gunakan yang lain</small>';
                    feedbackDiv.style.display = 'block';
                } else {
                    siteIdInput.classList.add('is-valid');
                    feedbackDiv.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error checking site ID:', error);
            });
    }

    // Real-time coordinate validation
    function validateCoordinate(input, min, max, name) {
        const value = input.value.trim();
        input.classList.remove('is-invalid', 'is-valid');
        
        if (value === '') {
            return; // Optional field
        }
        
        const numValue = parseFloat(value);
        
        if (isNaN(numValue)) {
            input.classList.add('is-invalid');
            input.title = `${name} harus berupa angka yang valid`;
        } else if (numValue < min || numValue > max) {
            input.classList.add('is-invalid');
            input.title = `${name} harus berada dalam rentang ${min} sampai ${max}`;
        } else {
            input.classList.add('is-valid');
            input.title = `${name} valid`;
        }
    }

    // Add coordinate validation listeners
    document.getElementById('latitude').addEventListener('input', function() {
        validateCoordinate(this, -90, 90, 'Latitude');
    });

    document.getElementById('longitude').addEventListener('input', function() {
        validateCoordinate(this, -180, 180, 'Longitude');
    });

    function updatePreview() {
        const siteName = document.getElementById('site_name').value || document.getElementById('site_id').value || '-';
        const owner = document.getElementById('pemilik_menara').value || '-';
        const kecamatan = document.getElementById('kecamatan_id').selectedOptions[0]?.text || '';
        const region = document.getElementById('administrative_region_id').selectedOptions[0]?.text || '';
        const location = kecamatan && region ? `${region}, ${kecamatan}` : '-';
        const status = document.getElementById('status').selectedOptions[0]?.text || '-';

        document.getElementById('preview-site').textContent = siteName;
        document.getElementById('preview-owner').textContent = owner;
        document.getElementById('preview-location').textContent = location;
        document.getElementById('preview-status').textContent = status;
    }

    // Add event listeners for real-time preview
    ['site_name', 'site_id', 'pemilik_menara', 'status'].forEach(fieldId => {
        document.getElementById(fieldId).addEventListener('input', updatePreview);
        document.getElementById(fieldId).addEventListener('change', updatePreview);
    });

    document.getElementById('administrative_region_id').addEventListener('change', updatePreview);

    // Form validation
    document.getElementById('transceiverForm').addEventListener('submit', function(e) {
        const siteId = document.getElementById('site_id').value.trim();
        const requiredFields = ['site_id', 'pemilik_menara', 'alamat', 'kecamatan_id', 'administrative_region_id', 'status'];
        let hasError = false;
        
        // Check Site ID first
        if (siteId.length < 3) {
            e.preventDefault();
            alert('Site ID minimal 3 karakter');
            document.getElementById('site_id').focus();
            return false;
        }
        
        if (siteIdInput.classList.contains('is-invalid')) {
            e.preventDefault();
            alert('Harap perbaiki error pada Site ID sebelum menyimpan');
            siteIdInput.focus();
            return false;
        }
        
        requiredFields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            field.classList.remove('is-invalid');
            
            if (!field.value || field.value.trim() === '') {
                field.classList.add('is-invalid');
                hasError = true;
            }
        });
        
        // Strict coordinate validation (blocking invalid coordinates)
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const latitude = parseFloat(latitudeInput.value);
        const longitude = parseFloat(longitudeInput.value);
        
        // Check if coordinates are filled but invalid
        let coordinateErrors = [];
        
        if (latitudeInput.value.trim() !== '') {
            if (isNaN(latitude)) {
                coordinateErrors.push('📍 Latitude harus berupa angka yang valid');
                latitudeInput.classList.add('is-invalid');
            } else if (latitude < -90 || latitude > 90) {
                coordinateErrors.push('📍 Latitude harus berada dalam rentang -90 sampai 90');
                latitudeInput.classList.add('is-invalid');
            } else {
                latitudeInput.classList.remove('is-invalid');
            }
        }
        
        if (longitudeInput.value.trim() !== '') {
            if (isNaN(longitude)) {
                coordinateErrors.push('📍 Longitude harus berupa angka yang valid');
                longitudeInput.classList.add('is-invalid');
            } else if (longitude < -180 || longitude > 180) {
                coordinateErrors.push('📍 Longitude harus berada dalam rentang -180 sampai 180');
                longitudeInput.classList.add('is-invalid');
            } else {
                longitudeInput.classList.remove('is-invalid');
            }
        }
        
        // Block form submission if coordinates are invalid
        if (coordinateErrors.length > 0) {
            e.preventDefault();
            alert('❌ Error Koordinat:\n\n' + coordinateErrors.join('\n') + '\n\nHarap perbaiki koordinat sebelum menyimpan.');
            // Focus on first invalid coordinate field
            if (latitudeInput.classList.contains('is-invalid')) {
                latitudeInput.focus();
            } else if (longitudeInput.classList.contains('is-invalid')) {
                longitudeInput.focus();
            }
            return false;
        }
        
        if (hasError) {
            e.preventDefault();
            alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
            // Focus on first invalid field
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) firstInvalid.focus();
        }
    });

    // Auto-clear validation errors
    document.querySelectorAll('input, select, textarea').forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            updatePreview();
        });
    });

    // Set initial state
    filterRegions();
    updatePreview();
});
</script>
@endpush
@endsection