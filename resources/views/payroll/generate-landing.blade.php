@extends('layouts.app')

@section('title', 'Generate Payroll')

@section('breadcrumb')
<span class="text-dark">Generate Payroll</span>
@endsection

@section('content')
<h4 class="fw-bold mb-1"><i class="bi bi-play-circle-fill me-2"></i>Generate Payroll</h4>
<p class="text-muted mb-4">Pilih periode dan upload dua file Excel untuk memulai proses penggajian.</p>

<div class="row g-4">
<div class="col-lg-8">

{{-- MAIN FORM --}}
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('generate.select') }}">
            @csrf

            {{-- STEP 1: PILIH PERIODE --}}
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar3 me-1 text-primary"></i> Langkah 1 — Pilih Periode</h6>

            <div class="mb-3">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="period_type" id="pt_existing" value="existing"
                           {{ old('period_type','existing') === 'existing' ? 'checked' : '' }} onchange="togglePeriodMode(this.value)">
                    <label class="form-check-label" for="pt_existing">Periode yang sudah ada</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="period_type" id="pt_new" value="new"
                           {{ old('period_type') === 'new' ? 'checked' : '' }} onchange="togglePeriodMode(this.value)">
                    <label class="form-check-label" for="pt_new">Buat periode baru</label>
                </div>
            </div>

            {{-- Existing period selector --}}
            <div id="mode_existing" class="mb-4">
                <select name="period_id" class="form-select @error('period_id') is-invalid @enderror">
                    <option value="">-- Pilih Periode --</option>
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" {{ old('period_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->label }}
                        </option>
                    @endforeach
                </select>
                @error('period_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($periods->isEmpty())
                    <div class="form-text text-warning"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada periode. Pilih "Buat periode baru".</div>
                @endif
            </div>

            {{-- New period inputs --}}
            <div id="mode_new" class="mb-4" style="display:none;">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Bulan</label>
                        <select name="period_month" class="form-select @error('period_month') is-invalid @enderror">
                            <option value="">-- Bulan --</option>
                            @foreach(['Jan'=>1,'Feb'=>2,'Mar'=>3,'Apr'=>4,'Mei'=>5,'Jun'=>6,'Jul'=>7,'Agu'=>8,'Sep'=>9,'Okt'=>10,'Nov'=>11,'Des'=>12] as $lbl=>$num)
                                <option value="{{ $num }}" {{ old('period_month')==$num ? 'selected':'' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        @error('period_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tahun</label>
                        <input type="number" name="period_year" class="form-control @error('period_year') is-invalid @enderror"
                               value="{{ old('period_year', date('Y')) }}" min="2020" max="2099">
                        @error('period_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-text">Tanggal gajian otomatis diatur ke tanggal 20.</div>
            </div>

            <hr class="my-4">

            {{-- SUBMIT --}}
            <div class="d-flex gap-2">
                @if($threshold)
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-arrow-right me-1"></i> Lanjutkan ke Upload File
                    </button>
                @else
                    <button type="submit" class="btn btn-secondary px-4" disabled title="Set threshold terlebih dahulu">
                        <i class="bi bi-lock me-1"></i> Threshold Belum Diset
                    </button>
                    <a href="{{ route('threshold.global') }}" class="btn btn-warning">
                        <i class="bi bi-sliders me-1"></i> Set Threshold Sekarang
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

</div>{{-- /col-lg-8 --}}

{{-- SIDEBAR INFO --}}
<div class="col-lg-4">

    {{-- Threshold info --}}
    <div class="card border-0 shadow-sm mb-3" style="border-radius:.75rem;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-sliders me-1"></i> Threshold Aktif</h6>
                <a href="{{ route('threshold.global') }}" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2" style="font-size:.75rem;">Ubah</a>
            </div>
            @if($threshold)
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge bg-light text-dark border">Jam ≥ {{ $threshold->min_hours }}</span>
                    <span class="badge bg-light text-dark border">TPA ≥ {{ $threshold->min_tpa }}%</span>
                    <span class="badge bg-light text-dark border">RLV ≥ {{ $threshold->min_rlv }}%</span>
                    <span class="badge bg-light text-dark border">APM ≥ {{ $threshold->min_apm }}</span>
                    <span class="badge bg-light text-dark border">MST ≤ {{ $threshold->max_mst }}%</span>
                    <span class="badge bg-success text-white">Rp {{ number_format($threshold->max_rate,0,',','.') }}/jam</span>
                    <span class="badge bg-danger text-white">Min Rp {{ number_format($threshold->min_rate,0,',','.') }}/jam</span>
                </div>
            @else
                <p class="text-danger small mb-0"><i class="bi bi-exclamation-triangle me-1"></i> Threshold belum diset. Wajib diset sebelum generate.</p>
            @endif
        </div>
    </div>

    {{-- Pembagian Akun preview --}}
    <div class="card border-0 shadow-sm" style="border-radius:.75rem;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-1"></i> Pembagian Akun</h6>
                <a href="{{ route('assignment.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:.75rem;">Ubah</a>
            </div>
            @if($assignments->count())
                @php $grouped = $assignments->groupBy('agent_id'); @endphp
                @foreach($grouped as $agentId => $rows)
                <div class="mb-1">
                    <span class="fw-semibold small">{{ $rows->first()->agent?->name }}</span>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        @foreach($rows as $r)
                            <span class="badge bg-light text-dark border" style="font-size:.7rem;">{{ $r->account?->account_name }}</span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-warning small mb-0"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada pembagian akun.</p>
            @endif
        </div>
    </div>

</div>
</div>
@endsection

@push('scripts')
<script>
function togglePeriodMode(val) {
    document.getElementById('mode_existing').style.display = (val === 'existing') ? '' : 'none';
    document.getElementById('mode_new').style.display      = (val === 'new')      ? '' : 'none';
}
// Init on page load
document.addEventListener('DOMContentLoaded', function() {
    const checked = document.querySelector('input[name="period_type"]:checked');
    if (checked) togglePeriodMode(checked.value);
});
</script>
@endpush
