<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun — BTS Monitoring</title>

  {{-- Bootstrap CSS (kalau belum ter-bundle) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Background gradient biru */
    body{
      min-height:100vh;
      background: radial-gradient(1200px 600px at -10% -10%, #2563eb44, transparent 60%),
                  radial-gradient(800px 400px at 110% 10%, #1d4ed844, transparent 60%),
                  linear-gradient(180deg, #0f172a, #0b1227);
      display:flex; align-items:center; justify-content:center;
      color:#e6e6f0;
    }
    /* Card glassmorphism */
    .auth-card{
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 1.25rem;
      box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    }
    .auth-header{
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      font-weight: 600;
      letter-spacing: .3px;
      color:#fff;
    }
    .form-label{ color:#cbd5e1; font-weight:500; }
    .form-control{
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      color:#fff;
    }
    .form-control:focus{
      border-color:#2563eb; box-shadow: 0 0 0 .2rem rgba(37,99,235,.25);
      background: rgba(255,255,255,0.1); color:#fff;
    }
    .btn-gradient{
      background: linear-gradient(90deg,#2563eb,#1d4ed8);
      border: none; color:#fff; font-weight:600;
      border-radius: .8rem; padding:.65rem 1rem;
    }
    .btn-gradient:hover{ filter:brightness(1.05); }
    .link-light-muted{ color:#c7cbe6; text-decoration:none; }
    .link-light-muted:hover{ color:#fff; text-decoration:underline; }
    .invalid-feedback{ display:block; }
  </style>
</head>
<body>

  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="auth-card">
          <div class="auth-header d-flex align-items-center gap-2">
            
            <span>Daftar Akun</span>
          </div>
          <div class="p-4 p-md-5">

            {{-- Flash error global (opsional) --}}
            @if ($errors->any())
              <div class="alert alert-danger small">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
              @csrf

              <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="new-password">
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-4">
                <label for="password-confirm" class="form-label">Konfirmasi Kata Sandi</label>
                <input id="password-confirm" type="password"
                       class="form-control"
                       name="password_confirmation" required autocomplete="new-password">
              </div>

              <div class="d-grid gap-3">
                <button type="submit" class="btn btn-gradient">
                  Buat Akun
                </button>
                <div class="text-center">
                  <span class="me-1 text-secondary">Sudah punya akun?</span>
                  <a class="link-light-muted" href="{{ route('login') }}">Masuk di sini</a>
                </div>
              </div>
            </form>

          </div>
        </div>

        
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
