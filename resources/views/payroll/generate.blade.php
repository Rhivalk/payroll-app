@extends('layouts.app')

@section('title', 'Generate Payroll — ' . $period->label)

@section('breadcrumb')
<a href="{{ route('period.index') }}" class="text-decoration-none text-muted">Periode</a>
<span class="text-muted mx-1">/</span>
<a href="{{ route('period.dashboard', $period->id) }}" class="text-decoration-none text-muted">{{ $period->label }}</a>
<span class="text-muted mx-1">/</span>
<span class="text-dark">Generate</span>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">

<h4 class="fw-bold mb-1"><i class="bi bi-cloud-upload me-2"></i>Generate Payroll</h4>
<p class="text-muted mb-4">Periode: <strong>{{ $period->label }}</strong></p>

@if(session('validation_errors'))
<div class="alert alert-danger">
    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Data tidak valid:</div>
    <ul class="mb-0 small">
        @foreach(session('validation_errors') as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- THRESHOLD INFO --}}
@if($threshold)
<div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;border-left:4px solid #198754 !important;">
    <div class="card-body py-2">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="text-success fw-semibold small"><i class="bi bi-check-circle me-1"></i> Threshold aktif</span>
            <span class="badge bg-light text-dark border">Hours ≥ {{ $threshold->min_hours }}</span>
            <span class="badge bg-light text-dark border">TPA ≥ {{ $threshold->min_tpa }}</span>
            <span class="badge bg-light text-dark border">RLV ≥ {{ $threshold->min_rlv }}</span>
            <span class="badge bg-light text-dark border">APM ≥ {{ $threshold->min_apm }}</span>
            <span class="badge bg-light text-dark border">MST ≤ {{ $threshold->max_mst }}</span>
            <span class="badge bg-success text-white">Lulus: Rp {{ number_format($threshold->max_rate,0,',','.') }}/jam</span>
            <span class="badge bg-danger text-white">Gagal: Rp {{ number_format($threshold->min_rate,0,',','.') }}/jam</span>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-1"></i>
    <strong>Threshold belum diset</strong> untuk periode ini. Perkalian tidak bisa dihitung.
    <a href="{{ route('threshold.index', $period->id) }}" class="alert-link ms-2">Set Threshold Sekarang</a>
</div>
@endif

{{-- UPLOAD FORM --}}
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('payroll.upload.store', $period->id) }}" enctype="multipart/form-data">
            @csrf

            {{-- FILE 1: DATA AGENT --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-person-lines-fill me-1 text-primary"></i> File 1: Data Agent
                </label>
                <input type="file" name="file_agent"
                       class="form-control form-control-lg @error('file_agent') is-invalid @enderror"
                       accept=".xlsx,.xls,.csv">
                <div class="form-text">
                    Kolom: <code>Nama Agent</code>, <code>Telat</code>, <code>Off</code>, <code>Tanpa Keterangan</code>,
                    <code>Koperasi</code>, <code>Pinjaman</code>, <code>Olahraga</code>, <code>Denda</code>, <code>Lemburan</code>
                    &nbsp;·&nbsp; <a href="{{ route('payroll.template', 'agent') }}" class="text-decoration-none"><i class="bi bi-download me-1"></i>Download Template</a>
                </div>
                @error('file_agent')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- FILE 2: DATA AKUN --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-diagram-3-fill me-1 text-warning"></i> File 2: Data Akun
                </label>
                <input type="file" name="file_akun"
                       class="form-control form-control-lg @error('file_akun') is-invalid @enderror"
                       accept=".xlsx,.xls,.csv">
                <div class="form-text">
                    Kolom: <code>Nama Akun</code>, <code>Hours</code>, <code>TPA</code>, <code>RLV</code>,
                    <code>APM</code>, <code>MST</code>, <code>Jam Terlembur</code>, <code>Nominal Terlembur</code>
                    &nbsp;·&nbsp; <a href="{{ route('payroll.template', 'akun') }}" class="text-decoration-none"><i class="bi bi-download me-1"></i>Download Template</a>
                </div>
                @error('file_akun')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4" {{ !$threshold ? 'disabled' : '' }}>
                    <i class="bi bi-upload me-1"></i> Upload & Preview
                </button>
                <a href="{{ route('period.dashboard', $period->id) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

{{-- PEMBAGIAN AKUN --}}
@if($assignments->count())
<div class="card border-0 shadow-sm mt-4" style="border-radius:.75rem;">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-1"></i> Pembagian Akun</h6>
            <a href="{{ route('assignment.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Agent</th><th>Akun yang Ditugaskan</th></tr></thead>
                <tbody>
                    @php $grouped = $assignments->groupBy('agent_id'); @endphp
                    @foreach($grouped as $agentId => $rows)
                    <tr>
                        <td class="fw-semibold">{{ $rows->first()->agent->name }}</td>
                        <td>
                            @foreach($rows as $r)
                                <span class="badge bg-light text-dark border me-1">{{ $r->account->account_name }}</span>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

</div>
</div>
@endsection
