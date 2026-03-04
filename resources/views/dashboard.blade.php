@extends('layouts.app')

@section('title', 'Periode ' . $period->label)

@section('breadcrumb')
<a href="{{ route('period.index') }}" class="text-decoration-none text-muted">Kelola Periode</a>
<span class="text-muted mx-1">/</span>
<span class="text-dark">{{ $period->label }}</span>
@endsection

@section('content')
<style>
    .table-payroll th { font-size:.82rem; text-transform:uppercase; letter-spacing:.03em; color:#6c757d; background:#f8f9fa; }
    .edit-group { display:flex; align-items:center; gap:4px; }
    .edit-group input { width:110px; padding:.25rem .5rem; font-size:.85rem; border:1px solid #dee2e6; border-radius:.375rem; background:var(--bs-body-bg); color:var(--bs-body-color); }
    .edit-group button { white-space:nowrap; }
</style>

{{-- PAGE HEADER --}}
<div class="rounded-3 p-4 mb-4 text-white" style="background:linear-gradient(135deg,#1e3a5f 0%,#2d6a9f 100%);">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Periode {{ $period->label }}</h4>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @php
                    $badgeColor = match($period->status) { 'closed'=>'danger','processed'=>'primary',default=>'warning' };
                    $badgeLabel = match($period->status) { 'closed'=>'Ditutup','processed'=>'Aktif',default=>'Draft' };
                @endphp
                <span class="badge bg-{{ $badgeColor }} px-3 py-2">{{ $badgeLabel }}</span>
                @if($period->start_date)
                    <span class="opacity-75 small"><i class="bi bi-calendar3 me-1"></i>{{ $period->start_date->format('d/m/Y') }} — {{ $period->end_date?->format('d/m/Y') }}</span>
                @endif
                @if($period->pay_date)
                    <span class="opacity-75 small"><i class="bi bi-cash me-1"></i>Gajian: {{ $period->pay_date->format('d/m/Y') }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- EMPTY STATE --}}
@if($payrolls->isEmpty())
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-body text-center py-5">
        <i class="bi bi-file-earmark-spreadsheet d-block mb-3" style="font-size:3rem;color:#adb5bd;"></i>
        <h5 class="fw-bold">Belum Ada Data Payroll</h5>
        <p class="text-muted mb-4">Upload 2 file Excel untuk memulai proses penggajian periode ini.</p>
        @if($period->status !== 'closed' && auth()->user()->isAdmin())
            <a href="{{ route('payroll.upload', $period) }}" class="btn btn-primary px-4">
                <i class="bi bi-upload me-1"></i> Generate Payroll
            </a>
        @endif
    </div>
</div>
@else

{{-- TOOLBAR --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div class="text-muted small">
        <i class="bi bi-people me-1"></i> <strong>{{ $payrolls->count() }}</strong> agent
        &nbsp;·&nbsp; Total Bersih: <strong class="text-success">Rp {{ number_format($payrolls->sum('gaji_bersih'),0,',','.') }}</strong>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('payroll.slips.download', $period->id) }}" class="btn btn-success btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i> Download Semua Slip
        </a>
        <a href="{{ route('payroll.slips.print', $period->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Semua
        </a>
        <a href="{{ route('payroll.slips.export', $period->id) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        @if(auth()->user()->isAdmin())
        <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetModal">
            <i class="bi bi-arrow-repeat me-1"></i> Generate Ulang
        </button>
        <a href="{{ route('threshold.index', $period) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-sliders me-1"></i> Threshold
        </a>
        @endif
    </div>
</div>

{{-- PAYROLL TABLE --}}
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover table-payroll align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Agent</th>
                    <th class="text-end">Gaji Akun</th>
                    <th class="text-end">Lembur</th>
                    <th class="text-end">Denda</th>
                    <th class="text-end">Pinjaman</th>
                    <th class="text-end">Potongan</th>
                    <th class="text-end">Gaji Bersih</th>
                    <th class="text-center">Slip</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payrolls as $i => $payroll)
                <tr>
                    <td class="text-muted small">{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $payroll->agent?->name ?? 'Agent #' . $payroll->agent_id }}</td>
                    <td class="text-end">Rp {{ number_format($payroll->total_gaji_akun,0,',','.') }}</td>

                    {{-- LEMBUR --}}
                    <td class="text-end">
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('payroll.lembur', $payroll->id) }}" class="edit-group justify-content-end">
                                @csrf <input type="number" name="amount" value="{{ $payroll->lembur_total }}" min="0">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-check-lg"></i></button>
                            </form>
                        @else
                            Rp {{ number_format($payroll->lembur_total,0,',','.') }}
                        @endif
                    </td>

                    {{-- DENDA --}}
                    <td class="text-end">
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('payroll.denda', $payroll->id) }}" class="edit-group justify-content-end">
                                @csrf <input type="number" name="amount" value="{{ $payroll->denda }}" min="0">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-check-lg"></i></button>
                            </form>
                        @else
                            Rp {{ number_format($payroll->denda??0,0,',','.') }}
                        @endif
                    </td>

                    {{-- PINJAMAN --}}
                    <td class="text-end">
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('payroll.pinjaman', $payroll->id) }}" class="edit-group justify-content-end">
                                @csrf <input type="number" name="amount" value="{{ $payroll->pinjaman }}" min="0">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-check-lg"></i></button>
                            </form>
                        @else
                            Rp {{ number_format($payroll->pinjaman??0,0,',','.') }}
                        @endif
                    </td>

                    <td class="text-end">Rp {{ number_format($payroll->potongan_total,0,',','.') }}</td>
                    <td class="text-end fw-bold text-success">Rp {{ number_format($payroll->gaji_bersih,0,',','.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('payroll.slip', $payroll) }}" class="btn btn-sm btn-outline-success" target="_blank" title="Lihat Slip">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Total</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('total_gaji_akun'),0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('lembur_total'),0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('denda'),0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('pinjaman'),0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('potongan_total'),0,',','.') }}</td>
                    <td class="text-end text-success">Rp {{ number_format($payrolls->sum('gaji_bersih'),0,',','.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
{{-- RESET MODAL --}}
@if(auth()->user()->isAdmin())
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Generate Ulang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted">
                Semua data payroll periode <strong>{{ $period->label }}</strong> akan dihapus dan kamu perlu upload ulang 2 file Excel. Lanjutkan?
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('payroll.reset', $period->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-repeat me-1"></i> Ya, Reset & Upload Ulang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endif

@endsection