<?php

namespace App\Imports;

use App\Models\Account;
use App\Models\Agent;
use App\Models\AgentAccountAssignment;
use App\Models\AgentPeriodSetting;
use App\Models\PayrollAccountCalculation;
use App\Models\PayrollResult;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\ThresholdSetting;
use Illuminate\Support\Collection;

class PayrollRecapImport implements ToCollection, WithHeadingRow
{
    protected ?ThresholdSetting $threshold;

    public function __construct(
        public int $periodId
    ) {
        $this->threshold = ThresholdSetting::where('period_id', $this->periodId)->first();
    }

    public function collection(Collection $rows): void
    {
        $periodId = $this->periodId;

        PayrollAccountCalculation::where('period_id', $periodId)->delete();
        PayrollResult::where('period_id', $periodId)->delete();

        $agentData = [];

        foreach ($rows as $row) {
            $namaAgent = $this->getValue($row, 'nama_agent');
            $namaAkun = $this->getValue($row, 'nama_akun');
            if (empty($namaAgent) || empty($namaAkun)) {
                continue;
            }

            $agent = Agent::where('name', $namaAgent)->first();
            $account = Account::where('account_name', $namaAkun)->first();

            if (!$agent || !$account) {
                continue;
            }

            $existingAssignment = AgentAccountAssignment::where('period_id', $periodId)
                ->where('account_id', $account->id)
                ->first();

            if ($existingAssignment && $existingAssignment->agent_id != $agent->id) {
                continue; // Akun sudah dipakai agent lain, skip
            }

            if (!$existingAssignment) {
                AgentAccountAssignment::create([
                    'agent_id' => $agent->id,
                    'account_id' => $account->id,
                    'period_id' => $periodId,
                ]);
            }

            // Metrics from Excel
            $jamKerja = (float) $this->getValue($row, 'jam_kerja', 0);
            $tpa = (float) $this->getValue($row, 'tpa', 0);
            $rlv = (float) $this->parsePercentage($this->getValue($row, 'rlv', 0));
            $mst = (float) $this->parsePercentage($this->getValue($row, 'mst', 0));
            $apm = (float) $this->getValue($row, 'apm', 0);

            // Calculation Logic
            $status = 'Achieved';
            $perkalian = 0;
            $nominal = 0;

            if ($this->threshold) {
                $fails = 0;
                if ($jamKerja < $this->threshold->min_hours) $fails++;
                if ($tpa < $this->threshold->min_tpa) $fails++;
                if ($rlv < $this->threshold->min_rlv) $fails++;
                if ($mst > $this->threshold->max_mst) $fails++;
                if ($apm < $this->threshold->min_apm) $fails++;

                $perkalian = $this->threshold->max_rate - ($fails * $this->threshold->penalty_per_category);
                if ($perkalian < $this->threshold->min_rate) {
                    $perkalian = $this->threshold->min_rate;
                }

                $status = ($fails == 0) ? 'Achieved' : 'Not Achieved';
                $nominal = (int) round($jamKerja * $perkalian);
            } else {
                // Fallback to Excel values if no threshold set
                $status = $this->getValue($row, 'status', 'Achieved');
                $perkalian = $this->parseRupiah($this->getValue($row, 'total_perkalian', 0));
                $nominal = $this->parseRupiah($this->getValue($row, 'nominal', 0));
            }

            $jamTerlembur = (int) $this->getValue($row, 'jam_terlembur', 0);
            $nominalTerlembur = $this->parseRupiah($this->getValue($row, 'nominal_terlembur', 0));

            PayrollAccountCalculation::create([
                'agent_id' => $agent->id,
                'account_id' => $account->id,
                'period_id' => $periodId,
                'kategori_lulus' => 0,
                'rate_per_hour' => $perkalian,
                'total_hours' => $jamKerja,
                'total_gaji' => $nominal,
                'status_akun' => $status,
                'jam_terlembur' => $jamTerlembur,
                'nominal_terlembur' => $nominalTerlembur,
                'tpa' => $tpa,
                'apm' => $apm,
                'rlv' => $rlv,
                'mst' => $mst,
            ]);

            if (!isset($agentData[$agent->id])) {
                $agentData[$agent->id] = [
                    'total_gaji_akun' => 0,
                    'lembur_total' => 0,
                    'nominal_terlembur' => 0,
                ];
            }
            $agentData[$agent->id]['total_gaji_akun'] += $nominal;
            $agentData[$agent->id]['nominal_terlembur'] += $nominalTerlembur;
        }

        foreach ($agentData as $agentId => $data) {
            $settings = AgentPeriodSetting::where('agent_id', $agentId)->where('period_id', $periodId)->first();
            $potonganTotal = $data['nominal_terlembur'] + ($settings?->koperasi ?? 0) + ($settings?->olahraga ?? 0);

            PayrollResult::create([
                'agent_id' => $agentId,
                'period_id' => $periodId,
                'total_gaji_akun' => $data['total_gaji_akun'],
                'lembur_total' => 0,
                'potongan_total' => $potonganTotal,
                'denda' => 0,
                'pinjaman' => 0,
                'gaji_bersih' => $data['total_gaji_akun'] - $potonganTotal,
                'status' => 'draft',
            ]);
        }
    }

    private function parsePercentage($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        // Handle "71.3%" or "71,3%"
        $cleaned = str_replace(['%', ','], ['', '.'], (string) $value);
        return (float) $cleaned;
    }

    private function getValue($row, string $key, $default = null)
    {
        $keys = [
            str_replace(' ', '_', strtolower($key)),
            str_replace(' ', '', strtolower($key)),
            $key,
        ];
        foreach ($keys as $k) {
            if (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') {
                return $row[$k];
            }
        }
        return $default;
    }

    private function parseRupiah($value): int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }
        $cleaned = preg_replace('/[^0-9]/', '', (string) $value);
        return (int) $cleaned;
    }
}
