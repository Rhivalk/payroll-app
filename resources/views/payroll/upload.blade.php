@extends('layouts.app')

@section('title', 'Upload Rekapan - ' . $period->label)

@section('breadcrumb')
<a href="{{ route('period.dashboard', $period->id) }}" class="text-decoration-none text-muted">{{ $period->label ?? $period->month . '/' . $period->year }}</a>
<span class="text-muted mx-1">/</span>
<span class="text-dark">Upload Excel</span>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h4 class="fw-bold mb-1"><i class="bi bi-upload me-2"></i>Upload Rekapan Excel</h4>
        <p class="text-muted mb-4">Periode: <strong>{{ $period->label ?? $period->month . '/' . $period->year }}</strong></p>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('payroll.upload.store', $period) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="file" class="form-label fw-semibold">Pilih File Excel</label>
                        <input type="file" class="form-control form-control-lg @error('file') is-invalid @enderror" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Format yang diterima: .xlsx, .xls, .csv</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-cloud-upload me-1"></i> Upload & Proses
                        </button>
                        <a href="{{ route('period.dashboard', $period->id) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:.75rem;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-table me-1"></i> Contoh Format Excel</h6>
                <p class="text-muted small mb-2">Pastikan kolom berikut ada di file Excel Anda:</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Agent</th>
                                <th>Nama Akun</th>
                                <th>Jam Kerja</th>
                                <th>Status</th>
                                <th>Total Perkalian</th>
                                <th>Nominal</th>
                                <th>Jam Terlembur</th>
                                <th>Nominal Terlembur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Aan Syaputra</td>
                                <td>sadda_lulu</td>
                                <td>247</td>
                                <td>Achieved</td>
                                <td>7000</td>
                                <td>1729770</td>
                                <td>9</td>
                                <td>54000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
