<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table="subscriptions";

    protected $fillable=[
        "member_id",
        "subscription_type",
        "duration_count",
        "days_per_week",
        "start",
        "end",
        "price",
        "remaining_days",
        "total_allowed_days"
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}    