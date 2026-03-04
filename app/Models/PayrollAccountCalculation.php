<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollAccountCalculation extends Model
{
    protected $fillable = [
        'agent_id',
        'account_id',
        'period_id',
        'kategori_lulus',
        'rate_per_hour',
        'total_hours',
        'total_gaji',
        'status_akun',
        'jam_terlembur',
        'nominal_terlembur',
        'tpa',
        'apm',
        'rlv',
        'mst',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}