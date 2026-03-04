<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentPeriodSetting extends Model
{
    protected $fillable = [
        'agent_id',
        'period_id',
        'koperasi',
        'olahraga',
        'telat',
        'off',
        'tanpa_keterangan',
        'denda',
        'pinjaman',
        'lemburan',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}
