<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Payroll App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
        }
        .login-logo {
            width: 72px;
            height: 72px;
            background: #1e3a5f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: #fff;
            font-size: 2rem;
        }
        .btn-login {
            background: #1e3a5f;
            color: #fff;
            border: none;
            padding: .75rem;
            font-weight: 600;
            letter-spacing: .03em;
        }
        .btn-login:hover { background: #163050; color: #fff; }
        .form-control:focus { border-color: #2d6a9f; box-shadow: 0 0 0 .2rem rgba(45,106,159,.25); }
    </style>
</head>
<body>
<div class="login-card">
    @php $settings = \App\Models\AppSetting::first(); @endphp
    <div class="login-logo">
        @if($settings?->logo_path && file_exists(storage_path('app/public/' . $settings->logo_path)))
            <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Logo" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
        @else
            <i class="bi bi-building"></i>
        @endif
    </div>
    <h4 class="text-center fw-bold mb-1">{{ $settings->company_name ?? config('payroll.company_name', 'Payroll App') }}</h4>
    <p class="text-center text-muted small mb-4">Masuk untuk melanjutkan</p>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control @error('username') is-invalid @enderror"
                       id="username" name="username" value="{{ old('username') }}"
                       placeholder="Masukkan username" autofocus autocomplete="username">
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" placeholder="Masukkan password" autocomplete="current-password">
                <button class="btn btn-outline-secondary" type="button" id="togglePwd">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
        </div>
        <button type="submit" class="btn btn-login w-100 rounded-pill">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePwd').addEventListener('click', function() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pwd.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
</body>
</html>
