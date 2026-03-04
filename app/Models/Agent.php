<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = ['name', 'no_rek', 'status'];

    public function payrollResults()
    {
        return $this->hasMany(PayrollResult::class);
    }

    public function agentPeriodSettings()
    {
        return $this->hasMany(AgentPeriodSetting::class);
    }

    public function assignments()
    {
        return $this->hasMany(AgentAccountAssignment::class);
    }
}
