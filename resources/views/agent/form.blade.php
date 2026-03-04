@extends('layouts.app')

@section('title', $agent ? 'Edit Agent' : 'Tambah Agent')

@section('content')
<h2 class="mb-4">{{ $agent ? 'Edit Agent' : 'Tambah Agent Baru' }}</h2>

<form method="POST" action="{{ $agent ? route('agent.update', $agent) : route('agent.store') }}">
    @csrf
    @if($agent) @method('PUT') @endif

    <div class="mb-3">
        <label for="name" class="form-label">Nama Agent <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
               value="{{ old('name', $agent?->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="no_rek" class="form-label">No. Rekening</label>
        <input type="text" class="form-control @error('no_rek') is-invalid @enderror" id="no_rek" name="no_rek"
               value="{{ old('no_rek', $agent?->no_rek) }}" placeholder="Contoh: 1740012151544">
        @error('no_rek')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $agent ? 'Simpan' : 'Tambah' }}</button>
        <a href="{{ route('agent.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
