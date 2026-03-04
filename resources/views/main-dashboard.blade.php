@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .stat-card { border: none; border-radius: .75rem; transition: transform .15s; cursor: default; }
    .stat-card:hover { transform: translateY(-3px); }
    .stat-icon { width: 48px; height: 48px; border-radius: .75rem; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
    .menu-card { border: none; border-radius: .75rem; text-decoration: none; color: inherit; transition: transform .15s, box-shadow .15s; display: block; height: 100%; }
    .menu-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,.12); color: inherit; }
    .menu-icon { width: 52px; height: 52px; border-radius: .75rem; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: .6rem; }
    .step-badge { width: 26px; height: 26px; border-radius: 50%; background: rgba(30,58,95,.12); display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: .8rem; flex-shrink: 0; }
    [data-bs-theme="dark"] .step-badge { background: rgba(255,255,255,.12); }
</style>

{{-- HERO --}}
<div class="rounded-3 p-4 mb-4 text-white" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 100%);">
    <div class="d-flex align-items-center mb-1">
        <i class="bi bi-cash-stack me-2" style="font-size:1.7rem;"></i>
        <h4 class="fw-bold mb-0">Sistem Penggajian</h4>
    </div>
    <p class="mb-0 opacity-75 small">Upload rekapan Excel &rarr; Generate otomatis &rarr; Download slip gaji PDF</p>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Agent</div>
                    <div class="fw-bold fs-4 lh-1">{{ $totalAgent }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-person-dash-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Freelance</div>
                    <div class="fw-bold fs-4 lh-1">{{ $totalFreelance }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-diagram-3-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Akun</div>
                    <div class="fw-bold fs-4 lh-1">{{ $totalAkun }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-question-circle-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Akun Tak Bertuan</div>
                    <div class="fw-bold fs-4 lh-1">{{ $totalAkunTakBertuan }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Periode</div>
                    <div class="fw-bold fs-4 lh-1">{{ $totalPeriod }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1"></i> Cara Kerja</h6>
        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <div class="d-flex align-items-start gap-2">
                    <div class="step-badge mt-1">1</div>
                    <div><strong>Atur Pembagian Akun</strong><div class="text-muted small">Agent mana pakai akun mana</div></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="d-flex align-items-start gap-2">
                    <div class="step-badge mt-1">2</div>
                    <div><strong>Buat Periode</strong><div class="text-muted small">Pilih bulan & tahun gaji</div></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="d-flex align-items-start gap-2">
                    <div class="step-badge mt-1">3</div>
                    <div><strong>Upload 2 File Excel</strong><div class="text-muted small">Data agent + data akun</div></div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="d-flex align-items-start gap-2">
                    <div class="step-badge mt-1">4</div>
                    <div><strong>Download Slip PDF</strong><div class="text-muted small">Siap cetak per agent</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection