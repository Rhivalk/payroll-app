<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollResult extends Model
{
    protected $fillable = [
        'agent_id',
        'period_id',
        'total_gaji_akun',
        'lembur_total',
        'potongan_total',
        'denda',
        'pinjaman',
        'gaji_bersih',
        'status',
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