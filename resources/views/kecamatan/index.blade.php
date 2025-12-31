@extends('layouts.app')

@section('title', 'Daftar Kecamatan')

@section('content')
<div class="container-fluid py-3">
    <!-- Compact Header with Stats -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map-marker-alt fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Daftar Kecamatan</h1>
                            <small class="text-muted">Kabupaten Hulu Sungai Utara</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-2">
                        <!-- Compact Stats Cards -->
                        <div class="col-4">
                            <div class="stats-card stats-total" data-bs-toggle="tooltip" title="Total Kecamatan yang terdaftar">
                                <div class="stats-icon">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="totalStats">{{ $totalKecamatans ?? 0 }}</div>
                                    <div class="stats-label">Total Kecamatan</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card stats-active" data-bs-toggle="tooltip" title="Jumlah Desa/Kelurahan">
                                <div class="stats-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-number" id="activeStats">{{ $totalVillages ?? 0 }}</div>
                                    <div class="stats-label">Desa/Kelurahan</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card stats-maintenance" data-bs-toggle="tooltip" title="Jumlah BTS yang ada">
                                <div class="stats-icon">
                                    <i class="fas fa-tower-broadcast"></i>
                                </div> <!-- ✅ penutup stats-icon yang hilang -->
                                <div class="stats-content">
                                    <div class="stats-number" id="maintenanceStats">{{ $totalBts ?? 0 }}</div>
                                    <div class="stats-label">Total BTS</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔥 COMPACT ACTION BAR - RAPIKAN FILTER -->
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('kecamatan.create') }}" class="btn btn-save text-white btn-sm">
                            <i class="fas fa-plus me-1"></i>Tambah Kecamatan
                        </a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="d-flex align-items-center">
                        {{-- ruang kosong untuk kontrol lain nanti --}}
                    </div>
                </div>
                <div class="col-md-3 col-lg-5">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" id="searchInput" 
                               placeholder="Cari Kecamatan..." value="{{ request('search') }}">
                        <button class="btn btn-primary btn-sm" type="button" onclick="applyFilters()">
                            <i class="fas fa-search"></i>
                        </button>
                        <button class="btn btn-secondary btn-sm" type="button" onclick="clearAllFilters()">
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

    <!-- 🔥 DATA TABLE - HAPUS KOLOM KODE -->
    <div class="card form-card shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="kecamatanTable">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th>
                                <a href="javascript:void(0)" onclick="sortTable('name')" class="text-white text-decoration-none">
                                    Nama Kecamatan 
                                </a>
                            </th>
                            <th class="text-center">Desa/Kelurahan</th>
                            <th class="text-center">BTS</th>
                            <th class="text-center" style="width: 120px;"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kecamatans as $index => $kecamatan)
                            <tr class="kecamatan-row" data-id="{{ $kecamatan->id }}">
                                <td class="text-center">
                                    <small class="text-muted">{{ $kecamatans->firstItem() + $index }}</small>
                                </td>
                                <td>
                                    <div class="kecamatan-info">
                                        <div class="kecamatan-name">
                                            <strong>{{ $kecamatan->name }}</strong>
                                        </div>
                                        <small class="text-muted d-block">Kab. Hulu Sungai Utara</small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $kecamatan->administrative_regions_count ?? 0 }} Desa/Kelurahan</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $kecamatan->transceivers_count ?? 0 }} BTS</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('kecamatan.show', $kecamatan) }}" 
                                           class="btn btn-outline-info btn-xs" title="Detail" data-bs-toggle="tooltip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('kecamatan.edit', $kecamatan) }}" 
                                           class="btn btn-outline-warning btn-xs" title="Edit" data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-xs" 
                                                onclick="deleteKecamatan({{ $kecamatan->id }}, '{{ $kecamatan->name }}')" 
                                                title="Hapus" data-bs-toggle="tooltip">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-map-marker-alt fa-4x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada data kecamatan</h5>
                                        <p class="text-muted mb-3">
                                            @if(request()->has('search'))
                                                Tidak ada data yang sesuai dengan pencarian.
                                            @else
                                                Mulai dengan menambahkan kecamatan pertama Anda.
                                            @endif
                                        </p>
                                        @if(request()->has('search'))
                                            <button type="button" class="btn btn-outline-primary me-2" onclick="clearAllFilters()">
                                                <i class="fas fa-times me-1"></i>Reset Filter
                                            </button>
                                        @endif
                                        <a href="{{ route('kecamatan.create') }}" class="btn btn-save text-white">
                                            <i class="fas fa-plus me-2"></i>Tambah Kecamatan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($kecamatans->hasPages())
                <div class="card-footer bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted mb-2 mb-md-0">
                            Menampilkan {{ $kecamatans->firstItem() }} - {{ $kecamatans->lastItem() }} 
                            dari {{ $kecamatans->total() }} data
                        </small>
                        <div>
                            {{ $kecamatans->appends(request()->query())->links('pagination::bootstrap-4') }}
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
                <h5>Yakin ingin menghapus kecamatan ini?</h5>
                <p class="text-muted mb-3" id="deleteKecamatanName">-</p>
                <div class="alert alert-warning border-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Data yang dihapus tidak dapat dikembalikan!<br>
                        <strong>Semua desa/kelurahan dan data BTS terkait juga akan terhapus!</strong>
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

    /* ==== CARD LOOK & FEEL: halusin shadow + clip sudut ==== */
    .form-card{
        background: rgba(255,255,255,0.98);              /* hampir solid -> shadow kejaga */
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 1px solid rgba(17,24,39,0.06);
        box-shadow:
          0 10px 24px rgba(17,24,39,0.12),
          0 2px 6px rgba(17,24,39,0.06);
        overflow: hidden;                                 /* clip isi ke radius */
    }

    /* thead/table nggak 'nyembul' dari sudut card */
    .table-responsive { 
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        overflow: hidden;
    }

    /* ==== TABLE STYLES ==== */
    .table th {
        border: none;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 8px;
        background: linear-gradient(180deg, #3c4248 0%, #2f3439 100%) !important; /* lebih soft dari abu gelap */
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

    /* ==== STATS ==== */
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
    .stats-label { font-size: 10px; color: #6c757d; font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }

    .kecamatan-info .kecamatan-name { font-size: 14px; color: #495057; }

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
        to { opacity: 1; transform: translateY(0); }
    }
    .stats-card.animate .stats-number { animation: countUp 0.5s ease-out; }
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
    const tableRows = document.querySelectorAll('.kecamatan-row');
    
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
    
    // Animate stats on load
    setTimeout(() => {
        document.querySelectorAll('.stats-card').forEach(card => {
            card.classList.add('animate');
        });
    }, 100);
});

// Enhanced delete confirmation
function deleteKecamatan(id, name) {
    document.getElementById('deleteKecamatanName').textContent = name;
    document.getElementById('deleteForm').action = `/kecamatan/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Filter functions
function applyFilters() {
    const params = new URLSearchParams();
    const searchEl = document.getElementById('searchInput');
    if (searchEl && searchEl.value) params.append('search', searchEl.value);

    // ✅ guard: elemen perPageFilter mungkin tidak ada di halaman ini
    const perPageEl = document.getElementById('perPageFilter');
    const perPage = perPageEl ? perPageEl.value : null;
    if (perPage && perPage !== '15') params.append('per_page', perPage);
    
    window.location.href = '{{ route("kecamatan.index") }}' + (params.toString() ? '?' + params.toString() : '');
}

function clearAllFilters() {
    window.location.href = '{{ route("kecamatan.index") }}';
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
</script>
@endpush
@endsection
