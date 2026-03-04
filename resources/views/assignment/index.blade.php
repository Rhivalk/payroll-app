@extends('layouts.app')

@section('title', 'Pembagian Akun')

@section('breadcrumb')
<span class="text-dark">Pembagian Akun</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3 me-2"></i>Pembagian Akun</h4>
        <small class="text-muted">Atur agent mana yang menggunakan akun mana — maks. 2 akun per agent</small>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="card border-0 shadow-sm mb-4" style="border-radius:.75rem;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-1"></i> Tambah Pembagian</h6>
        <form method="POST" action="{{ route('assignment.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Agent</label>
                    <select name="agent_id" class="form-select" required>
                        <option value="">-- Pilih Agent --</option>
                        @foreach($agents as $a)
                            <option value="{{ $a->id }}">{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Akun</label>
                    <select name="account_id" class="form-select" required>
                        <option value="">-- Pilih Akun --</option>
                        @foreach($accounts as $ac)
                            <option value="{{ $ac->id }}">{{ $ac->account_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="font-size:.85rem;text-transform:uppercase;letter-spacing:.03em;color:#6c757d;background:#f8f9fa;">
                    <th>Agent</th>
                    <th>Akun yang Ditugaskan</th>
                    @if(auth()->user()->isAdmin())
                    <th class="text-center" width="80">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $agentId => $items)
                    @foreach($items as $a)
                    <tr>
                        @if($loop->first)
                            <td rowspan="{{ $items->count() }}" class="fw-semibold align-middle">{{ $a->agent->name }}</td>
                        @endif
                        <td><span class="badge bg-light text-dark border px-3 py-2">{{ $a->account->account_name }}</span></td>
                        @if(auth()->user()->isAdmin())
                        <td class="text-center">
                            <form method="POST" action="{{ route('assignment.destroy', $a) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus pembagian ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-5">
                            <i class="bi bi-diagram-3 d-block mb-2" style="font-size:2.5rem;opacity:.3;"></i>
                            Belum ada pembagian akun.
                            @if(auth()->user()->isAdmin())
                            <div class="small mt-1">Gunakan form di atas untuk menambahkan.</div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
