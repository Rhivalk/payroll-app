<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentAccountAssignment extends Model
{
    protected $fillable = ['agent_id', 'account_id'];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
