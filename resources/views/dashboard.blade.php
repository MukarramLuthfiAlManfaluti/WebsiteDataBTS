@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-tachometer-alt fa-2x text-primary me-3"></i>
                        <div>
                            <h1 class="h4 mb-0 text-primary">Website BTS</h1>
                            <small class="text-muted d-block">Kabupaten Hulu Sungai Utara, Kalimantan Selatan</small>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="card form-card shadow-lg mb-3">
        <div class="card-body py-3">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <div class="stats-card stats-total" data-bs-toggle="tooltip" title="Total BTS terdaftar">
                        <div class="stats-icon"><i class="fas fa-broadcast-tower"></i></div>
                        <div class="stats-content">
                            <div class="stats-number counter" data-target="{{ $totalBts ?? 0 }}">{{ $totalBts ?? 0 }}</div>
                            <div class="stats-label">Total BTS</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card stats-active" data-bs-toggle="tooltip" title="BTS beroperasi normal">
                        <div class="stats-icon"><i class="fas fa-signal"></i></div>
                        <div class="stats-content">
                            <div class="stats-number counter" data-target="{{ $btsAktif ?? 0 }}">{{ $btsAktif ?? 0 }}</div>
                            <div class="stats-label">Aktif</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card stats-kecamatan" data-bs-toggle="tooltip" title="Jumlah kecamatan tercakup">
                        <div class="stats-icon"><i class="fas fa-map-marked-alt"></i></div>
                        <div class="stats-content">
                            <div class="stats-number counter" data-target="{{ $totalKecamatan ?? 0 }}">{{ $totalKecamatan ?? 0 }}</div>
                            <div class="stats-label">Kecamatan</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stats-card stats-desa" data-bs-toggle="tooltip" title="Jumlah desa/kelurahan">
                        <div class="stats-icon"><i class="fas fa-home"></i></div>
                        <div class="stats-content">
                            <div class="stats-number counter" data-target="{{ $totalDesa ?? 0 }}">{{ $totalDesa ?? 0 }}</div>
                            <div class="stats-label">Desa/Kelurahan</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- progress ringkas --}}
            @php
                $total = max($totalBts ?? 0, 1);
                $pctAktif = round((($btsAktif ?? 0)/$total)*100,1);
            @endphp
            <div class="mt-3">
                <div class="small text-muted mb-1">
                    <i class="fas fa-bolt me-1 text-success"></i> Persentase BTS Aktif: <b class="text-success">{{ $pctAktif }}%</b>
                </div>
                <div class="progress" style="height:6px;">
                    <div class="progress-bar bg-success" style="width: {{ $pctAktif }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🌍 PETA SEBARAN BTS --}}
    <div class="card form-card shadow-lg mb-3">
      <div class="card-body p-0">
        <div class="form-section p-3 border-0 mb-0">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h6 class="section-title mb-1">
                    <i class="fas fa-map-marked-alt text-primary me-2"></i>Peta Sebaran BTS
                </h6>
                <div id="mapLegend" class="small text-muted">
                    <span class="legend-item me-3"><span class="legend-dot" style="background:#28a745"></span> Aktif</span>
                    <span class="legend-item me-3"><span class="legend-dot" style="background:#ffc107"></span> Dalam Perbaikan</span>
                    <span class="legend-item"><span class="legend-dot" style="background:#dc3545"></span> Tidak Aktif</span>
                </div>
            </div>

            {{-- 🔽 Filter Kecamatan (client-side UI, server-side query) --}}
            <div class="d-flex align-items-center gap-2">
                <label for="filterKec" class="form-label-sm mb-0">Kecamatan</label>
                <select id="filterKec" class="form-select form-select-sm" style="min-width:240px">
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatans ?? [] as $k)
                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnResetKec">
                    <i class="fas fa-times"></i>
                </button>
            </div>
          </div>
        </div>

        <div class="p-3 pt-0">
          <div id="btsMap" style="height: 520px; border-radius: 12px; overflow: hidden;"></div>
        </div>
      </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* ===== Background & Base Typography ===== */
    body{ 
        background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); 
        min-height:100vh; 
        font-size:14px; 
    }

    /* ===== Card konsisten (seperti halaman lain) ===== */
    .form-card{ 
        background: rgba(255,255,255,0.98);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-radius:16px;
        border:1px solid rgba(17,24,39,0.06);
        box-shadow:
          0 10px 24px rgba(17,24,39,0.12),
          0 2px 6px rgba(17,24,39,0.06);
        overflow:hidden; /* clip isi biar sudut mulus */
    }

    /* ===== Section di dalam card (header peta) ===== */
    .form-section{ 
        background: rgba(248,249,250,.85); 
        border-radius:12px; 
        border:1px solid rgba(17,24,39,0.06);
    }
    .section-title{ font-size:14px; font-weight:600; }

    /* ===== Stats Cards konsisten ===== */
    .stats-card{
        background: rgba(255,255,255,.96);
        border-radius:12px;
        padding:10px;
        text-align:center;
        transition:all .3s;
        border:1px solid rgba(17,24,39,.06);
        box-shadow:0 4px 12px rgba(17,24,39,.08);
        display:flex; align-items:center; justify-content:center; gap:10px;
        cursor: pointer;
    }
    .stats-card:hover{ transform: translateY(-2px); box-shadow:0 8px 18px rgba(17,24,39,.12); }
    .stats-total .stats-icon{ color:#6f42c1; }
    .stats-active .stats-icon{ color:#28a745; }
    .stats-kecamatan .stats-icon{ color:#fd7e14; }
    .stats-desa .stats-icon{ color:#17a2b8; }
    .stats-icon{ font-size:16px; }
    .stats-number{ font-size:18px; font-weight:700; line-height:1; }
    .stats-label{ font-size:10px; color:#6c757d; font-weight:500; text-transform:uppercase; letter-spacing:.5px; }

    /* ===== Progress Bar ===== */
    .progress{ background: rgba(102,126,234,.18); border-radius:9999px; overflow:hidden; }

    /* ===== Legend ===== */
    #mapLegend .legend-item { display:inline-flex; align-items:center; gap:6px; }
    #mapLegend .legend-dot { width:12px; height:12px; border-radius:50%; border:1px solid rgba(0,0,0,.2); display:inline-block; }

    /* ===== Custom map pins ===== */
    .bts-pin{width:12px;height:12px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,.25)}
    .bts-pin--aktif{background:#28a745}
    .bts-pin--maintenance{background:#ffc107}
    .bts-pin--nonaktif{background:#dc3545}

    /* ===== Filter Control (kanan atas peta) ===== */
    .map-filter.leaflet-bar{
        background: rgba(255,255,255,.97);
        padding: 8px 10px; border-radius: 12px;
        border:1px solid rgba(17,24,39,0.06);
        box-shadow: 0 2px 10px rgba(17,24,39,.12);
        font-size: 12px; line-height: 1.2;
        min-width: 200px;
    }
    .map-filter .filter-header{ display:flex; align-items:center; justify-content:space-between; font-weight:600; margin-bottom:6px; cursor:pointer; user-select:none; }
    .map-filter .caret{ transition: transform .2s; }
    .map-filter.collapsed .caret{ transform: rotate(-90deg); }
    .map-filter .map-filter-body label{ display:flex; align-items:center; gap:6px; margin:4px 0; }
    .map-filter.collapsed .map-filter-body{ display:none; }

    /* ===== Badge jumlah titik terlihat ===== */
    .count-badge.leaflet-bar{
        background: rgba(255,255,255,.97);
        padding: 6px 12px;
        border-radius: 9999px;
        border:1px solid rgba(17,24,39,0.06);
        box-shadow: 0 2px 10px rgba(17,24,39,.12);
        font-size: 12px;
        font-weight: 600;
    }

    /* Leaflet spacing */
    #btsMap .leaflet-control-attribution{font-size:11px}
    .leaflet-top .leaflet-control{ margin-top:10px; }
    .leaflet-right .leaflet-control{ margin-right:10px; }

    @media (min-width:1200px){ .container-fluid{ max-width:1140px; } }
</style>
@endpush

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@2.4.0/Control.FullScreen.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.fullscreen@2.4.0/Control.FullScreen.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){
  // ====== MAP INIT ======
  const map = L.map('btsMap', { zoomControl:false }).setView([-2.430,115.245], 10);
  L.control.zoom({ position:'topright' }).addTo(map);

  // ====== BASEMAPS ======
  const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ maxZoom:19, attribution:'&copy; OpenStreetMap contributors' });
  const esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',{ attribution:'Tiles &copy; Esri' });
  const esriStreets = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}',{ attribution:'Tiles &copy; Esri & others' });
  osm.addTo(map);
  L.control.layers({ 'OpenStreetMap':osm, 'Esri Satellite':esriSat, 'Esri Streets':esriStreets }, {}, { position:'topleft', collapsed:true }).addTo(map);

  // Fullscreen
  if (L.control.fullscreen) {
    L.control.fullscreen({ position: 'topleft', title: 'Tampilkan layar penuh', titleCancel: 'Keluar layar penuh' }).addTo(map);
    map.on('enterFullscreen', () => setTimeout(()=>map.invalidateSize(), 200));
    map.on('exitFullscreen',  () => setTimeout(()=>map.invalidateSize(), 200));
  }

  // ====== CLUSTERS by STATUS ======
  const clusterOpts = { chunkedLoading:true, chunkDelay:50, chunkInterval:200, maxClusterRadius:60, spiderfyOnMaxZoom:true, disableClusteringAtZoom:16 };
  const clusters = { aktif: L.markerClusterGroup(clusterOpts), maintenance: L.markerClusterGroup(clusterOpts), nonaktif: L.markerClusterGroup(clusterOpts) };

  function statusClass(s=''){
    const t = s.toLowerCase();
    if (t.includes('maintenance') || t.includes('perbaikan')) return 'bts-pin--maintenance';
    if (t.includes('aktif') && !t.includes('tidak')) return 'bts-pin--aktif';
    return 'bts-pin--nonaktif';
  }
  const makeIcon = cls => L.divIcon({ className:`bts-pin ${cls}`, iconSize:[12,12] });

  // ========= UI STATE (persist) =========
  const FILTER_KEY   = 'btsMapFilters';
  const SELECT_KEY   = 'btsMapSelectedKecamatan';
  const COLLAPSE_KEY = 'btsMapFilterCollapsed';

  // Checkbox refs (created later)
  let fAktif, fMaint, fNon;
  let counts = { aktif:0, maintenance:0, nonaktif:0 };

  // Badge jumlah titik
  const badge = L.control({position:'topright'});
  badge.onAdd = () => {
    const div = L.DomUtil.create('div','leaflet-bar count-badge');
    div.innerHTML = `<small><b id="countVisible">0</b> titik</small>`;
    L.DomEvent.disableClickPropagation(div);
    return div;
  };
  badge.addTo(map);
  map.on('moveend zoomend', refreshBadge);
  map.on('layeradd layerremove', refreshBadge);

  function countInBounds(group, bounds){
  let c = 0;
  group.getLayers().forEach(l => {
    if (l.getLatLng && bounds.contains(l.getLatLng())) c++;
  });
  return c;
}

function visibleCount(){
  const b = map.getBounds();
  let n = 0;
  if (map.hasLayer(clusters.aktif))       n += countInBounds(clusters.aktif, b);
  if (map.hasLayer(clusters.maintenance)) n += countInBounds(clusters.maintenance, b);
  if (map.hasLayer(clusters.nonaktif))    n += countInBounds(clusters.nonaktif, b);
  return n;
}

function refreshBadge(){
  const el = document.getElementById('countVisible');
  if (el) el.textContent = visibleCount();
}

  // Control Filter Status (sekali buat)
  const filterCtl = L.control({position:'topright'});
  filterCtl.onAdd = () => {
    const div = L.DomUtil.create('div','map-filter leaflet-bar');
    div.innerHTML = `
      <div class="filter-header">
        <span>Filter Status</span>
        <span class="caret">▾</span>
      </div>
      <div class="map-filter-body">
        <label><input type="checkbox" id="f-aktif" checked> Aktif (<span id="cnt-aktif">0</span>)</label>
        <label><input type="checkbox" id="f-maint" checked> Dalam Perbaikan (<span id="cnt-maint">0</span>)</label>
        <label><input type="checkbox" id="f-non"   checked> Tidak Aktif (<span id="cnt-non">0</span>)</label>
      </div>
    `;
    L.DomEvent.disableClickPropagation(div);
    L.DomEvent.disableScrollPropagation(div);

    // restore collapse state
    if (localStorage.getItem(COLLAPSE_KEY) === 'true') div.classList.add('collapsed');
    div.querySelector('.filter-header').addEventListener('click', () => {
      div.classList.toggle('collapsed');
      localStorage.setItem(COLLAPSE_KEY, div.classList.contains('collapsed'));
    });

    return div;
  };
  filterCtl.addTo(map);

  // Ambil refs checkbox setelah control terpasang
  fAktif = document.getElementById('f-aktif');
  fMaint = document.getElementById('f-maint');
  fNon   = document.getElementById('f-non');

  // restore saved filters
  try {
    const saved = JSON.parse(localStorage.getItem(FILTER_KEY) || '{}');
    if (typeof saved?.aktif === 'boolean')       fAktif.checked = saved.aktif;
    if (typeof saved?.maintenance === 'boolean') fMaint.checked = saved.maintenance;
    if (typeof saved?.nonaktif === 'boolean')    fNon.checked   = saved.nonaktif;
  } catch(e){}

  function saveFilters(){
    localStorage.setItem(FILTER_KEY, JSON.stringify({
      aktif: fAktif.checked, maintenance: fMaint.checked, nonaktif: fNon.checked
    }));
  }
  function toggleLayer(chk, layer, skipSave=false){
    if (chk.checked) { if (!map.hasLayer(layer)) map.addLayer(layer); }
    else { if (map.hasLayer(layer)) map.removeLayer(layer); }
    if (!skipSave) saveFilters();
    refreshBadge();
  }

  // ======== Fetch & rebuild markers (with kecamatan filter) ========
  const selectKec = document.getElementById('filterKec');
  const btnResetKec = document.getElementById('btnResetKec');

  // restore pilihan kecamatan
  const savedKec = localStorage.getItem(SELECT_KEY) || '';
  if (savedKec) {
    const opt = [...selectKec.options].find(o => o.value === savedKec);
    if (opt) selectKec.value = savedKec;
  }

  function fetchMapData(){
    // clear clusters & counts
    Object.values(clusters).forEach(c => c.clearLayers());
    counts = { aktif:0, maintenance:0, nonaktif:0 };

    const kecamatanId = selectKec.value || '';
    const url = "{{ route('dashboard.mapData') }}" + (kecamatanId ? ('?kecamatan_id=' + encodeURIComponent(kecamatanId)) : '');

    fetch(url, { credentials:'same-origin' })
      .then(r=>r.json())
      .then(points=>{
        const bounds = L.latLngBounds(); let total=0;

        (points||[]).forEach(p=>{
          const lat=+p.latitude, lng=+p.longitude;
          if (Number.isNaN(lat)||Number.isNaN(lng)) return;

          let key = 'nonaktif';
          const s = (p.status||'').toLowerCase();
          if (s.includes('maintenance') || s.includes('perbaikan')) key='maintenance';
          else if (s.includes('aktif') && !s.includes('tidak')) key='aktif';

          const marker = L.marker([lat,lng], { icon: makeIcon(statusClass(p.status||'')) });

          const site = p.site_id ? `ID: ${p.site_id}` : '';
          const no   = p.no ? `No: ${p.no}` : '';
          const gmap = `https://maps.google.com/maps?q=${lat},${lng}`;
          const show = `{{ rtrim(url('/transceivers'), '/') }}/${p.id}`;

          marker.bindPopup(`
            <div style="min-width:220px">
              <div class="fw-bold mb-1">${p.display_name ?? '(Tanpa nama)'}</div>
              <div class="text-muted small mb-1">${[no,site].filter(Boolean).join(' · ')}</div>
              ${p.pemilik_menara ? `<div class="small text-muted">${p.pemilik_menara}</div>`:''}
              ${p.alamat ? `<div class="small mb-1">${p.alamat}</div>`:''}
              <div class="small mb-2"><span class="badge bg-secondary">${p.status ?? '-'}</span></div>
              <div class="small text-muted">Lat: ${lat.toFixed(6)} &nbsp; Lng: ${lng.toFixed(6)}</div>
              <div class="mt-2 d-flex gap-2">
                <a class="btn btn-outline-info btn-sm" target="_blank" href="${gmap}">
                  <i class="fas fa-map-marker-alt me-1"></i>Maps
                </a>
                <a class="btn btn-outline-primary btn-sm" href="${show}">
                  <i class="fas fa-eye me-1"></i>Detail
                </a>
              </div>
            </div>
          `);

          clusters[key].addLayer(marker);
          counts[key]++; total++;
          bounds.extend([lat,lng]);
        });

        // pastikan layer on/off mengikuti checkbox tersimpan
        toggleLayer(fAktif, clusters.aktif, true);
        toggleLayer(fMaint, clusters.maintenance, true);
        toggleLayer(fNon,   clusters.nonaktif, true);

        // update hitung label
        const elA = document.getElementById('cnt-aktif');
        const elM = document.getElementById('cnt-maint');
        const elN = document.getElementById('cnt-non');
        if (elA) elA.textContent = counts.aktif;
        if (elM) elM.textContent = counts.maintenance;
        if (elN) elN.textContent = counts.nonaktif;

        if (total) map.fitBounds(bounds, { padding:[40,40] });
        refreshBadge();
      })
      .catch(err=>{
        console.error('Map fetch error:', err);
      });
  }

  // inisialisasi pertama
  fetchMapData();

  // events
  fAktif.addEventListener('change', () => toggleLayer(fAktif, clusters.aktif));
  fMaint.addEventListener('change', () => toggleLayer(fMaint, clusters.maintenance));
  fNon  .addEventListener('change', () => toggleLayer(fNon,   clusters.nonaktif));

  selectKec.addEventListener('change', () => {
    localStorage.setItem(SELECT_KEY, selectKec.value || '');
    fetchMapData();
  });
  btnResetKec.addEventListener('click', () => {
    selectKec.value = '';
    localStorage.removeItem(SELECT_KEY);
    fetchMapData();
  });
});
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tooltips
    [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      .forEach(el => new bootstrap.Tooltip(el));

    // Animate counters
    document.querySelectorAll('.counter').forEach(el => {
        const target = parseInt(el.dataset.target ?? el.textContent, 10) || 0;
        const duration = 800;
        const start = performance.now();
        const from = 0;
        function tick(now){
            const p = Math.min((now - start) / duration, 1);
            const val = Math.round(from + (target - from) * p);
            el.textContent = val;
            if(p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });
});
</script>
@endpush
