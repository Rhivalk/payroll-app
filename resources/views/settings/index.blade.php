@extends('layouts.app')

@section('title', 'Koperasi & Olahraga - ' . $period->label)

@section('content')
<h2 class="mb-4">Koperasi & Olahraga — {{ $period->label }}</h2>
<p class="text-muted">Atur koperasi dan olahraga per agent untuk periode ini.</p>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('settings.store', $period) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Agent</label>
                <select name="agent_id" id="agent_select" class="form-select" required>
                    <option value="">-- Pilih Agent --</option>
                    @foreach($agents as $a)
                        @php $s = $settings[$a->id] ?? null; @endphp
                        <option value="{{ $a->id }}" data-koperasi="{{ $s?->koperasi ?? 0 }}"
                                data-olahraga="{{ $s?->olahraga ?? 0 }}"
                                data-telat="{{ $s?->telat ?? 0 }}"
                                data-off="{{ $s?->off ?? 0 }}"
                                data-tanpa="{{ $s?->tanpa_keterangan ?? 0 }}">
                            {{ $a->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Koperasi (Rp)</label>
                    <input type="number" name="koperasi" id="koperasi" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Olahraga (Rp)</label>
                    <input type="number" name="olahraga" id="olahraga" class="form-control" min="0" value="0">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Telat</label>
                    <input type="number" name="telat" id="telat" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Off</label>
                    <input type="number" name="off" id="off" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanpa Keterangan</label>
                    <input type="number" name="tanpa_keterangan" id="tanpa_keterangan" class="form-control" min="0" value="0">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<div class="mt-4">
    <h5>Data Tersimpan</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Agent</th>
                <th>Koperasi</th>
                <th>Olahraga</th>
                <th>Telat</th>
                <th>Off</th>
                <th>Tanpa Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($agents as $a)
            @php $s = $settings[$a->id] ?? null; @endphp
            <tr>
                <td>{{ $a->name }}</td>
                <td>{{ $s ? number_format($s->koperasi, 0, ',', '.') : '-' }}</td>
                <td>{{ $s ? number_format($s->olahraga, 0, ',', '.') : '-' }}</td>
                <td>{{ $s?->telat ?? '-' }}</td>
                <td>{{ $s?->off ?? '-' }}</td>
                <td>{{ $s?->tanpa_keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.getElementById('agent_select').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt.value) {
        document.getElementById('koperasi').value = opt.dataset.koperasi || 0;
        document.getElementById('olahraga').value = opt.dataset.olahraga || 0;
        document.getElementById('telat').value = opt.dataset.telat || 0;
        document.getElementById('off').value = opt.dataset.off || 0;
        document.getElementById('tanpa_keterangan').value = opt.dataset.tanpa || 0;
    }
});
</script>
@endsection
