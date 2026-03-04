@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('breadcrumb')
<span class="text-dark">Manajemen Akun</span>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3-fill me-2"></i>Manajemen Akun</h4>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('account.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Akun
    </a>
    @endif
</div>

<div class="card border-0 shadow-sm" style="border-radius:.75rem;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="font-size:.85rem;text-transform:uppercase;letter-spacing:.03em;color:#6c757d;background:#f8f9fa;">
                    <th>#</th>
                    <th>Nama Akun</th>
                    <th class="text-center">Status</th>
                    @if(auth()->user()->isAdmin())
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $ac)
                <tr>
                    <td class="text-muted small">{{ $ac->id }}</td>
                    <td class="fw-semibold">{{ $ac->account_name }}</td>
                    <td class="text-center">
                        @if($ac->is_active)
                            <span class="badge bg-success px-3">Aktif</span>
                        @else
                            <span class="badge bg-secondary px-3">Nonaktif</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('account.edit', $ac) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('account.destroy', $ac) }}" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus akun {{ addslashes($ac->account_name) }}?');">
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
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="bi bi-diagram-3 d-block mb-2" style="font-size:2rem;"></i>
                        Belum ada akun.
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('account.create') }}">Tambah akun baru</a>.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
