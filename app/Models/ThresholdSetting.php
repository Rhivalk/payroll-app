<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThresholdSetting extends Model
{
    protected $fillable = [
        'period_id',
        'min_hours',
        'min_apm',
        'min_tpa',
        'min_rlv',
        'max_mst',
        'max_rate',
        'min_rate',
        'penalty_per_category',
    ];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}
