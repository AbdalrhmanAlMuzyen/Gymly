<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Admin extends Authenticatable implements JWTSubject
{
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    protected $table="admins";

    protected $fillable=[
        "first_name",
        "last_name",
        "user_name",
        "password"
    ];

    protected $hidden=[
        "password"
    ];
}