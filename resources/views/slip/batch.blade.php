<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji {{ $periodLabel }}</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11px; margin: 0; padding: 0; color: #333; }
        .slip-page { page-break-after: always; padding: 20px; box-sizing: border-box; }
        .slip-page:last-child { page-break-after: auto; }
        
        .header { position: relative; padding-bottom: 10px; margin-bottom: 10px; }
        .logo-container { position: absolute; top: 0; right: 0; width: 80px; height: 80px; }
        .logo-container img { width: 100%; height: auto; }
        .company-name { font-size: 32px; color: #5B9BD5; font-weight: bold; text-align: center; }
        .company-info { font-size: 9px; color: #666; text-align: center; margin-top: 2px; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin: 15px 0; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { border: 1px solid #333; padding: 4px 8px; }
        
        .section-header { background: #FFFF00; font-weight: bold; text-align: center; border: 1px solid #333; padding: 4px; }
        
        .data-table th, .data-table td { border: 1px solid #333; padding: 4px 6px; }
        .data-table th { background: #f0f0f0; }
        
        .bg-yellow { background: #FFF2CC; }
        .bg-blue { background: #5B9BD5; color: white; font-weight: bold; }
        .bg-red { background: #FF0000; color: white; font-weight: bold; }
        .bg-green { background: #92D050; font-weight: bold; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        .signature { margin-top: 30px; }
        .signature-table { border: none !important; }
        .signature-table td { border: none !important; text-align: center; width: 50%; vertical-align: bottom; }
        .signature-name { border-bottom: 1px solid #333; display: inline-block; min-width: 150px; margin-top: 60px; font-weight: bold; }
        
        .mb-2 { margin-bottom: 10px; }
    </style>
</head>
<body>

@foreach($payrolls as $payroll)
@php
    $payroll->load(['agent', 'period']);
    $accounts = \App\Models\PayrollAccountCalculation::with('account')
        ->where('agent_id', $payroll->agent_id)
        ->where('period_id', $payroll->period_id)
        ->get();
    $settings = \App\Models\AgentPeriodSetting::where('agent_id', $payroll->agent_id)
        ->where('period_id', $payroll->period_id)
        ->first();
    
    $acc1 = $accounts->get(0);
    $acc2 = $accounts->get(1);
@endphp
<div class="slip-page">
    <div class="header">
        <div class="logo-container">
            @if($logoSrc ?? null)
                <img src="{{ $logoSrc }}" alt="Logo">
            @endif
        </div>
        <div class="company-name">{{ $companyInfo['company_name'] }}</div>
        <div class="company-info">{{ $companyInfo['company_address'] }}</div>
        <div class="company-info">e-mail : {{ $companyInfo['company_email'] }} Telp {{ $companyInfo['company_phone'] }}</div>
    </div>

    <div class="title">Slip Gaji Agent {{ $periodLabel }}</div>
    
    <p style="font-size:10px; margin: 0 0 4px 0;"><strong>Tanggal :</strong> {{ $payDateLabel }}</p>
    <hr style="border:none; border-top:2px solid #333; margin: 4px 0 10px 0;">

    <table class="info-table mb-2">
        <tr>
            <td width="20%" class="font-bold">Nama Agent</td>
            <td width="30%">{{ $payroll->agent->name }}</td>
            <td width="20%" class="font-bold">Telat</td>
            <td width="30%">{{ $settings->telat ?? 0 }}</td>
        </tr>
        <tr>
            <td class="font-bold">Status Agent</td>
            <td>Aktif</td>
            <td class="font-bold">Off</td>
            <td>{{ $settings->off ?? 0 }}</td>
        </tr>
        <tr>
            <td class="font-bold">No. Rekening</td>
            <td>{{ $payroll->agent->no_rek ?? '-' }}</td>
            <td class="font-bold">Tanpa Keterangan</td>
            <td>{{ $settings->tanpa_keterangan ?? 0 }}</td>
        </tr>
    </table>

    <div class="section-header">Pendapatan</div>
    <table class="data-table mb-2">
        <tr>
            <th width="25%">Nama Akun 1</th>
            <td width="25%">{{ $acc1->account->account_name ?? '-' }}</td>
            <th width="25%">Nama Akun 2</th>
            <td width="25%">{{ $acc2->account->account_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jam Kerja</th>
            <td>{{ $acc1->total_hours ?? 0 }}</td>
            <th>Jam Kerja</th>
            <td>{{ $acc2->total_hours ?? 0 }}</td>
        </tr>
        <tr>
            <th>Perkalian</th>
            <td>Rp {{ number_format($acc1->rate_per_hour ?? 0, 0, ',', '.') }}</td>
            <th>Perkalian</th>
            <td>{{ $acc2 ? 'Rp ' . number_format($acc2->rate_per_hour ?? 0, 0, ',', '.') : '-' }}</td>
        </tr>
        <tr>
            <th>Nominal</th>
            <td>Rp {{ number_format($acc1->total_gaji ?? 0, 0, ',', '.') }}</td>
            <th>Nominal</th>
            <td>Rp {{ number_format($acc2->total_gaji ?? 0, 0, ',', '.') }}</td>
        </tr>
        @if($payroll->lembur_total > 0)
        <tr>
            <th colspan="2">Lemburan</th>
            <td colspan="2">Rp {{ number_format($payroll->lembur_total, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="bg-blue">
            <td colspan="2">Total Pendapatan</td>
            <td colspan="2" class="text-left font-bold">Rp {{ number_format($payroll->total_gaji_akun + $payroll->lembur_total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="section-header">Pemotongan</div>
    <table class="data-table mb-2">
        <tr>
            <th width="25%">Akun 1</th>
            <td width="25%">{{ $acc1->account->account_name ?? '-' }}</td>
            <th width="25%">Akun 2</th>
            <td width="25%">{{ $acc2->account->account_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Jam Terlembur</th>
            <td>{{ $acc1->jam_terlembur ?? 0 }}</td>
            <th>Jam Terlembur</th>
            <td>{{ $acc2->jam_terlembur ?? 0 }}</td>
        </tr>
        <tr>
            <th>Nominal Terlembur</th>
            <td>Rp {{ number_format($acc1->nominal_terlembur ?? 0, 0, ',', '.') }}</td>
            <th>Nominal Terlembur</th>
            <td>Rp {{ number_format($acc2->nominal_terlembur ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="font-bold">Koperasi</td>
            <td colspan="2">Rp {{ number_format($settings->koperasi ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="font-bold">Pinjaman Koperasi</td>
            <td colspan="2">Rp {{ number_format($payroll->pinjaman ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="font-bold">Denda</td>
            <td colspan="2">Rp {{ number_format($payroll->denda ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr class="bg-red">
            <td colspan="2">Total Pemotongan</td>
            <td colspan="2" class="text-left font-bold">Rp {{ number_format($payroll->potongan_total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <tr class="bg-green">
            <td width="50%" class="font-bold">Nominal Bersih</td>
            <td class="text-right font-bold">Rp {{ number_format($payroll->gaji_bersih, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="signature">
        <table class="signature-table">
            <tr>
                <td>
                    Tanda Terima
                    <br><br>
                    <div class="signature-name">{{ $payroll->agent->name }}</div>
                    <div style="font-size:9px;margin-top:3px;">agent</div>
                </td>
                <td>
                    Mengetahui
                    <br><br>
                    <div class="signature-name">{{ config('payroll.signature_name') }}</div>
                    <div style="font-size:9px;margin-top:3px;">manajer</div>
                </td>
            </tr>
        </table>
    </div>
</div>
@endforeach

@if($autoPrint ?? false)
<script>window.onload = function(){ setTimeout(function(){ window.print(); }, 600); };</script>
@endif
</body>
</html>
