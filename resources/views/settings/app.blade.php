@extends('layouts.app')

@section('title', 'Pengaturan')

@section('breadcrumb')
<span class="text-dark">Pengaturan</span>
@endsection

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-gear-fill me-2"></i>Pengaturan</h4>

<div class="row g-4">
    {{-- LEFT COLUMN --}}
    <div class="col-lg-5">

        {{-- INFO USER --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:52px;height:52px;border-radius:50%;background:#1e3a5f;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.4rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <div class="text-muted small">
                            @username: {{ auth()->user()->username }}
                            &nbsp;·&nbsp;
                            @if(auth()->user()->isAdmin())
                                <span class="badge bg-warning text-dark">Admin</span>
                            @else
                                <span class="badge bg-secondary">Viewer</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- GANTI PASSWORD --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-key me-1"></i> Ganti Password</h6>
                <form method="POST" action="{{ route('settings.password') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="••••••">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="••••••">
                        @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="••••••">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Simpan Password
                    </button>
                </form>
            </div>
        </div>

        {{-- TEMA --}}
        <div class="card border-0 shadow-sm" style="border-radius:.75rem;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-palette me-1"></i> Tema Tampilan</h6>
                <form method="POST" action="{{ route('settings.theme') }}">
                    @csrf
                    <div class="d-flex gap-3 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme" id="themeLight" value="light"
                                   {{ auth()->user()->theme === 'light' ? 'checked' : '' }}>
                            <label class="form-check-label" for="themeLight">
                                <i class="bi bi-sun me-1"></i> Terang
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme" id="themeDark" value="dark"
                                   {{ auth()->user()->theme === 'dark' ? 'checked' : '' }}>
                            <label class="form-check-label" for="themeDark">
                                <i class="bi bi-moon me-1"></i> Gelap
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-check-lg me-1"></i> Terapkan Tema
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- RIGHT COLUMN (ADMIN ONLY) --}}
    @if(auth()->user()->isAdmin())
    <div class="col-lg-7">

        {{-- UPLOAD LOGO --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-image me-1"></i> Logo Perusahaan</h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($settings?->logo_path)
                        <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Logo" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid #dee2e6;">
                        <span class="text-muted small">Logo saat ini</span>
                    @else
                        <div style="width:64px;height:64px;border-radius:50%;background:#e9ecef;display:flex;align-items:center;justify-content:center;color:#adb5bd;font-size:1.8rem;">
                            <i class="bi bi-building"></i>
                        </div>
                        <span class="text-muted small">Belum ada logo</span>
                    @endif
                </div>
                <form method="POST" action="{{ route('settings.logo') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/png,image/jpeg">
                        <div class="form-text">Format PNG/JPG, maks. 2MB</div>
                        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-upload me-1"></i> Upload Logo
                    </button>
                </form>
            </div>
        </div>

        {{-- INFO PERUSAHAAN --}}
        <div class="card border-0 shadow-sm" style="border-radius:.75rem;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-building me-1"></i> Informasi Perusahaan</h6>
                <form method="POST" action="{{ route('settings.company') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings->company_name ?? config('payroll.company_name')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <input type="text" name="company_address" class="form-control" value="{{ old('company_address', $settings->company_address ?? config('payroll.company_address')) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="company_email" class="form-control" value="{{ old('company_email', $settings->company_email ?? config('payroll.company_email')) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">No. Telepon</label>
                            <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone', $settings->company_phone ?? config('payroll.company_phone')) }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save me-1"></i> Simpan Info Perusahaan
                    </button>
                </form>
            </div>
        </div>

    </div>
    @endif

</div>

{{-- LOGOUT --}}
<div class="mt-4 pt-3 border-top">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-box-arrow-left me-1"></i> Keluar dari Aplikasi
        </button>
    </form>
</div>
@endsection
