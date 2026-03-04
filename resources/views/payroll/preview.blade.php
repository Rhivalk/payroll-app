@extends('layouts.app')

@section('title', 'Preview Generate — ' . $period->label)

@section('breadcrumb')
<a href="{{ route('period.index') }}" class="text-decoration-none text-muted">Periode</a>
<span class="text-muted mx-1">/</span>
<a href="{{ route('period.dashboard', $period->id) }}" class="text-decoration-none text-muted">{{ $period->label }}</a>
<span class="text-muted mx-1">/</span>
<a href="{{ route('payroll.upload', $period->id) }}" class="text-decoration-none text-muted">Generate</a>
<span class="text-muted mx-1">/</span>
<span class="text-dark">Preview</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-eye me-2"></i>Preview Data</h4>
        <p class="text-muted small mb-0">Periode: <strong>{{ $period->label }}</strong> — Periksa sebelum generate</p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('payroll.generate.confirm', $period->id) }}">
            @csrf
            <button type="submit" class="btn btn-success px-4">
                <i class="bi bi-lightning-charge me-1"></i> Generate Payroll
            </button>
        </form>
        <a href="{{ route('payroll.upload', $period->id) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Upload Ulang
        </a>
    </div>
</div>

{{-- PREVIEW DATA AGENT --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
    <div class="card-header bg-transparent border-bottom fw-bold">
        <i class="bi bi-person-lines-fill me-1 text-primary"></i>
        Preview Data Agent ({{ count($preview['agent_data']) }} agent)
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-light">
                <tr style="font-size:.8rem;text-transform:uppercase;letter-spacing:.03em;color:#6c757d;">
                    <th>Nama Agent</th>
                    <th class="text-center">Telat</th>
                    <th class="text-center">Off</th>
                    <th class="text-center">Tanpa Ket.</th>
                    <th class="text-end">Lemburan</th>
                    <th class="text-end">Koperasi</th>
                    <th class="text-end">Pinjaman</th>
                    <th class="text-end">Olahraga</th>
                    <th class="text-end">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($preview['agent_data'] as $agentId => $a)
                <tr>
                    <td class="fw-semibold">{{ $a['nama'] }}</td>
                    <td class="text-center">{{ $a['telat'] }}</td>
                    <td class="text-center">{{ $a['off'] }}</td>
                    <td class="text-center">{{ $a['tanpa_keterangan'] }}</td>
                    <td class="text-end text-success fw-semibold">Rp {{ number_format($a['lemburan'],0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($a['koperasi'],0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($a['pinjaman'],0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($a['olahraga'],0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($a['denda'],0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada data agent</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PREVIEW DATA AKUN --}}
<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="card-header bg-transparent border-bottom fw-bold">
        <i class="bi bi-diagram-3-fill me-1 text-warning"></i>
        Preview Data Akun ({{ count($preview['akun_data']) }} baris)
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-light">
                <tr style="font-size:.8rem;text-transform:uppercase;letter-spacing:.03em;color:#6c757d;">
                    <th>Nama Akun</th>
                    <th>Agent</th>
                    <th class="text-center">Hours</th>
                    <th class="text-center">TPA</th>
                    <th class="text-center">RLV</th>
                    <th class="text-center">APM</th>
                    <th class="text-center">MST</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Perkalian</th>
                    <th class="text-end">Nominal</th>
                    <th class="text-center">Jam Tlb</th>
                    <th class="text-end">Nom. Tlb</th>
                </tr>
            </thead>
            <tbody>
                @php $totalNominal = 0; $totalTlb = 0; @endphp
                @forelse($preview['akun_data'] as $a)
                @php $totalNominal += $a['nominal']; $totalTlb += $a['nominal_terlembur']; @endphp
                <tr>
                    <td class="fw-semibold">{{ $a['nama_akun'] }}</td>
                    <td class="text-muted">{{ $a['agent_name'] }}</td>
                    <td class="text-center">{{ $a['hours'] }}</td>
                    <td class="text-center">{{ $a['tpa'] }}</td>
                    <td class="text-center">{{ $a['rlv'] }}</td>
                    <td class="text-center">{{ $a['apm'] }}</td>
                    <td class="text-center">{{ $a['mst'] }}</td>
                    <td class="text-center">
                        @if($a['status_akun'] === 'Achieved')
                            <span class="badge bg-success">Achieved</span>
                        @else
                            <span class="badge bg-danger">Not Achieved</span>
                        @endif
                    </td>
                    <td class="text-end">Rp {{ number_format($a['rate_per_hour'],0,',','.') }}/jam</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($a['nominal'],0,',','.') }}</td>
                    <td class="text-center">{{ $a['jam_terlembur'] }}</td>
                    <td class="text-end">Rp {{ number_format($a['nominal_terlembur'],0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="12" class="text-center text-muted py-3">Tidak ada data akun</td></tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="9" class="text-end">Total</td>
                    <td class="text-end text-success">Rp {{ number_format($totalNominal,0,',','.') }}</td>
                    <td></td>
                    <td class="text-end text-danger">Rp {{ number_format($totalTlb,0,',','.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <form method="POST" action="{{ route('payroll.generate.confirm', $period->id) }}">
        @csrf
        <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-lightning-charge me-1"></i> Generate Payroll Sekarang
        </button>
    </form>
    <a href="{{ route('payroll.upload', $period->id) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Upload Ulang
    </a>
</div>
@endsection
