@extends('layouts.app')

@section('title', 'Kelola Periode')

@section('breadcrumb')
<span class="text-dark">Kelola Periode</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-calendar3 me-2"></i>Kelola Periode</h4>
        <p class="text-muted small mb-0 mt-1">Riwayat semua periode yang telah diproses.</p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('generate.index') }}" class="btn btn-primary">
        <i class="bi bi-play-circle me-1"></i> Generate Baru
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="font-size:.85rem; text-transform:uppercase; letter-spacing:.03em; color:#6c757d; background:#f8f9fa;">
                    <th>Periode</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Tanggal Gajian</th>
                    <th class="text-center">Threshold</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periods as $p)
                @php $thr = $p->threshold; @endphp
                <tr>
                    <td class="fw-semibold">{{ $p->label }}</td>
                    <td class="small">{{ $p->start_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="small">{{ $p->end_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="small">{{ $p->pay_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-center">
                        @if($thr)
                            <span class="badge bg-light text-dark border" title="Max Rate/jam" style="font-size:.75rem;">
                                Rp {{ number_format($thr->max_rate,0,',','.') }}/jam
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('period.dashboard', $p->id) }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Buka Periode
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x d-block mb-2" style="font-size:2.5rem;"></i>
                        Belum ada periode yang tercatat.<br>
                        <a href="{{ route('generate.index') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-play-circle me-1"></i> Mulai Generate
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
