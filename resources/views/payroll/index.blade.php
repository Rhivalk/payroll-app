@extends('layouts.app')

@section('title', 'Hasil Payroll')

@section('breadcrumb')
<span class="text-dark">Hasil Payroll</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-table me-2"></i>Hasil Payroll</h4>
    <span class="text-muted small">Diurutkan berdasarkan periode terbaru</span>
</div>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="font-size:.85rem; text-transform:uppercase; letter-spacing:.03em; color:#6c757d; background:#f8f9fa;">
                    <th>Periode</th>
                    <th>Agent</th>
                    <th class="text-end">Gaji Akun</th>
                    <th class="text-end">Lembur</th>
                    <th class="text-end">Potongan</th>
                    <th class="text-end">Gaji Bersih</th>
                    <th class="text-center">Slip</th>
                </tr>
            </thead>
            <tbody>
                @php $lastPeriodId = null; @endphp
                @forelse($payrolls as $pr)
                @if($lastPeriodId !== $pr->period_id)
                <tr class="table-light">
                    <td colspan="7" class="fw-bold text-muted small py-2" style="letter-spacing:.03em;">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $pr->period?->label ?? 'Periode #'.$pr->period_id }}
                        <span class="ms-2 badge bg-secondary">{{ $payrolls->where('period_id', $pr->period_id)->count() }} agent</span>
                    </td>
                </tr>
                @php $lastPeriodId = $pr->period_id; @endphp
                @endif
                <tr>
                    <td class="text-muted small ps-4">{{ $pr->period?->label ?? '-' }}</td>
                    <td class="fw-semibold">{{ $pr->agent?->name ?? 'Agent #' . $pr->agent_id }}</td>
                    <td class="text-end">Rp {{ number_format($pr->total_gaji_akun, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($pr->lembur_total, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($pr->potongan_total, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold text-success">Rp {{ number_format($pr->gaji_bersih, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="{{ route('payroll.slip', $pr) }}" class="btn btn-sm btn-outline-success" target="_blank" title="Lihat Slip">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox d-block mb-2" style="font-size:2.5rem;"></i>
                        Belum ada data payroll.<br>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('generate.index') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-play-circle me-1"></i> Mulai Generate
                            </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
