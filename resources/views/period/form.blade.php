@extends('layouts.app')

@section('title', $period ? 'Edit Periode' : 'Tambah Periode')

@section('breadcrumb')
<a href="{{ route('period.index') }}" class="text-decoration-none text-muted">Kelola Periode</a>
<span class="text-muted mx-1">/</span>
<span class="text-dark">{{ $period ? 'Edit' : 'Tambah' }}</span>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-5">

<h4 class="fw-bold mb-1"><i class="bi bi-calendar-plus me-2"></i>{{ $period ? 'Edit Periode' : 'Tambah Periode Baru' }}</h4>
<p class="text-muted mb-4 small">Tanggal mulai, selesai, dan gajian akan diisi otomatis.</p>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body p-4">
        <form method="POST" action="{{ $period ? route('period.update', $period) : route('period.store') }}">
            @csrf
            @if($period) @method('PUT') @endif

            <div class="row g-3 mb-3">
                <div class="col-7">
                    <label for="month" class="form-label fw-semibold">Bulan</label>
                    <select name="month" id="month" class="form-select" required>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $m)
                            <option value="{{ $i+1 }}" {{ old('month', $period?->month ?? now()->month) == $i+1 ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5">
                    <label for="year" class="form-label fw-semibold">Tahun</label>
                    <input type="number" name="year" id="year" class="form-control" min="2020" max="2100"
                           value="{{ old('year', $period?->year ?? now()->year) }}" required>
                </div>
            </div>

            <div class="alert alert-info py-2 small" id="datePreview">
                <i class="bi bi-info-circle me-1"></i> <span id="datePreviewText">Pilih bulan & tahun untuk melihat tanggal otomatis.</span>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> {{ $period ? 'Simpan' : 'Tambah Periode' }}
                </button>
                <a href="{{ route('period.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

</div>
</div>
@endsection

@push('scripts')
<script>
function updatePreview() {
    const month = parseInt(document.getElementById('month').value);
    const year  = parseInt(document.getElementById('year').value);
    if (!month || !year || year < 2020) return;

    const months = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const lastDay = new Date(year, month, 0).getDate();
    const payMonth = month === 12 ? 1 : month + 1;
    const payYear  = month === 12 ? year + 1 : year;

    document.getElementById('datePreviewText').innerHTML =
        `<strong>Mulai:</strong> 1 ${months[month]} ${year} &nbsp;·&nbsp; ` +
        `<strong>Selesai:</strong> ${lastDay} ${months[month]} ${year} &nbsp;·&nbsp; ` +
        `<strong>Gajian:</strong> 20 ${months[payMonth]} ${payYear}`;
}
document.getElementById('month').addEventListener('change', updatePreview);
document.getElementById('year').addEventListener('input', updatePreview);
updatePreview();
</script>
@endpush
