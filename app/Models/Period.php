<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = [
        'month',
        'year',
        'start_date',
        'end_date',
        'pay_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'pay_date' => 'date',
    ];

    public function payrollResults()
    {
        return $this->hasMany(PayrollResult::class);
    }

    public function threshold()
    {
        return $this->hasOne(\App\Models\ThresholdSetting::class);
    }

    public function agentPeriodSettings()
    {
        return $this->hasMany(AgentPeriodSetting::class);
    }

    public function agentAccountAssignments()
    {
        return $this->hasMany(AgentAccountAssignment::class);
    }

    public function getLabelAttribute(): string
    {
        $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return ($months[$this->month] ?? $this->month) . ' ' . $this->year;
    }
}
