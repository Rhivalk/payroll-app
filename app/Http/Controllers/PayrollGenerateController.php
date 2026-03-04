<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\AgentAccountAssignment;
use App\Models\AgentPeriodSetting;
use App\Models\PayrollAccountCalculation;
use App\Models\PayrollResult;
use App\Models\Period;
use App\Models\ThresholdSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PayrollGenerateController extends Controller
{
    public function showLanding()
    {
        $periods     = Period::orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $threshold   = ThresholdSetting::whereNull('period_id')->first();
        $assignments = AgentAccountAssignment::with(['agent', 'account'])->get();

        return view('payroll.generate-landing', compact('periods', 'threshold', 'assignments'));
    }

    public function selectPeriod(Request $request)
    {
        if ($request->period_type === 'new') {
            $request->validate([
                'period_month' => 'required|integer|min:1|max:12',
                'period_year'  => 'required|integer|min:2020|max:2099',
            ]);
            $month  = (int) $request->period_month;
            $year   = (int) $request->period_year;
            $period = Period::firstOrCreate(
                ['month' => $month, 'year' => $year],
                [
                    'start_date' => Carbon::create($year, $month, 1)->startOfMonth(),
                    'end_date'   => Carbon::create($year, $month, 1)->endOfMonth(),
                    'pay_date'   => Carbon::create($year, $month, 1)->addMonth()->setDay(20),
                    'status'     => 'draft',
                ]
            );
        } else {
            $request->validate(['period_id' => 'required|exists:periods,id']);
            $period = Period::findOrFail($request->period_id);
        }

        // Copy global threshold to period if not already set
        if (!ThresholdSetting::where('period_id', $period->id)->exists()) {
            $global = ThresholdSetting::whereNull('period_id')->first();
            if ($global) {
                ThresholdSetting::create([
                    'period_id'            => $period->id,
                    'min_hours'            => $global->min_hours,
                    'min_apm'              => $global->min_apm,
                    'min_tpa'              => $global->min_tpa,
                    'min_rlv'              => $global->min_rlv,
                    'max_mst'              => $global->max_mst,
                    'max_rate'             => $global->max_rate,
                    'min_rate'             => $global->min_rate,
                    'penalty_per_category' => $global->penalty_per_category,
                ]);
            }
        }

        return redirect()->route('payroll.upload', $period->id);
    }

    public function index(Period $period)
    {
        $threshold   = ThresholdSetting::where('period_id', $period->id)->first();
        $assignments = AgentAccountAssignment::with(['agent', 'account'])->get();

        return view('payroll.generate', compact('period', 'threshold', 'assignments'));
    }

    public function upload(Request $request, Period $period)
    {
        if ($period->status === 'closed') {
            return back()->with('error', 'Periode sudah ditutup.');
        }

        $request->validate([
            'file_agent' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'file_akun'  => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file_agent.required' => 'File Data Agent wajib diupload.',
            'file_akun.required'  => 'File Data Akun wajib diupload.',
        ]);

        // --- Parse Data Agent ---
        $agentRows  = $this->parseExcel($request->file('file_agent'));
        $akunRows   = $this->parseExcel($request->file('file_akun'));

        // Validate agents
        $agentErrors = [];
        $agentParsed = [];
        foreach ($agentRows as $row) {
            $namaAgent = $this->str($row, 'nama_agent');
            if (!$namaAgent) continue;
            $agent = Agent::where('name', $namaAgent)->first();
            if (!$agent) {
                $agentErrors[] = "Agent tidak ditemukan: \"{$namaAgent}\"";
                continue;
            }
            $agentParsed[$agent->id] = [
                'nama'             => $agent->name,
                'telat'            => (int) $this->val($row, 'telat', 0),
                'off'              => (int) $this->val($row, 'off', 0),
                'tanpa_keterangan' => (int) $this->val($row, 'tanpa_keterangan', 0),
                'koperasi'         => $this->rupiah($this->val($row, 'koperasi', 0)),
                'pinjaman'         => $this->rupiah($this->val($row, 'pinjaman', 0)),
                'olahraga'         => $this->rupiah($this->val($row, 'olahraga', 0)),
                'denda'            => $this->rupiah($this->val($row, 'denda', 0)),
                'lemburan'         => $this->rupiah($this->val($row, 'lemburan', 0)),
            ];
        }

        // Validate accounts and match with assignments
        $akunErrors = [];
        $akunParsed = [];
        $threshold  = ThresholdSetting::where('period_id', $period->id)->first();

        foreach ($akunRows as $row) {
            $namaAkun = $this->str($row, 'nama_akun');
            if (!$namaAkun) continue;

            $account = Account::where('account_name', $namaAkun)->first();
            if (!$account) {
                $akunErrors[] = "Akun tidak ditemukan: \"{$namaAkun}\"";
                continue;
            }

            $assignment = AgentAccountAssignment::with('agent')
                ->where('account_id', $account->id)
                ->first();

            if (!$assignment) {
                $akunErrors[] = "Akun \"{$namaAkun}\" belum ada di Pembagian Akun. Atur dulu di menu Pembagian Akun.";
                continue;
            }

            $hours = (float) $this->val($row, 'hours', 0);
            $tpa   = (float) $this->val($row, 'tpa', 0);
            $rlv   = (float) $this->pct($this->val($row, 'rlv', 0));
            $apm   = (float) $this->val($row, 'apm', 0);
            $mst   = (float) $this->pct($this->val($row, 'mst', 0));
            $jamTerlembur     = (int)   $this->val($row, 'jam_terlembur', 0);
            $nominalTerlembur = $this->rupiah($this->val($row, 'nominal_terlembur', 0));

            // Compute rate using threshold
            $fails       = 0;
            $statusAkun  = 'Achieved';
            $rate        = 0;
            $nominal     = 0;

            if ($threshold) {
                if ($hours < $threshold->min_hours)  $fails++;
                if ($tpa   < $threshold->min_tpa)    $fails++;
                if ($rlv   < $threshold->min_rlv)    $fails++;
                if ($mst   > $threshold->max_mst)    $fails++;
                if ($apm   < $threshold->min_apm)    $fails++;

                $rate = $threshold->max_rate - ($fails * $threshold->penalty_per_category);
                if ($rate < $threshold->min_rate) $rate = $threshold->min_rate;

                $statusAkun = ($fails === 0) ? 'Achieved' : 'Not Achieved';
                $nominal    = (int) round($hours * $rate);
            }

            $akunParsed[] = [
                'account_id'       => $account->id,
                'agent_id'         => $assignment->agent_id,
                'agent_name'       => $assignment->agent->name,
                'nama_akun'        => $namaAkun,
                'hours'            => $hours,
                'tpa'              => $tpa,
                'rlv'              => $rlv,
                'apm'              => $apm,
                'mst'              => $mst,
                'status_akun'      => $statusAkun,
                'rate_per_hour'    => $rate,
                'nominal'          => $nominal,
                'jam_terlembur'    => $jamTerlembur,
                'nominal_terlembur'=> $nominalTerlembur,
                'kategori_lulus'   => 5 - $fails,
            ];
        }

        $allErrors = array_merge($agentErrors, $akunErrors);
        if (!empty($allErrors)) {
            return back()
                ->with('validation_errors', $allErrors)
                ->with('error', 'Ada data yang tidak valid. Periksa kembali file Excel Anda.');
        }

        // Store preview in session
        session([
            "generate_preview_{$period->id}" => [
                'agent_data' => $agentParsed,
                'akun_data'  => $akunParsed,
            ]
        ]);

        return redirect()->route('payroll.generate.preview', $period->id)
            ->with('success', 'Kedua file berhasil diproses. Periksa preview sebelum generate.');
    }

    public function preview(Period $period)
    {
        $preview = session("generate_preview_{$period->id}");

        if (!$preview) {
            return redirect()->route('payroll.upload', $period->id)
                ->with('error', 'Tidak ada data preview. Silakan upload file terlebih dahulu.');
        }

        $threshold = ThresholdSetting::where('period_id', $period->id)->first();

        return view('payroll.preview', compact('period', 'preview', 'threshold'));
    }

    public function generate(Request $request, Period $period)
    {
        if ($period->status === 'closed') {
            return back()->with('error', 'Periode sudah ditutup.');
        }

        $preview = session("generate_preview_{$period->id}");

        if (!$preview) {
            return redirect()->route('payroll.upload', $period->id)
                ->with('error', 'Session preview habis. Silakan upload ulang.');
        }

        $agentData = $preview['agent_data'];
        $akunData  = $preview['akun_data'];

        // Clear old payroll data for this period
        PayrollAccountCalculation::where('period_id', $period->id)->delete();
        PayrollResult::where('period_id', $period->id)->delete();

        // Save agent settings (telat, off, dll)
        foreach ($agentData as $agentId => $data) {
            AgentPeriodSetting::updateOrCreate(
                ['agent_id' => $agentId, 'period_id' => $period->id],
                [
                    'telat'            => $data['telat'],
                    'off'              => $data['off'],
                    'tanpa_keterangan' => $data['tanpa_keterangan'],
                    'koperasi'         => $data['koperasi'],
                    'olahraga'         => $data['olahraga'],
                    'denda'            => $data['denda'],
                    'pinjaman'         => $data['pinjaman'],
                    'lemburan'         => $data['lemburan'],
                ]
            );
        }

        // Save account calculations
        foreach ($akunData as $calc) {
            PayrollAccountCalculation::create([
                'agent_id'         => $calc['agent_id'],
                'account_id'       => $calc['account_id'],
                'period_id'        => $period->id,
                'kategori_lulus'   => $calc['kategori_lulus'],
                'rate_per_hour'    => $calc['rate_per_hour'],
                'total_hours'      => $calc['hours'],
                'total_gaji'       => $calc['nominal'],
                'status_akun'      => $calc['status_akun'],
                'tpa'              => $calc['tpa'],
                'apm'              => $calc['apm'],
                'rlv'              => $calc['rlv'],
                'mst'              => $calc['mst'],
                'jam_terlembur'    => $calc['jam_terlembur'],
                'nominal_terlembur'=> $calc['nominal_terlembur'],
            ]);
        }

        // Build final payroll per agent
        $agentResults = [];
        foreach ($akunData as $calc) {
            $id = $calc['agent_id'];
            if (!isset($agentResults[$id])) {
                $agentResults[$id] = ['total_gaji' => 0, 'nominal_terlembur' => 0];
            }
            $agentResults[$id]['total_gaji']         += $calc['nominal'];
            $agentResults[$id]['nominal_terlembur']  += $calc['nominal_terlembur'];
        }

        foreach ($agentResults as $agentId => $result) {
            $settings      = AgentPeriodSetting::where('agent_id', $agentId)->where('period_id', $period->id)->first();
            $lemburanTotal = $settings?->lemburan ?? 0;
            $potonganTotal = $result['nominal_terlembur']
                + ($settings?->koperasi  ?? 0)
                + ($settings?->olahraga  ?? 0)
                + ($settings?->denda     ?? 0)
                + ($settings?->pinjaman  ?? 0);

            PayrollResult::create([
                'agent_id'        => $agentId,
                'period_id'       => $period->id,
                'total_gaji_akun' => $result['total_gaji'],
                'lembur_total'    => $lemburanTotal,
                'potongan_total'  => $potonganTotal,
                'denda'           => $settings?->denda    ?? 0,
                'pinjaman'        => $settings?->pinjaman ?? 0,
                'gaji_bersih'     => $result['total_gaji'] + $lemburanTotal - $potonganTotal,
                'status'          => 'draft',
            ]);
        }

        // Update agent status (freelance detection)
        Agent::whereDoesntHave('assignments', function ($q) use ($period) {
            $q->where('period_id', $period->id);
        })->update(['status' => 'freelance']);

        Agent::whereHas('assignments', function ($q) use ($period) {
            $q->where('period_id', $period->id);
        })->update(['status' => 'aktif']);

        $period->status = 'processed';
        $period->save();

        // Clear session preview
        session()->forget("generate_preview_{$period->id}");

        return redirect()->route('period.dashboard', $period->id)
            ->with('success', 'Payroll berhasil digenerate dari 2 file Excel.');
    }

    // --- Helpers ---

    private function parseExcel($file): Collection
    {
        return Excel::toCollection(
            new class implements WithHeadingRow {},
            $file
        )->first() ?? collect();
    }

    public function downloadTemplate(string $type)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        if ($type === 'agent') {
            $headers  = ['Nama Agent', 'Telat', 'Off', 'Tanpa Keterangan', 'Koperasi', 'Pinjaman', 'Olahraga', 'Denda', 'Lemburan'];
            $example  = ['Budi Santoso', 2, 0, 1, 50000, 0, 10000, 0, 200000];
            $filename = 'template_data_agent.xlsx';
            $sheet->setTitle('Data Agent');
        } else {
            $headers  = ['Nama Akun', 'Hours', 'TPA', 'RLV', 'APM', 'MST', 'Jam Terlembur', 'Nominal Terlembur'];
            $example  = ['Account A', 120, 88, 92, 85, 3, 5, 75000];
            $filename = 'template_data_akun.xlsx';
            $sheet->setTitle('Data Akun');
        }

        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a5f']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }
        foreach ($example as $i => $val) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '2', $val);
            $sheet->getStyle($col . '2')->getFont()->setItalic(true);
            $sheet->getStyle($col . '2')->getFont()->getColor()->setRGB('888888');
        }
        foreach (range('A', chr(64 + count($headers))) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'tpl');
        (new XlsxWriter($spreadsheet))->save($tmpFile);

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function resetPayroll(Period $period)
    {
        PayrollResult::where('period_id', $period->id)->delete();
        PayrollAccountCalculation::where('period_id', $period->id)->delete();
        AgentPeriodSetting::where('period_id', $period->id)->delete();
        $period->update(['status' => 'draft']);

        return redirect()->route('payroll.upload', $period->id)
            ->with('success', 'Data payroll direset. Silakan upload ulang.');
    }

    private function str($row, string $key): ?string
    {
        foreach ([$key, str_replace('_', ' ', $key), strtolower($key)] as $k) {
            if (isset($row[$k]) && $row[$k] !== null && trim((string)$row[$k]) !== '') {
                return trim((string)$row[$k]);
            }
        }
        return null;
    }

    private function val($row, string $key, $default = 0)
    {
        foreach ([$key, str_replace('_', ' ', $key), strtolower($key)] as $k) {
            if (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') {
                return $row[$k];
            }
        }
        return $default;
    }

    private function rupiah($value): int
    {
        if (is_numeric($value)) return (int) $value;
        return (int) preg_replace('/[^0-9]/', '', (string) $value);
    }

    private function pct($value): float
    {
        if (is_numeric($value)) return (float) $value;
        return (float) str_replace(['%', ','], ['', '.'], (string) $value);
    }
}
