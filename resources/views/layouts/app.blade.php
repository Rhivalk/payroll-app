<!DOCTYPE html>
@php
    $user = auth()->user();
    $theme = $user?->theme ?? 'light';
    $appSettings = \App\Models\AppSetting::first();
@endphp
<html lang="id" data-bs-theme="{{ $theme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Payroll') — {{ $appSettings->company_name ?? config('payroll.company_name', 'Payroll App') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: var(--bs-body-bg); }
        [data-bs-theme="light"] body, [data-bs-theme="light"] { --app-sidebar-bg: #1e3a5f; }
        [data-bs-theme="dark"]  body, [data-bs-theme="dark"]  { --app-sidebar-bg: #111827; }
        .app-topbar {
            background: #1e3a5f;
            color: #fff;
            padding: .6rem 1.2rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 8px rgba(0,0,0,.18);
        }
        .app-topbar .company-name { font-weight: 700; font-size: 1.05rem; letter-spacing: .01em; }
        .app-topbar .btn-menu { background: rgba(255,255,255,.15); border: none; color: #fff; border-radius: .4rem; padding: .35rem .6rem; font-size: 1.1rem; }
        .app-topbar .btn-menu:hover { background: rgba(255,255,255,.28); }
        .offcanvas-sidebar { width: 270px !important; }
        .sidebar-logo { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; }
        .sidebar-logo-placeholder { width: 48px; height: 48px; border-radius: 50%; background: #1e3a5f; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.4rem; }
        .nav-sidebar .nav-link { color: var(--bs-body-color); border-radius: .5rem; padding: .55rem .9rem; display: flex; align-items: center; gap: .6rem; font-size: .93rem; }
        .nav-sidebar .nav-link:hover, .nav-sidebar .nav-link.active { background: rgba(30,58,95,.12); color: #1e3a5f; }
        [data-bs-theme="dark"] .nav-sidebar .nav-link:hover, [data-bs-theme="dark"] .nav-sidebar .nav-link.active { background: rgba(255,255,255,.1); color: #fff; }
        .nav-sidebar .nav-link i { font-size: 1rem; width: 22px; text-align: center; }
        .nav-sidebar .section-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .08em; color: var(--bs-secondary-color); padding: .5rem .9rem .2rem; font-weight: 600; }
        .badge-admin { font-size: .7rem; padding: .2rem .5rem; }
        .main-content { padding: 1.5rem; }
    </style>
</head>
<body>

{{-- TOP BAR --}}
<div class="app-topbar">
    <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar">
        <i class="bi bi-list"></i>
    </button>
    @if($appSettings?->logo_path)
        <img src="{{ asset('storage/' . $appSettings->logo_path) }}" alt="Logo" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
    @endif
    <span class="company-name">{{ $appSettings->company_name ?? config('payroll.company_name', 'Payroll App') }}</span>
    <div class="ms-auto d-flex align-items-center gap-2">
        <span class="text-white-50 small d-none d-sm-inline">
            <i class="bi bi-person-circle me-1"></i>{{ $user?->username ?? $user?->name }}
            @if($user?->isAdmin())
                <span class="badge bg-warning text-dark badge-admin ms-1">Admin</span>
            @endif
        </span>
    </div>
</div>

{{-- SIDEBAR OFFCANVAS --}}
<div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="appSidebar">
    <div class="offcanvas-header border-bottom">
        <div class="d-flex align-items-center gap-2">
            @if($appSettings?->logo_path)
                <img src="{{ asset('storage/' . $appSettings->logo_path) }}" alt="Logo" class="sidebar-logo">
            @else
                <div class="sidebar-logo-placeholder"><i class="bi bi-building"></i></div>
            @endif
            <div>
                <div class="fw-bold small">{{ $appSettings->company_name ?? 'Payroll App' }}</div>
                <div class="text-muted" style="font-size:.75rem;">
                    {{ $user?->username }}
                    @if($user?->isAdmin())
                        <span class="badge bg-warning text-dark" style="font-size:.65rem;">Admin</span>
                    @else
                        <span class="badge bg-secondary" style="font-size:.65rem;">Viewer</span>
                    @endif
                </div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <ul class="nav flex-column nav-sidebar">

            {{-- 1. Dashboard --}}
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-fill"></i> Dashboard
                </a>
            </li>

            {{-- 2. Generate (admin only) --}}
            @if(auth()->user()?->isAdmin())
            <li class="nav-item">
                <a href="{{ route('generate.index') }}" class="nav-link {{ request()->routeIs('generate.*') ? 'active' : '' }}">
                    <i class="bi bi-play-circle-fill"></i> Generate
                </a>
            </li>
            @endif

            <li><span class="section-label mt-2">Data Master</span></li>

            {{-- 3. Manajemen Agent --}}
            <li class="nav-item">
                <a href="{{ route('agent.index') }}" class="nav-link {{ request()->routeIs('agent.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Manajemen Agent
                </a>
            </li>

            {{-- 4. Manajemen Akun --}}
            <li class="nav-item">
                <a href="{{ route('account.index') }}" class="nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i> Manajemen Akun
                </a>
            </li>

            {{-- 5. Pembagian Akun --}}
            <li class="nav-item">
                <a href="{{ route('assignment.index') }}" class="nav-link {{ request()->routeIs('assignment.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i> Pembagian Akun
                </a>
            </li>

            {{-- 6. Threshold (admin only) --}}
            @if(auth()->user()?->isAdmin())
            <li class="nav-item">
                <a href="{{ route('threshold.global') }}" class="nav-link {{ request()->routeIs('threshold.global') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i> Threshold
                </a>
            </li>
            @endif

            @if(auth()->user()?->isAdmin())
            <li><span class="section-label mt-2">Riwayat</span></li>

            {{-- 7. Kelola Periode --}}
            <li class="nav-item">
                <a href="{{ route('period.index') }}" class="nav-link {{ request()->routeIs('period.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Kelola Periode
                </a>
            </li>

            {{-- 8. Hasil Payroll --}}
            <li class="nav-item">
                <a href="{{ route('payroll.index') }}" class="nav-link {{ request()->routeIs('payroll.index') ? 'active' : '' }}">
                    <i class="bi bi-table"></i> Hasil Payroll
                </a>
            </li>
            @endif

            <li><span class="section-label mt-2">Akun</span></li>

            {{-- 9. Pengaturan --}}
            <li class="nav-item">
                <a href="{{ route('settings.app') }}" class="nav-link {{ request()->routeIs('settings.app') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i> Pengaturan
                </a>
            </li>

            {{-- 10. Keluar --}}
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start text-danger border-0 bg-transparent">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="main-content" style="max-width: 1200px; margin: 0 auto;">
    {{-- Breadcrumb --}}
    <nav class="mb-3 d-flex align-items-center gap-2 flex-wrap" style="font-size:.9rem;">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">
            <i class="bi bi-house"></i> Dashboard
        </a>
        @hasSection('breadcrumb')
            <span class="text-muted">/</span>
            @yield('breadcrumb')
        @endif
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any() && !session('success'))
        <div class="alert alert-warning alert-dismissible fade show py-2" role="alert">
            <i class="bi bi-exclamation-circle-fill me-1"></i>
            @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
