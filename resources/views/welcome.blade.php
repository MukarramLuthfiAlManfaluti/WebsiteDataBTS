<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BTS Monitoring — Kabupaten HSU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{
      min-height:100vh; margin:0;
      background:
        radial-gradient(1200px 600px at -10% -10%, #2563eb33, transparent 60%),
        radial-gradient(900px 500px at 110% 10%, #1d4ed833, transparent 60%),
        linear-gradient(180deg, #0f172a, #0b1227);
      color:#e6e6f0; display:flex; flex-direction:column;
    }
    .navbar-blur{ backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
      background: rgba(15, 23, 42, 0.55); border-bottom:1px solid rgba(255,255,255,.08);}
    .hero{ padding:5rem 1rem 3rem; text-align:center; }
    .hero .title{ font-weight:800; line-height:1.15; letter-spacing:.3px; }
    .hero .subtitle{ color:#cbd5e1; }
    .glass{
      backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12);
      border-radius:1.25rem; box-shadow:0 20px 50px rgba(0,0,0,0.35);
    }
    .stat{ border:1px solid rgba(255,255,255,.12); border-radius:1rem;
      padding:1.25rem; height:100%; }
    .muted{ color:#c7cbe6; }
    .btn-gradient{ background: linear-gradient(90deg,#2563eb,#1d4ed8); border:none;
      color:#fff; font-weight:600; border-radius:.9rem; padding:.8rem 1.15rem; }
    .btn-gradient:hover{ filter:brightness(1.05); }
    a.link{ color:#c7cbe6; text-decoration:none; }
    a.link:hover{ color:#fff; text-decoration:underline; }
    footer{ margin-top:auto; padding:1rem 0; color:#9aa4c9; text-align:center;
      border-top:1px solid rgba(255,255,255,.08); }

      .center-wrap{
  flex: 1;                      
  display: flex;
  flex-direction: column;
  justify-content: center;      
  align-items: center;       
  padding: 2rem 1rem;
}
.hero{ padding: 0 1rem 1.5rem; } 

  </style>
</head>


<body>
  <div class="center-wrap">
    <header class="hero container">
      <h1 class="title display-5">
        Monitoring & Manajemen <span style="color:#60a5fa">Base Transceiver Station</span><br>
        Kabupaten Hulu Sungai Utara
      </h1>
      <p class="subtitle mt-3">
        Silakan masuk atau daftar untuk menggunakan sistem.
      </p>
    </header>

    <main class="container pb-5 text-center">
      <div class="d-flex flex-column align-items-center gap-3" style="max-width: 400px; margin:0 auto;">
        @if (Route::has('login'))
          <a href="{{ route('login') }}" class="btn btn-outline-light w-100 py-3 fs-5">Masuk</a>
        @endif
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="btn btn-gradient w-100 py-3 fs-5">Daftar Akun</a>
        @endif
      </div>
    </main>
  </div>

  <footer>
    © {{ date('Y') }} Dinas Kominfo — Kabupaten Hulu Sungai Utara. Dibuat untuk operasional & pelaporan BTS.
  </footer>
</body>

</html>
