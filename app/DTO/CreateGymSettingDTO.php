<?php

namespace App\DTO;

class CreateGymSettingDTO{
    public int $days_per_week;  
    public float $monthly_subscription;

    public  function __construct(int $days_per_week,float $monthly_subscription)
    {
        $this->days_per_week=$days_per_week;
        $this->monthly_subscription=$monthly_subscription;
    }

    public static function fromRequest($request)
    {
        return new self(
            $request->input("days_per_week"),
            $request->input("monthly_subscription")
        );
    }
}