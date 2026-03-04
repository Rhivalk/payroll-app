@extends('layouts.app')

@section('title', 'Threshold')

@section('breadcrumb')
<span class="text-dark">Threshold</span>
@endsection

@section('content')
<h4 class="fw-bold mb-1"><i class="bi bi-sliders me-2"></i>Threshold</h4>
<p class="text-muted mb-4">Nilai threshold ini digunakan sebagai acuan saat generate payroll. Akan otomatis disalin ke periode yang belum memiliki threshold sendiri.</p>

<div class="row g-4">
<div class="col-lg-6">
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body p-4">
        <form action="{{ route('threshold.global.store') }}" method="POST">
            @csrf
            <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-1"></i> Nilai Threshold</h6>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Min. Jam Kerja</label>
                    <input type="number" name="min_hours" class="form-control"
                           value="{{ old('min_hours', $threshold->min_hours ?? 240) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Min. APM</label>
                    <input type="number" step="0.01" name="min_apm" class="form-control"
                           value="{{ old('min_apm', $threshold->min_apm ?? 4.00) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Min. TPA (%)</label>
                    <input type="number" step="0.01" name="min_tpa" class="form-control"
                           value="{{ old('min_tpa', $threshold->min_tpa ?? 25.00) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Min. RLV (%)</label>
                    <input type="number" step="0.01" name="min_rlv" class="form-control"
                           value="{{ old('min_rlv', $threshold->min_rlv ?? 55.00) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Max. MST (%)</label>
                    <input type="number" step="0.01" name="max_mst" class="form-control"
                           value="{{ old('max_mst', $threshold->max_mst ?? 15.00) }}" required>
                </div>
            </div>
            <hr>
            <h6 class="fw-bold mb-3"><i class="bi bi-currency-dollar me-1"></i> Rate & Penalty</h6>
            <div class="row g-3 mb-4">
                <div class="col-4">
                    <label class="form-label small fw-semibold">Max Rate (Rp/jam)</label>
                    <input type="number" name="max_rate" class="form-control"
                           value="{{ old('max_rate', $threshold->max_rate ?? 8000) }}" required>
                    <div class="form-text">Lulus semua</div>
                </div>
                <div class="col-4">
                    <label class="form-label small fw-semibold">Min Rate (Rp/jam)</label>
                    <input type="number" name="min_rate" class="form-control"
                           value="{{ old('min_rate', $threshold->min_rate ?? 3000) }}" required>
                    <div class="form-text">Gagal semua</div>
                </div>
                <div class="col-4">
                    <label class="form-label small fw-semibold">Penalty/Kat. (Rp)</label>
                    <input type="number" name="penalty_per_category" class="form-control"
                           value="{{ old('penalty_per_category', $threshold->penalty_per_category ?? 1000) }}" required>
                    <div class="form-text">Per kat. gagal</div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-check-lg me-1"></i> Simpan Threshold
            </button>
        </form>
    </div>
</div>
</div>

<div class="col-lg-6">
    <div class="card border-0 shadow-sm" style="border-radius:.75rem;">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-calculator me-1"></i> Rumus Perhitungan</h6>
            <div class="d-flex flex-column gap-2 small">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success px-3 py-2">Lulus semua</span>
                    <span>Max Rate × Jam Kerja</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-3 py-2">Lulus sebagian</span>
                    <span>(Max Rate − (N gagal × Penalty)) × Jam Kerja</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger px-3 py-2">Gagal semua</span>
                    <span>Min Rate × Jam Kerja</span>
                </div>
            </div>
            <div class="alert alert-info py-2 mt-3 small">
                <i class="bi bi-info-circle me-1"></i>
                Contoh: Max Rate <strong>Rp 8.000</strong>, Penalty <strong>Rp 1.000</strong>, Min Rate <strong>Rp 3.000</strong>.<br>
                Gagal 2 kategori → Rate = 8000 − (2 × 1000) = <strong>Rp 6.000/jam</strong>.
            </div>

            <hr>
            <h6 class="fw-bold mb-2 small text-muted text-uppercase" style="letter-spacing:.05em;">Cara Kerja</h6>
            <ol class="small text-muted mb-0 ps-3">
                <li>Cari nama akun dari file data akun yang diupload</li>
                <li>Cocokkan dengan data Pembagian Akun</li>
                <li>Ambil nama agent sesuai pembagian akun</li>
                <li>Ambil data performa dari file (Hours, TPA, RLV, APM, MST)</li>
                <li>Bandingkan dengan threshold ini, hitung rate, lalu kalikan jam kerja</li>
            </ol>
        </div>
    </div>
</div>
</div>
@endsection
