<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — BTS Monitoring</title>

  {{-- Bootstrap CSS & FontAwesome --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
    .invalid-feedback{ display:block; color:#f87171; font-size:0.875rem; margin-top:0.25rem; }
    .form-control.is-invalid {
      border-color: #f87171;
      box-shadow: 0 0 0 .2rem rgba(248,113,113,.25);
      background: rgba(248,113,113,0.05);
    }
    .form-control.is-invalid:focus {
      border-color: #f87171;
      box-shadow: 0 0 0 .2rem rgba(248,113,113,.35);
    }
    .alert-danger {
      background: rgba(248,113,113,0.1);
      border: 1px solid rgba(248,113,113,0.3);
      color: #f87171;
      border-radius: 0.8rem;
      animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .shake {
      animation: shake 0.5s ease-in-out;
    }
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
  </style>
</head>
<body>

  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="auth-card">
          <div class="auth-header d-flex align-items-center gap-2">
           
            <span>Log in</span>
          </div>
          <div class="p-4 p-md-5">

            {{-- Flash error spesifik --}}
            @if ($errors->has('email') && !$errors->has('password'))
              <div class="alert alert-danger small">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Email Tidak Ditemukan:</strong> {{ $errors->first('email') }}
              </div>
            @elseif ($errors->has('password'))
              <div class="alert alert-danger small">
                <i class="fas fa-lock me-2"></i>
                <strong>Kata Sandi Salah:</strong> {{ $errors->first('password') }}
              </div>
            @elseif ($errors->any())
              <div class="alert alert-danger small">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
              @csrf

              <div class="mb-3">
                <label for="email" class="form-label">
                  <i class="fas fa-envelope me-2"></i>Email
                </label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" 
                       
                       required autofocus>
                @error('email')
                  <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                  </div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">
                  <i class="fas fa-lock me-2"></i>Kata Sandi
                </label>
                <div class="position-relative">
                  <input id="password" type="password"
                         class="form-control @error('password') is-invalid @enderror"
                         name="password" 
                         
                         required autocomplete="current-password">
                  <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-2 p-0" 
                          style="background: none; border: none; color: #cbd5e1;" 
                          onclick="togglePassword()">
                    <i id="passwordToggleIcon" class="fas fa-eye"></i>
                  </button>
                </div>
                @error('password')
                  <div class="invalid-feedback">
                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                  </div>
                @enderror
              </div>

              <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Ingat saya</label>
              </div>

              <div class="d-grid gap-3">
                <button type="submit" class="btn btn-gradient">
                  Masuk
                </button>
                <div class="text-center mt-3">
    @if (Route::has('password.request'))
        <a class="link-light-muted d-block mb-2" href="{{ route('password.request') }}">
          Lupa kata sandi?
        </a>
    @endif
    <a class="link-light-muted d-block" href="{{ route('register') }}">
      Belum punya akun? Daftar
    </a>
</div>

              </div>
            </form>

          </div>
        </div>

        
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus pada field yang error
    const emailField = document.getElementById('email');
    const passwordField = document.getElementById('password');
    
    // Jika ada error pada password, focus ke password field dan shake
    if (passwordField.classList.contains('is-invalid')) {
      passwordField.focus();
      passwordField.select();
      passwordField.classList.add('shake');
      setTimeout(() => passwordField.classList.remove('shake'), 500);
    }
    // Jika ada error pada email, focus ke email field dan shake
    else if (emailField.classList.contains('is-invalid')) {
      emailField.focus();
      emailField.select();
      emailField.classList.add('shake');
      setTimeout(() => emailField.classList.remove('shake'), 500);
    }
    
    // Clear validation errors saat user mulai mengetik
    emailField.addEventListener('input', function() {
      this.classList.remove('is-invalid');
      clearAlert();
    });
    
    passwordField.addEventListener('input', function() {
      this.classList.remove('is-invalid');
      clearAlert();
    });
    
    // Caps lock detection
    passwordField.addEventListener('keydown', function(event) {
      const capsLockWarning = document.getElementById('capsLockWarning');
      
      if (event.getModifierState('CapsLock')) {
        if (!capsLockWarning) {
          const warning = document.createElement('div');
          warning.id = 'capsLockWarning';
          warning.className = 'text-warning small mt-1';
          warning.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Caps Lock aktif';
          passwordField.parentNode.appendChild(warning);
        }
      } else {
        if (capsLockWarning) {
          capsLockWarning.remove();
        }
      }
    });
    
    function clearAlert() {
      const alert = document.querySelector('.alert-danger');
      if (alert) {
        alert.style.opacity = '0.5';
        setTimeout(() => {
          if (alert) alert.remove();
        }, 2000);
      }
    }
    
    // Form submission dengan loading state
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    form.addEventListener('submit', function() {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>Memproses...`;
      
      // Reset jika ada error (untuk development)
      setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }, 5000);
    });
  });
  
  // Toggle password visibility
  function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('passwordToggleIcon');
    
    if (passwordField.type === 'password') {
      passwordField.type = 'text';
      toggleIcon.classList.remove('fa-eye');
      toggleIcon.classList.add('fa-eye-slash');
    } else {
      passwordField.type = 'password';
      toggleIcon.classList.remove('fa-eye-slash');
      toggleIcon.classList.add('fa-eye');
    }
  }
  </script>
</body>
</html>
