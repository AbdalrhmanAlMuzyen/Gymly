<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GymSetting extends Model
{
    protected $table="gym_settings";

    protected $fillable=[
        "days_per_week",
        "monthly_subscription"
    ];

    
}
