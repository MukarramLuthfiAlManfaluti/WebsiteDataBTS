<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website BTS') - Kabupaten Hulu Sungai Utara</title>
    
    <!--  BOOTSTRAP 5.3.0 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!--  FONT AWESOME 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!--  GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>

  :root{
    --sidebar-width: 280px;
    --sidebar-collapsed-width: 70px;
    --header-height: 70px;

    /* THEME (biru → cyan) */
    --primary-gradient: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
    --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
    --info-gradient:    linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);

    --accent: #3b82f6;
    --sidebar-bg: #0f172a;        /* slate-950 */
    --sidebar-hover: #1f2937;     /* gray-800 */
    --text-light: #94a3b8;        /* slate-400 */
    --border-color: #e2e8f0;      /* slate-200 */
  }

  *{margin:0;padding:0;box-sizing:border-box}

  body{
    font-family:'Inter',sans-serif;
    background:#f8fafc; /* pastikan tidak ada gradient ungu di body */
    color:#334155;
    overflow-x:hidden;
  }

  /* 🎨 SIDEBAR */
  .sidebar{
    position:fixed; top:0; left:0; height:100vh;
    width:var(--sidebar-width);
    background:var(--sidebar-bg);
    z-index:1000; transition:all .3s ease;
    overflow-y:auto; overflow-x:hidden;
  }
  .sidebar.collapsed{ width:var(--sidebar-collapsed-width); }
  .sidebar::-webkit-scrollbar{ width:4px }
  .sidebar::-webkit-scrollbar-thumb{ background:var(--text-light); border-radius:2px }

  .sidebar-header{
    padding:1.5rem;
    background: var(--primary-gradient);   
    border-bottom:0;
    position:relative;
  }

  .sidebar-brand{
    color:#fff; font-size:1.25rem; font-weight:700; text-decoration:none;
    display:flex; align-items:center; gap:.75rem; transition:all .3s ease; white-space:nowrap;
  }
  .sidebar.collapsed .sidebar-brand .brand-text{ opacity:0; transform:translateX(-20px) }
  .sidebar-brand:hover{ color:#fff; transform:scale(1.02) }

  /*  TOGGLE BUTTON */
  .sidebar-toggle{
    position:fixed; top:50%; left:calc(var(--sidebar-width) - 20px); transform:translateY(-50%);
    background: var(--primary-gradient);
    border:3px solid #fff; border-radius:50%;
    width:40px; height:40px; display:flex; align-items:center; justify-content:center;
    color:#fff; cursor:pointer; transition:all .3s ease; font-size:.875rem;
    box-shadow:0 4px 12px rgba(0,0,0,.2); z-index:1001;
  }
  .sidebar.collapsed + .sidebar-toggle{ left:calc(var(--sidebar-collapsed-width) - 20px) }
  .sidebar-toggle:hover{
    transform:translateY(-50%) scale(1.15);
    box-shadow:0 6px 20px rgba(37,99,235,.35);
    background: linear-gradient(135deg, #1d4ed8 0%, #0891b2 100%);
  }

  .sidebar-nav{ padding:1rem 0 }
  .nav-section-title{
    color:var(--text-light); font-size:.75rem; font-weight:600; text-transform:uppercase;
    letter-spacing:.05em; padding:0 1.5rem; margin:1.5rem 0 .5rem; transition:all .3s ease; white-space:nowrap; overflow:hidden;
  }
  .sidebar.collapsed .nav-section-title{ opacity:0; height:0; margin:0; padding:0 }

  .nav-item{ margin:.25rem 0 }
  .nav-link{
    display:flex; align-items:center; padding:.75rem 1.5rem; color:var(--text-light);
    text-decoration:none; transition:all .3s ease; border-left:3px solid transparent;
    white-space:nowrap; position:relative;
  }
  .nav-link:hover{
    background:var(--sidebar-hover); color:#fff; border-left-color:var(--accent);
    transform:translateX(4px);
  }
  .nav-link.active{
    background:var(--sidebar-hover); color:#fff; border-left-color:var(--accent);
  }
  .nav-link i{
    width:20px; margin-right:.75rem; font-size:1rem; text-align:center; flex-shrink:0;
    color:#cbd5e1; /* ikon sedikit lebih terang */
  }
  .nav-link-text{ transition:all .3s ease; overflow:hidden }
  .sidebar.collapsed .nav-link-text{ opacity:0; transform:translateX(-20px) }

  .nav-badge{
    margin-left:auto; background:rgba(59,130,246,.9); color:#fff;
    font-size:.75rem; padding:.25rem .5rem; border-radius:50px; min-width:20px; text-align:center; transition:all .3s ease;
  }
  .sidebar.collapsed .nav-badge{ opacity:0; transform:scale(0) }

  /* tooltip untuk collapsed */
  .nav-link.tooltip-trigger{ position:relative }
  .nav-tooltip{
    position:absolute; left:100%; top:50%; transform:translateY(-50%);
    background:#1f2937; color:#fff; padding:.5rem 1rem; border-radius:6px; font-size:.875rem;
    white-space:nowrap; z-index:10000; opacity:0; visibility:hidden; transition:all .3s ease;
    margin-left:10px; box-shadow:0 4px 12px rgba(0,0,0,.3);
  }
  .nav-tooltip::before{
    content:''; position:absolute; left:-5px; top:50%; transform:translateY(-50%);
    border:5px solid transparent; border-right-color:#1f2937;
  }
  .sidebar.collapsed .nav-link:hover .nav-tooltip{ opacity:1; visibility:visible }

  /* 🎨 MAIN CONTENT */
  .main-content{
    margin-left:var(--sidebar-width); min-height:100vh; background:#f8fafc; transition:all .3s ease;
  }
  .main-content.sidebar-collapsed{ margin-left:var(--sidebar-collapsed-width) }

  .top-navbar{
    background:#fff; padding:0 2rem; height:var(--header-height); display:flex; align-items:center; justify-content:space-between;
    box-shadow:0 2px 4px rgba(0,0,0,.08); border-bottom:1px solid var(--border-color); position:sticky; top:0; z-index:100;
  }

  .breadcrumb-container{ background:transparent; padding:0; margin:0 }
  .breadcrumb{ background:transparent; padding:0; margin:0; font-size:.875rem }
  .breadcrumb-item + .breadcrumb-item::before{ content:"›"; color:#64748b }

  .user-menu{ display:flex; align-items:center; gap:1rem }
  .user-avatar{
    width:40px; height:40px; background:var(--primary-gradient); border-radius:50%;
    display:flex; align-items:center; justify-content:center; color:#fff; font-weight:600; cursor:pointer; transition:transform .2s ease;
  }
  .user-avatar:hover{ transform:scale(1.1) }

  .content-area{ padding:2rem }
  .page-title{
    font-size:2rem; font-weight:700; margin-bottom:.5rem;
    background:var(--primary-gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
  }

  /* 🎨 CARD & BUTTONS */
  .card{ border:none; border-radius:12px; box-shadow:0 4px 6px -1px rgba(0,0,0,.1); transition:all .3s ease }
  .card:hover{ transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,0,0,.15) }

  .btn{ border-radius:8px; font-weight:500; transition:all .3s ease; border:none }
  .btn:hover{ transform:translateY(-1px) }
  .btn-primary{ background:var(--primary-gradient) }
  .btn-success{ background:var(--success-gradient) }
  .btn-warning{ background:var(--warning-gradient) }
  .btn-info{    background:var(--info-gradient) }

  /* 📱 RESPONSIVE */
  @media (max-width:768px){
    .sidebar{ transform:translateX(-100%) }
    .sidebar.show{ transform:translateX(0) }
    .main-content, .main-content.sidebar-collapsed{ margin-left:0 }
    .mobile-menu-btn{ display:block !important }
    .sidebar-toggle{ display:none }
  }

  .mobile-menu-btn{
    display:none; background:none; border:none; font-size:1.5rem; color:#334155; cursor:pointer;
  }
</style>

    
    @stack('styles')
</head>

@php
    $user = auth()->user();
    $userName = $user?->name ?? $user?->email ?? 'Tamu';
    // inisial 2 huruf pertama nama
    $initials = collect(explode(' ', trim($userName)))
                    ->filter()->take(2)->map(fn($p)=>mb_strtoupper(mb_substr($p,0,1)))->implode('');
@endphp


<body>
    <!-- 🎨 SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <!-- SIDEBAR HEADER -->
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <i class="fas fa-broadcast-tower"></i>
                <div class="brand-text">
                    <div>BTS Monitoring</div>
                    <small style="font-size: 0.75rem; opacity: 0.8;">HSU - Kalsel</small>
                </div>
            </a>
        </div>

        <!-- SIDEBAR NAVIGATION -->
        <nav class="sidebar-nav">
            <div class="nav-section-title">Menu Utama</div>
            
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="nav-link-text">Dashboard</span>
                    <div class="nav-tooltip">Dashboard</div>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('transceivers.index') }}" class="nav-link {{ request()->routeIs('transceivers.*') ? 'active' : '' }}">
                    <i class="fas fa-broadcast-tower"></i>
                    <span class="nav-link-text">Data BTS</span>
                    <span class="nav-badge">{{ \App\Models\Transceiver::count() }}</span>
                    <div class="nav-tooltip">Data BTS ({{ \App\Models\Transceiver::count() }})</div>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('kecamatan.index') }}" class="nav-link {{ request()->routeIs('kecamatan.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i>
                    <span class="nav-link-text">Kecamatan</span>
                    <span class="nav-badge">{{ \App\Models\Kecamatan::count() }}</span>
                    <div class="nav-tooltip">Kecamatan ({{ \App\Models\Kecamatan::count() }})</div>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('administrative-regions.index') }}" class="nav-link {{ request()->routeIs('administrative-regions.*') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span class="nav-link-text">Desa/Kelurahan</span>
                    <span class="nav-badge">{{ \App\Models\AdministrativeRegion::count() }}</span>
                    <div class="nav-tooltip">Desa/Kelurahan ({{ \App\Models\AdministrativeRegion::count() }})</div>
                </a>
            </div>
        </nav>
    </div>

    <!--  PERFECT CIRCLE TOGGLE BUTTON -->
    <div class="sidebar-toggle" onclick="toggleSidebarCollapse()" title="Toggle Sidebar">
        <i class="fas fa-chevron-left" id="toggle-icon"></i>
    </div>

    <!--  MAIN CONTENT -->
    <div class="main-content" id="main-content">
        <!-- TOP NAVBAR -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn me-3" onclick="toggleSidebarMobile()">
                    <i class="fas fa-bars"></i>
                </button>
                
            </div>

            <div class="user-menu">
  @auth
    <div class="text-end d-none d-md-block">
      <div class="fw-semibold">{{ $userName }}</div>
      
    </div>

    {{-- Avatar + Dropdown Logout --}}
    <div class="dropdown">
      <button class="user-avatar dropdown-toggle border-0" data-bs-toggle="dropdown" aria-expanded="false" title="{{ $userName }}">
        {{ $initials }}
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow">
        <li class="px-3 py-2">
          <div class="fw-semibold">{{ $userName }}</div>
          <small class="text-muted">{{ $user?->email }}</small>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <i class="fas fa-right-from-bracket me-2"></i> Keluar
            </button>
          </form>
        </li>
      </ul>
    </div>
  @endauth

  @guest
    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm me-2">Masuk</a>
    @if (Route::has('register'))
      <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
    @endif
  @endguest
</div>

        </div>

        <!-- CONTENT AREA -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <!--  BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 🎯 SIDEBAR COLLAPSE/EXPAND (DESKTOP)
        function toggleSidebarCollapse() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleIcon = document.getElementById('toggle-icon');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
            
            // Change icon
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.className = 'fas fa-chevron-right';
            } else {
                toggleIcon.className = 'fas fa-chevron-left';
            }
            
            // Save state
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }

        //  MOBILE SIDEBAR TOGGLE
        function toggleSidebarMobile() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        //  CLOSE SIDEBAR ON OUTSIDE CLICK (MOBILE)
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !mobileBtn.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        //  RESTORE SIDEBAR STATE ON PAGE LOAD
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed && window.innerWidth > 768) {
                toggleSidebarCollapse();
            }
        });

        //  UPDATE TIME EVERY MINUTE
        setInterval(function() {
            const timeElements = document.querySelectorAll('[data-time]');
            timeElements.forEach(element => {
                const now = new Date();
                const timeString = now.toLocaleString('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
                element.textContent = timeString;
            });
        }, 60000);
    </script>
    
    @stack('scripts')
</body>
</html>