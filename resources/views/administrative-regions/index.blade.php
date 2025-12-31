@extends('layouts.app')

@section('title', 'Daftar Desa/Kelurahan')

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header with Stats -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-home fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Daftar Desa/Kelurahan</h1>
                            <small class="text-muted">Kabupaten Hulu Sungai Utara</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-2">
                        <!-- Compact Stats Cards -->
                        <div class="col-4">
                            <div class="stats-card stats-total" data-bs-toggle="tooltip" title="Total Desa/Kelurahan yang terdaftar">
                                <div class="stats-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="totalStats">{{ $administrativeRegions->total() }}</div>
                                    <div class="stats-label">Total Desa/Kel</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card stats-active" data-bs-toggle="tooltip" title="Total Desa">
                                <div class="stats-icon">
                                    <i class="fas fa-tree"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="activeStats">{{ $administrativeRegions->where('type', 'Desa')->count() }}</div>
                                    <div class="stats-label">Total Desa</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card stats-maintenance" data-bs-toggle="tooltip" title="Total BTS yang ada">
                                <div class="stats-icon">
                                    <i class="fas fa-tower-broadcast"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="maintenanceStats">{{ $administrativeRegions->sum('transceivers_count') }}</div>
                                    <div class="stats-label">Total BTS</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔥 ACTION & FILTER BAR -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <!-- Main Action Row -->
            <div class="row align-items-center mb-3">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <a href="{{ route('administrative-regions.create') }}" class="btn btn-save text-white btn-sm">
                            <i class="fas fa-plus me-1"></i>Tambah Desa/Kelurahan
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center justify-content-end flex-wrap gap-2">
                        <!-- Search -->
                        <div class="input-group" style="width: 300px;">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="searchInput" name="search"
                                   placeholder="Cari desa/kelurahan..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 🔥 ALWAYS VISIBLE FILTERS ROW -->
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label-sm">Kecamatan</label>
                    <select class="form-select form-select-sm" id="kecamatanFilter" name="kecamatan_id">
                        <option value="">Semua Kecamatan</option>
                        @foreach($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan->id }}" {{ request('kecamatan_id') == $kecamatan->id ? 'selected' : '' }}>
                                {{ $kecamatan->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-sm">Tipe</label>
                    <select class="form-select form-select-sm" id="typeFilter" name="type">
                        <option value="">Semua Tipe</option>
                        <option value="Desa" {{ request('type') == 'Desa' ? 'selected' : '' }}>Desa</option>
                        <option value="Kelurahan" {{ request('type') == 'Kelurahan' ? 'selected' : '' }}>Kelurahan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-sm">Per Halaman</label>
                    <div class="d-flex gap-1">
                        <select class="form-select form-select-sm" id="perPageFilter" name="per_page" onchange="applyFilters()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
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

    <!--  DATA TABLE -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="regionTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th>
                                <a href="javascript:void(0)" onclick="sortTable('name')" class="text-white text-decoration-none">
                                    Desa/Kelurahan 
                                </a>
                            </th>
                            <th>Tipe</th>
                            <th>Kecamatan</th>
                            <th class="text-center">BTS</th>
                            <th class="text-center" style="width: 120px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($administrativeRegions as $index => $region)
                            <tr class="region-row" data-id="{{ $region->id }}">
                                <td class="text-center">
                                    <small class="text-muted">{{ $administrativeRegions->firstItem() + $index }}</small>
                                </td>
                                <td>
                                    <div class="region-info">
                                        <div class="d-flex align-items-center">
                                            
                                            <div>
                                                <strong>{{ $region->name }}</strong>
                                                <small class="text-muted d-block">{{ $region->type }} HSU</small>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($region->type == 'Desa')
                                        <span class="badge bg-success">
                                            <i class="fas fa-tree me-1"></i>Desa
                                        </span>
                                    @else
                                        <span class="badge bg-info">
                                            <i class="fas fa-building me-1"></i>Kelurahan
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $region->kecamatan->name }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $region->transceivers_count ?? 0 }} BTS</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('administrative-regions.show', $region) }}" 
                                           class="btn btn-outline-info btn-xs" title="Detail" data-bs-toggle="tooltip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('administrative-regions.edit', $region) }}" 
                                           class="btn btn-outline-warning btn-xs" title="Edit" data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-xs" 
                                                onclick="deleteRegion({{ $region->id }}, '{{ $region->name }}')" 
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
                                        <i class="fas fa-home fa-4x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data desa/kelurahan</h5>
                                        <p class="text-muted mb-3">
                                            @if(request()->hasAny(['search', 'kecamatan_id', 'type']))
                                                Tidak ada data yang sesuai dengan filter pencarian.
                                            @else
                                                Mulai dengan menambahkan desa/kelurahan pertama Anda.
                                            @endif
                                        </p>
                                        @if(request()->hasAny(['search', 'kecamatan_id', 'type']))
                                            <button type="button" class="btn btn-outline-primary me-2" onclick="clearAllFilters()">
                                                <i class="fas fa-times me-1"></i>Reset Filter
                                            </button>
                                        @endif
                                        <a href="{{ route('administrative-regions.create') }}" class="btn btn-save text-white">
                                            <i class="fas fa-plus me-2"></i>Tambah Desa/Kelurahan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination di bagian bawah tabel -->
            @if($administrativeRegions->hasPages())
                <div class="card-footer bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted mb-2 mb-md-0">
                            Menampilkan {{ $administrativeRegions->firstItem() }} - {{ $administrativeRegions->lastItem() }} 
                            dari {{ $administrativeRegions->total() }} data
                        </small>
                        <div>
                            {{ $administrativeRegions->appends(request()->query())->links('pagination::bootstrap-4') }}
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
                <h5>Yakin ingin menghapus desa/kelurahan ini?</h5>
                <p class="text-muted mb-3" id="deleteRegionName">-</p>
                <div class="alert alert-warning border-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Data yang dihapus tidak dapat dikembalikan!<br>
                        <strong>Semua data BTS terkait juga akan terhapus!</strong>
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

    /* ==== Samakan desain card dengan halaman Kecamatan ==== */
    .form-card{
        background: rgba(255,255,255,0.98);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 1px solid rgba(17,24,39,0.06);
        box-shadow:
          0 10px 24px rgba(17,24,39,0.12),
          0 2px 6px rgba(17,24,39,0.06);
        overflow: hidden; /* penting: clip isi (thead/table) ke radius */
    }

    /* thead/table nggak 'nyembul' dari sudut card */
    .table-responsive { 
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        overflow: hidden;
    }

    /* ==== Table Styles (soft dark header) ==== */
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

    /* ==== Stats Cards (consisten) ==== */
    .stats-card {
        background: rgba(255, 255, 255, 0.96);
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid rgba(17,24,39,0.06);
        box-shadow: 0 4px 12px rgba(17,24,39,0.08);
        cursor: pointer;
    }
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(17,24,39,0.12);
    }
    .stats-total .stats-icon { color: #6f42c1; }
    .stats-active .stats-icon { color: #28a745; }
    .stats-inactive .stats-icon { color: #dc3545; }
    .stats-maintenance .stats-icon { color: #ffc107; }

    .stats-icon { font-size: 16px; margin-bottom: 4px; }
    .stats-number { font-size: 18px; font-weight: bold; line-height: 1; transition: all 0.3s; }
    .stats-label  { font-size: 10px; color: #6c757d; font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }

    .region-info { font-size: 14px; line-height: 1.3; }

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

    /* Animations */
    .stats-number { counter-reset: num var(--num); }
    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .stats-card.animate .stats-number { animation: countUp 0.5s ease-out; }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        .stats-number { font-size: 16px; }
        .stats-label  { font-size: 9px; }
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

    // Real-time search
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.region-row');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const matchSearch = !searchTerm || text.includes(searchTerm);
            row.style.display = matchSearch ? '' : 'none';
        });
    }
    
    // Debounced search
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterTable, 300);
    });
    
    // Search on Enter key
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyFilters();
        }
    });
    
    // Auto-submit form when filters change
    document.querySelectorAll('#kecamatanFilter, #typeFilter').forEach(select => {
        select.addEventListener('change', function() {
            applyFilters();
        });
    });
    
    // Animate stats on load
    setTimeout(() => {
        document.querySelectorAll('.stats-card').forEach(card => {
            card.classList.add('animate');
        });
    }, 100);
});

// Enhanced delete confirmation
function deleteRegion(id, name) {
    document.getElementById('deleteRegionName').textContent = name;
    document.getElementById('deleteForm').action = `/administrative-regions/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Filter functions
function applyFilters() {
    const params = new URLSearchParams();
    const search = document.getElementById('searchInput').value;
    if (search) params.append('search', search);

    const kecamatan = document.getElementById('kecamatanFilter').value;
    if (kecamatan) params.append('kecamatan_id', kecamatan);

    const type = document.getElementById('typeFilter').value;
    if (type) params.append('type', type);

    const perPage = document.getElementById('perPageFilter').value;
    if (perPage) params.append('per_page', perPage);
    
    window.location.href = '{{ route("administrative-regions.index") }}' + (params.toString() ? '?' + params.toString() : '');
}

function clearAllFilters() {
    window.location.href = '{{ route("administrative-regions.index") }}';
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    applyFilters();
}

function sortTable(column) {
    const currentUrl = new URL(window.location);
    const currentSort = currentUrl.searchParams.get('sort');
    const currentDirection = currentUrl.searchParams.get('direction') || 'asc';
    
    if (currentSort === column) {
        currentUrl.searchParams.set('direction', currentDirection === 'asc' ? 'desc' : 'asc');
    } else {
        currentUrl.searchParams.set('sort', column);
        currentUrl.searchParams.set('direction', 'asc');
    }
    
    window.location.href = currentUrl.toString();
}

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

function refreshData() {
    window.location.reload();
}
</script>
@endpush
@endsection
