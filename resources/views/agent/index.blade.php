@extends('layouts.app')

@section('title', 'Data Agent')

@section('breadcrumb')
<span class="text-dark">Data Agent</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Data Agent</h4>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('agent.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Agent
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="font-size:.85rem;text-transform:uppercase;letter-spacing:.03em;color:#6c757d;background:#f8f9fa;">
                    <th>#</th>
                    <th>Nama Agent</th>
                    <th>No. Rekening</th>
                    <th class="text-center">Status</th>
                    @if(auth()->user()->isAdmin())
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $a)
                <tr>
                    <td class="text-muted small">{{ $a->id }}</td>
                    <td class="fw-semibold">{{ $a->name }}</td>
                    <td>{{ $a->no_rek ?? '-' }}</td>
                    <td class="text-center">
                        @if(($a->status ?? 'aktif') === 'freelance')
                            <span class="badge bg-warning text-dark px-3">Freelance</span>
                        @else
                            <span class="badge bg-success px-3">Aktif</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('agent.edit', $a) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('agent.destroy', $a) }}" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus agent {{ addslashes($a->name) }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-people d-block mb-2" style="font-size:2rem;"></i>
                        Belum ada agent.
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('agent.create') }}">Tambah agent baru</a>.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
