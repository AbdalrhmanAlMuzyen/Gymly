<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Member extends Authenticatable implements JWTSubject
{
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
    
    protected $table="members";

    protected $fillable=[
        "first_name",
        "last_name",
        "gender",
        "national_number",
        "date_of_birth",
        "joined_at",
        "number"
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
