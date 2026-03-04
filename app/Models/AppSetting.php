<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = [
        'company_name',
        'company_address',
        'company_email',
        'company_phone',
        'logo_path',
    ];
}
