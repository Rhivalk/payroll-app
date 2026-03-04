@extends('layouts.app')

@section('title', $account ? 'Edit Akun' : 'Tambah Akun')

@section('content')
<h2 class="mb-4">{{ $account ? 'Edit Akun' : 'Tambah Akun Baru' }}</h2>

<form method="POST" action="{{ $account ? route('account.update', $account) : route('account.store') }}">
    @csrf
    @if($account) @method('PUT') @endif

    <div class="mb-3">
        <label for="account_name" class="form-label">Nama Akun <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name"
               value="{{ old('account_name', $account?->account_name) }}" required placeholder="Contoh: sadda_ananda">
        @error('account_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if($account)
    <div class="mb-3">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                   {{ old('is_active', $account->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktif (centang untuk aktif, hilangkan untuk nonaktifkan)</label>
        </div>
    </div>
    @endif

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $account ? 'Simpan' : 'Tambah' }}</button>
        <a href="{{ route('account.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
