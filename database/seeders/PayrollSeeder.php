<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AccountPerformance;
use App\Models\Agent;
use App\Models\AgentAccountAssignment;
use App\Models\Period;
use App\Models\ThresholdSetting;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $agents = [
            ['name' => 'Ahmad Rizki', 'no_rek' => '1234567890'],
            ['name' => 'Budi Santoso', 'no_rek' => '0987654321'],
            ['name' => 'Citra Dewi', 'no_rek' => '1122334455'],
        ];
        foreach ($agents as $a) {
            Agent::firstOrCreate(['name' => $a['name']], $a);
        }

        $accounts = [
            ['account_name' => 'Account A', 'is_active' => true],
            ['account_name' => 'Account B', 'is_active' => true],
        ];
        foreach ($accounts as $ac) {
            Account::firstOrCreate(['account_name' => $ac['account_name']], $ac);
        }

        $now = now();
        $period = Period::firstOrCreate(
            ['month' => $now->month, 'year' => $now->year],
            [
                'start_date' => $now->copy()->startOfMonth(),
                'end_date' => $now->copy()->endOfMonth(),
                'pay_date' => $now->copy()->endOfMonth()->addDays(5),
                'status' => 'draft',
            ]
        );

        ThresholdSetting::firstOrCreate(
            ['period_id' => $period->id],
            [
                'min_hours' => 100,
                'min_apm' => 80,
                'min_tpa' => 85,
                'min_rlv' => 90,
                'max_mst' => 5,
                'max_rate' => 8000,
                'min_rate' => 3000,
                'penalty_per_category' => 1000,
            ]
        );

        $agentIds = Agent::pluck('id')->toArray();
        $accountIds = Account::pluck('id')->toArray();

        // Satu akun hanya bisa dipakai 1 agent per periode.
        foreach ($accountIds as $i => $acId) {
            $aid = $agentIds[$i] ?? $agentIds[0];
            AgentAccountAssignment::firstOrCreate(
                ['account_id' => $acId, 'period_id' => $period->id],
                ['agent_id' => $aid]
            );
        }

        foreach ($accountIds as $acId) {
            AccountPerformance::firstOrCreate(
                ['account_id' => $acId, 'period_id' => $period->id],
                [
                    'total_hours' => 120,
                    'apm' => 85,
                    'tpa' => 88,
                    'rlv' => 92,
                    'mst' => 3,
                ]
            );
        }
    }
}
