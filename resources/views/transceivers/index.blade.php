@extends('layouts.app')

@section('title', 'Daftar Transceiver')

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header with Stats -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-tower-broadcast fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Daftar BTS</h1>
                            <small class="text-muted">Kabupaten Hulu Sungai Utara </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-2">
                        <!-- Compact Stats Cards -->
                        <div class="col-3">
                            <div class="stats-card stats-total" data-bs-toggle="tooltip" title="Total BTS yang terdaftar">
                                <div class="stats-icon">
                                    <i class="fas fa-tower-broadcast"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="totalStats">{{ $totalTransceivers ?? 0 }}</div>
                                    <div class="stats-label">Total BTS</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stats-card stats-active" data-bs-toggle="tooltip" title="BTS yang beroperasi normal">
                                <div class="stats-icon">
                                    <i class="fas fa-signal"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="activeStats">{{ $activeTransceivers ?? 0 }}</div>
                                    <div class="stats-label">Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stats-card stats-inactive" data-bs-toggle="tooltip" title="BTS yang tidak beroperasi">
                                <div class="stats-icon">
                                    <i class="fas fa-times"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="inactiveStats">{{ $inactiveTransceivers ?? 0 }}</div>
                                    <div class="stats-label">Tidak Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stats-card stats-maintenance" data-bs-toggle="tooltip" title="BTS dalam pemeliharaan">
                                <div class="stats-icon">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="maintenanceStats">{{ $maintenanceTransceivers ?? 0 }}</div>
                                    <div class="stats-label">Maintenance</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔥 SIMPLIFIED ACTION BAR - NO COLLAPSIBLE FILTERS -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <!-- Main Action Row -->
            <div class="row align-items-center mb-3">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <a href="{{ route('transceivers.create') }}" class="btn btn-save text-white btn-sm">
                            <i class="fas fa-plus me-1"></i>Tambah BTS
                        </a>

                        <!-- 🔥 ONLY EXCEL & PDF EXPORT -->
                        <a href="{{ route('transceivers.export', ['format' => 'excel']) }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-file-excel me-1"></i>Export Excel
                        </a>
                        <a href="{{ route('transceivers.export', ['format' => 'pdf']) }}" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </a>

                        <!-- (Opsional) Dropdown Urutkan -->
                        @php
  $qSort = request('sort', 'created_at');
  $qDir  = strtolower(request('direction', 'desc'));
  $labelSort = 'Terbaru ditambahkan';
  if ($qSort==='created_at' && $qDir==='asc')  $labelSort = 'Tertua ditambahkan';
@endphp

<div class="dropdown">
  <button class="btn btn-outline-secondary btn-sm dropdown-toggle sort-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fas fa-sort me-2"></i>
    <span class="sort-label">{{ $labelSort }}</span>
  </button>
  <ul class="dropdown-menu dropdown-menu-end shadow" style="z-index:2000">
    <li>
      <a class="dropdown-item {{ ($qSort==='created_at' && $qDir==='desc') ? 'active' : '' }}"
         href="javascript:void(0)" onclick="sortTable('created_at')" data-direction="desc">
        Terbaru ditambahkan
      </a>
    </li>
    <li>
      <a class="dropdown-item {{ ($qSort==='created_at' && $qDir==='asc') ? 'active' : '' }}"
         href="javascript:void(0)" onclick="sortTable('created_at')" data-direction="asc">
        Tertua ditambahkan
      </a>
    </li>   
    
  </ul>
</div>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center justify-content-end flex-wrap gap-2">
                        <!-- Search -->
                        <div class="input-group" style="width: 300px;">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="searchInput" 
                                   placeholder="Cari BTS..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 🔥 ALWAYS VISIBLE FILTERS ROW -->
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label-sm">Status</label>
                    <select class="form-select form-select-sm" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>🟢 Aktif</option>
                        <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>🔴 Tidak Aktif</option>
                        <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>🟡 Dalam Perbaikan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-sm">Kecamatan</label>
                    <select class="form-select form-select-sm" id="kecamatanFilter">
                        <option value="">Semua Kecamatan</option>
                        @if(isset($kecamatans))
                            @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan->id }}" {{ request('kecamatan_id') == $kecamatan->id ? 'selected' : '' }}>
                                    {{ $kecamatan->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-sm">Pemilik Menara</label>
                    <select class="form-select form-select-sm" id="pemilikFilter">
                        <option value="">Semua Pemilik</option>
                        @if(isset($pemilikMenaras))
                            @foreach($pemilikMenaras as $pemilik)
                                <option value="{{ $pemilik }}" {{ request('pemilik_menara') == $pemilik ? 'selected' : '' }}>
                                    {{ $pemilik }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-sm">Per Halaman</label>
                    <div class="d-flex gap-1">
                        <select class="form-select form-select-sm" id="perPageFilter">
                            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <button type="button" class="btn btn-primary btn-sm" onclick="applyFilters()">
                            <i class="fas fa-search"></i>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="clearAllFilters()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- 🔥 SIMPLIFIED DATA TABLE - NO CHECKBOXES -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                @php
                    $activeSort = request('sort', 'created_at');
                    $activeDir  = strtolower(request('direction', 'desc'));
                    $arrow = fn($isActive, $dir) => $isActive ? ($dir==='asc' ? 'up' : 'down') : null;
                @endphp
                <table class="table table-hover mb-0" id="transceiverTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th>
                                @php
                                  $isSite = $activeSort === 'site_name';
                                  $icon   = $arrow($isSite, $activeDir);
                                @endphp
                                <a href="javascript:void(0)" onclick="sortTable('site_name')" class="text-white text-decoration-none">
                                    BTS Info
                                    
                                </a>
                            </th>
                            <th>Lokasi</th>
                            <th>Koordinat</th>
                            <th class="text-center" style="width: 100px;">
                                @php
                                  $isStatus = $activeSort === 'status';
                                  $iconS    = $arrow($isStatus, $activeDir);
                                @endphp
                                <a href="javascript:void(0)" onclick="sortTable('status')" class="text-white text-decoration-none">
                                    Status
                                    
                                </a>
                            </th>
                            <th class="text-center" style="width: 120px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transceivers as $index => $transceiver)
                            <tr class="transceiver-row" data-status="{{ $transceiver->status }}" data-id="{{ $transceiver->id }}">
                                <td class="text-center">
                                    <small class="text-muted">{{ $transceivers->firstItem() + $index }}</small>
                                </td>
                                <td>
                                    <div class="bts-info">
                                        <div class="bts-name">
                                            <strong>{{ $transceiver->display_name }}</strong>
                                        </div>
                                        @if($transceiver->no)
                                            <small class="text-muted d-block">No: {{ $transceiver->no }}</small>
                                        @endif
                                        @if($transceiver->site_id)
                                            <small class="text-muted d-block">ID: {{ $transceiver->site_id }}</small>
                                        @endif
                                        <small class="text-muted d-block">{{ $transceiver->pemilik_menara }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="location-info">
                                        <div>{{ Str::limit($transceiver->alamat, 40) }}</div>
                                        <small class="text-muted">
                                            {{ $transceiver->administrativeRegion->name ?? 'N/A' }}, 
                                            {{ $transceiver->administrativeRegion->kecamatan->name ?? 'N/A' }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    @if($transceiver->latitude && $transceiver->longitude)
                                        <div class="coordinate-info">
                                            <small class="d-block">{{ number_format($transceiver->latitude, 6) }}</small>
                                            <small class="d-block">{{ number_format($transceiver->longitude, 6) }}</small>
                                            <a href="https://maps.google.com/maps?q={{ $transceiver->latitude }},{{ $transceiver->longitude }}" 
                                               target="_blank" class="btn btn-outline-info btn-xs mt-1" title="Lihat di Google Maps">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </a>
                                        </div>
                                    @else
                                        <small class="text-muted">Tidak ada koordinat</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $transceiver->status_badge_class }} status-badge">
                                        @if($transceiver->status == 'Aktif')
                                            <i class="fas fa-signal me-1"></i>
                                        @elseif($transceiver->status == 'Maintenance')
                                            <i class="fas fa-tools me-1"></i>
                                        @else
                                            <i class="fas fa-times me-1"></i>
                                        @endif
                                        {{ $transceiver->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('transceivers.show', $transceiver) }}" 
                                           class="btn btn-outline-info btn-xs" title="Detail" data-bs-toggle="tooltip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transceivers.edit', $transceiver) }}" 
                                           class="btn btn-outline-warning btn-xs" title="Edit" data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-xs" 
                                                onclick="deleteTransceiver({{ $transceiver->id }}, '{{ $transceiver->display_name }}')" 
                                                title="Hapus" data-bs-toggle="tooltip">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-tower-broadcast fa-4x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data BTS</h5>
                                        <p class="text-muted mb-3">
                                            @if(request()->hasAny(['search', 'status', 'kecamatan_id', 'pemilik_menara']))
                                                Tidak ada data yang sesuai dengan filter pencarian.
                                            @else
                                                Mulai dengan menambahkan BTS pertama Anda.
                                            @endif
                                        </p>
                                        @if(request()->hasAny(['search', 'status', 'kecamatan_id', 'pemilik_menara']))
                                            <button type="button" class="btn btn-outline-primary me-2" onclick="clearAllFilters()">
                                                <i class="fas fa-times me-1"></i>Reset Filter
                                            </button>
                                        @endif
                                        <a href="{{ route('transceivers.create') }}" class="btn btn-save text-white">
                                            <i class="fas fa-plus me-2"></i>Tambah BTS
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($transceivers->hasPages())
                <div class="card-footer bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted mb-2 mb-md-0">
                            Menampilkan {{ $transceivers->firstItem() }} - {{ $transceivers->lastItem() }} 
                            dari {{ $transceivers->total() }} data
                        </small>
                        <div>
                            {{ $transceivers->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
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
    
    /* === Samakan tampilan kartu dengan halaman lain (shadow halus + clip sudut) === */
    .form-card{ 
        background: rgba(255,255,255,0.98);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-radius: 16px; 
        border: 1px solid rgba(17,24,39,0.06); 
        box-shadow:
          0 10px 24px rgba(17,24,39,0.12),
          0 2px 6px rgba(17,24,39,0.06);
        overflow: hidden; /* penting: thead/table ter-clip mengikuti radius */
    }

    /* thead/table nggak 'nyembul' dari sudut card */
    .table-responsive { 
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        overflow: hidden;
    }
    
    /* Table Styles (soft dark header) */
    .table th {
        border: none;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 8px;
        background: linear-gradient(180deg, #3c4248 0%, #2f3439 100%) !important;
    }
    
    .table td {
        border: none;
        padding: 12px 8px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    /* Info cell styles */
    .bts-info .bts-name { font-size: 14px; color: #495057; }
    .location-info { font-size: 13px; line-height: 1.3; }
    .coordinate-info { font-size: 11px; line-height: 1.2; }
    
    /* Status badge */
    .status-badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 500;
    }
    
    .btn-xs { padding: 2px 6px; font-size: 10px; border-radius: 4px; }
    
    .btn-save { 
        background: linear-gradient(45deg, #28a745, #20c997); 
        border: none; 
        border-radius: 8px; 
    }
    
    .empty-state { padding: 40px 20px; }
    
    /* Focus ring */
    .form-control:focus, .form-select:focus { 
        border-color: #667eea; 
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); 
    }
    
    .form-label-sm { font-size: 11px; font-weight: 500; margin-bottom: 2px; color: #6c757d; }
    
    /* Stats Cards (konsisten) */
    .stats-card {
        background: rgba(255,255,255,0.96);
        border-radius: 12px;
        padding: 8px;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid rgba(17,24,39,0.06);
        box-shadow: 0 4px 12px rgba(17,24,39,0.08);
        cursor: pointer;
    }
    .stats-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(17,24,39,0.12); }
    .stats-total .stats-icon { color: #6f42c1; }
    .stats-active .stats-icon { color: #28a745; }
    .stats-inactive .stats-icon { color: #dc3545; }
    .stats-maintenance .stats-icon { color: #ffc107; }
    .stats-icon { font-size: 16px; margin-bottom: 4px; }
    .stats-number { font-size: 18px; font-weight: bold; line-height: 1; transition: all 0.3s; }
    .stats-label { font-size: 10px; color: #6c757d; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
    
    /* Animations */
    .stats-number { counter-reset: num var(--num); }
    @keyframes countUp { from { opacity: 0; transform: translateY(10px);} to { opacity: 1; transform: translateY(0);} }
    .stats-card.animate .stats-number { animation: countUp 0.5s ease-out; }

    /* Konsistensi tombol urutkan */
    .sort-btn{
      display:inline-flex;
      align-items:center;
      gap:.25rem;
      min-width:200px;
      justify-content:flex-start;
    }
    .sort-btn .sort-label{
      flex:1;
      text-align:left;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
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

    // Real-time search and filter
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableRows = document.querySelectorAll('.transceiver-row');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        
        let visibleCount = 0;
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.dataset.status;
            
            const matchSearch = !searchTerm || text.includes(searchTerm);
            const matchStatus = !statusValue || status === statusValue;
            
            if (matchSearch && matchStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Debounced search
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterTable, 300);
    });
    
    statusFilter.addEventListener('change', filterTable);
    
    // Animate stats on load
    setTimeout(() => {
        document.querySelectorAll('.stats-card').forEach(card => {
            card.classList.add('animate');
        });
    }, 100);
});

// Enhanced delete confirmation
function deleteTransceiver(id, name) {
    document.getElementById('deleteBtsName').textContent = name;
    document.getElementById('deleteForm').action = `/transceivers/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Filter functions
function applyFilters() {
    const params = new URLSearchParams();
    
    const search = document.getElementById('searchInput').value;
    if (search) params.append('search', search);
    
    const status = document.getElementById('statusFilter').value;
    if (status) params.append('status', status);
    
    const kecamatan = document.getElementById('kecamatanFilter').value;
    if (kecamatan) params.append('kecamatan_id', kecamatan);
    
    const pemilik = document.getElementById('pemilikFilter').value;
    if (pemilik) params.append('pemilik_menara', pemilik);
    
    const perPage = document.getElementById('perPageFilter').value;
    if (perPage && perPage !== '15') params.append('per_page', perPage);
    
    window.location.href = '{{ route("transceivers.index") }}' + (params.toString() ? '?' + params.toString() : '');
}

function clearAllFilters() {
    window.location.href = '{{ route('transceivers.index') }}';
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    applyFilters();
}

// Sorting helper: toggle asc/desc untuk field,
// atau gunakan arah spesifik jika dipanggil dari dropdown (pakai data-direction).
function sortTable(column) {
    const url = new URL(window.location.href);
    const params = url.searchParams;
    const currentField = params.get('sort');
    const currentDir = (params.get('direction') || 'desc').toLowerCase();

    // Jika link dropdown punya data-direction, pakai itu
    const caller = event?.target?.closest('a[data-direction]');
    if (caller) {
        params.set('sort', column);
        params.set('direction', caller.getAttribute('data-direction'));
        params.set('page', '1'); // reset halaman
        window.location.search = params.toString();
        return;
    }

    // Toggle jika klik header kolom yang sama
    let nextDir = 'asc';
    if (currentField === column) {
        nextDir = currentDir === 'asc' ? 'desc' : 'asc';
    }
    params.set('sort', column);
    params.set('direction', nextDir);
    params.set('page', '1'); // reset halaman
    window.location.search = params.toString();
}

function refreshData() {
    window.location.reload();
}
</script>
@endpush
@endsection
