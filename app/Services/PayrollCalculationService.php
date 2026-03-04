<?php

namespace App\Services;

use App\Models\AccountPerformance;
use App\Models\AgentPeriodSetting;
use App\Models\ThresholdSetting;
use App\Models\AgentAccountAssignment;
use App\Models\PayrollAccountCalculation;
use App\Models\PayrollResult;
use App\Models\Period;

class PayrollCalculationService
{
    public function processPeriod($periodId)
    {
        $period = Period::findOrFail($periodId);

        if ($period->status === 'closed') {
            throw new \Exception("Period sudah ditutup. Tidak bisa diproses ulang.");
        }

        PayrollAccountCalculation::where('period_id', $periodId)->delete();
        PayrollResult::where('period_id', $periodId)->delete();

        $threshold = ThresholdSetting::where('period_id', $periodId)->first();

        if (!$threshold) {
            throw new \Exception("Threshold tidak ditemukan untuk periode ini.");
        }

        $assignments = AgentAccountAssignment::where('period_id', $periodId)->get();

        foreach ($assignments as $assignment) {

            $performance = AccountPerformance::where('account_id', $assignment->account_id)
                ->where('period_id', $periodId)
                ->first();

            if (!$performance) continue;

            $kategoriLulus = 0;

            if ($performance->total_hours >= $threshold->min_hours) $kategoriLulus++;
            if ($performance->apm >= $threshold->min_apm) $kategoriLulus++;
            if ($performance->tpa >= $threshold->min_tpa) $kategoriLulus++;
            if ($performance->rlv >= $threshold->min_rlv) $kategoriLulus++;
            if ($performance->mst <= $threshold->max_mst) $kategoriLulus++;

            $rate = $threshold->max_rate - ((5 - $kategoriLulus) * $threshold->penalty_per_category);

            if ($rate < $threshold->min_rate) {
                $rate = $threshold->min_rate;
            }

            $totalGaji = $performance->total_hours * $rate;

            PayrollAccountCalculation::create([
                'agent_id' => $assignment->agent_id,
                'account_id' => $assignment->account_id,
                'period_id' => $periodId,
                'kategori_lulus' => $kategoriLulus,
                'rate_per_hour' => $rate,
                'total_hours' => $performance->total_hours,
                'total_gaji' => $totalGaji,
                'tpa' => $performance->tpa,
                'apm' => $performance->apm,
                'rlv' => $performance->rlv,
                'mst' => $performance->mst,
                'status_akun' => ($kategoriLulus == 5) ? 'Achieved' : 'Not Achieved',
            ]);
        }

        $this->calculateFinalPayroll($periodId);

        $period->status = 'processed';
        $period->save();
    }

    private function calculateFinalPayroll($periodId)
    {
        $agents = PayrollAccountCalculation::where('period_id', $periodId)
            ->select('agent_id')
            ->distinct()
            ->get();

        foreach ($agents as $agent) {

            $totalGajiAkun = PayrollAccountCalculation::where('period_id', $periodId)
                ->where('agent_id', $agent->agent_id)
                ->sum('total_gaji');

            $nominalTerlembur = PayrollAccountCalculation::where('period_id', $periodId)
                ->where('agent_id', $agent->agent_id)
                ->sum('nominal_terlembur');

            $settings = AgentPeriodSetting::where('agent_id', $agent->agent_id)->where('period_id', $periodId)->first();
            $potonganTotal = $nominalTerlembur + ($settings?->koperasi ?? 0) + ($settings?->olahraga ?? 0);

            PayrollResult::create([
                'agent_id' => $agent->agent_id,
                'period_id' => $periodId,
                'total_gaji_akun' => $totalGajiAkun,
                'lembur_total' => 0,
                'potongan_total' => $potonganTotal,
                'denda' => 0,
                'pinjaman' => 0,
                'gaji_bersih' => $totalGajiAkun - $potonganTotal,
                'status' => 'draft',
            ]);
        }
    }
}