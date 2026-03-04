<?php

namespace App\Http\Controllers;

use App\Models\AgentPeriodSetting;
use App\Models\AppSetting;
use App\Models\PayrollAccountCalculation;
use App\Models\PayrollResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SlipController extends Controller
{
    private function buildLogoSrc(): ?string
    {
        $appSettings = AppSetting::first();
        if (!$appSettings?->logo_path) return null;
        $file = storage_path('app/public/' . $appSettings->logo_path);
        if (!file_exists($file)) return null;
        $mime = mime_content_type($file);
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file));
    }

    private function buildCompanyInfo(): array
    {
        $s = AppSetting::first();
        return [
            'company_name'    => $s?->company_name    ?? config('payroll.company_name'),
            'company_address' => $s?->company_address ?? config('payroll.company_address'),
            'company_email'   => $s?->company_email   ?? config('payroll.company_email'),
            'company_phone'   => $s?->company_phone   ?? config('payroll.company_phone'),
        ];
    }

    private function buildLabels(object $period): array
    {
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $periodLabel  = ($months[$period->month] ?? $period->month) . ' ' . $period->year;
        $payDate      = $period->pay_date;
        $payDateLabel = $payDate
            ? $payDate->format('d') . ' ' . ($months[$payDate->month] ?? $payDate->format('F')) . ' ' . $payDate->format('Y')
            : '-';
        return [$periodLabel, $payDateLabel];
    }

    public function show(PayrollResult $payroll)
    {
        $payroll->load(['agent', 'period']);

        $accounts = PayrollAccountCalculation::with('account')
            ->where('agent_id', $payroll->agent_id)
            ->where('period_id', $payroll->period_id)
            ->get();

        $settings = AgentPeriodSetting::where('agent_id', $payroll->agent_id)
            ->where('period_id', $payroll->period_id)
            ->first();

        [$periodLabel, $payDateLabel] = $this->buildLabels($payroll->period);
        $companyInfo = $this->buildCompanyInfo();

        $pdf = Pdf::loadView('slip.template', [
            'payroll'      => $payroll,
            'accounts'     => $accounts,
            'settings'     => $settings,
            'periodLabel'  => $periodLabel,
            'payDateLabel' => $payDateLabel,
            'logoSrc'      => $this->buildLogoSrc(),
            'companyInfo'  => $companyInfo,
        ]);

        return $pdf->stream('slip-' . $payroll->agent->name . '-' . $payroll->period->month . '-' . $payroll->period->year . '.pdf');
    }

    public function downloadAll(Request $request, int $periodId)
    {
        $payrolls = PayrollResult::with(['agent', 'period'])
            ->where('period_id', $periodId)
            ->get();

        if ($payrolls->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data payroll untuk periode ini.');
        }

        $period = $payrolls->first()->period;
        [$periodLabel, $payDateLabel] = $this->buildLabels($period);
        $companyInfo = $this->buildCompanyInfo();

        $pdf = Pdf::loadView('slip.batch', [
            'payrolls'     => $payrolls,
            'periodLabel'  => $periodLabel,
            'payDateLabel' => $payDateLabel,
            'logoSrc'      => $this->buildLogoSrc(),
            'companyInfo'  => $companyInfo,
        ]);

        return $pdf->download('slip-gaji-' . $period->month . '-' . $period->year . '.pdf');
    }

    public function printAll(int $periodId)
    {
        $payrolls = PayrollResult::with(['agent', 'period'])
            ->where('period_id', $periodId)
            ->get();

        if ($payrolls->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data payroll untuk periode ini.');
        }

        $period = $payrolls->first()->period;
        [$periodLabel, $payDateLabel] = $this->buildLabels($period);
        $companyInfo = $this->buildCompanyInfo();

        return view('slip.batch', [
            'payrolls'     => $payrolls,
            'periodLabel'  => $periodLabel,
            'payDateLabel' => $payDateLabel,
            'logoSrc'      => $this->buildLogoSrc(),
            'companyInfo'  => $companyInfo,
            'autoPrint'    => true,
        ]);
    }

    public function exportExcel(int $periodId)
    {
        $payrolls = PayrollResult::with(['agent', 'period'])
            ->where('period_id', $periodId)
            ->get();

        if ($payrolls->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data payroll untuk periode ini.');
        }

        $period  = $payrolls->first()->period;
        $months  = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Payroll');

        $headers = ['No', 'Nama Agent', 'No. Rekening', 'Gaji Akun', 'Lemburan', 'Koperasi', 'Denda', 'Pinjaman', 'Total Potongan', 'Gaji Bersih'];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a5f']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        foreach ($payrolls as $i => $p) {
            $row      = $i + 2;
            $settings = AgentPeriodSetting::where('agent_id', $p->agent_id)->where('period_id', $p->period_id)->first();
            $sheet->setCellValue('A' . $row, $i + 1);
            $sheet->setCellValue('B' . $row, $p->agent?->name ?? '-');
            $sheet->setCellValue('C' . $row, $p->agent?->no_rek ?? '-');
            $sheet->setCellValue('D' . $row, $p->total_gaji_akun);
            $sheet->setCellValue('E' . $row, $p->lembur_total);
            $sheet->setCellValue('F' . $row, $settings?->koperasi ?? 0);
            $sheet->setCellValue('G' . $row, $p->denda);
            $sheet->setCellValue('H' . $row, $p->pinjaman);
            $sheet->setCellValue('I' . $row, $p->potongan_total);
            $sheet->setCellValue('J' . $row, $p->gaji_bersih);
        }

        $lastRow = $payrolls->count() + 1;
        foreach (range('D', 'J') as $col) {
            $sheet->getStyle($col . '2:' . $col . $lastRow)
                  ->getNumberFormat()->setFormatCode('#,##0');
        }
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'payroll-' . ($months[$period->month] ?? $period->month) . '-' . $period->year . '.xlsx';
        $tmpFile  = tempnam(sys_get_temp_dir(), 'payroll');
        (new XlsxWriter($spreadsheet))->save($tmpFile);

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
