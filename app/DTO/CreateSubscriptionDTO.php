<?php

namespace App\DTO;

class CreateSubscriptionDTO
{
    public int $member_id;
    public string $subscription_type;
    public int $duration_count;
    public string $start;
    public int $days_per_week;

    public function __construct(int $member_id,string $subscription_type,int $duration_count,string $start,int $days_per_week) 
    {
        $this->member_id=$member_id;
        $this->subscription_type = $subscription_type;
        $this->duration_count = $duration_count;
        $this->start = $start;
        $this->days_per_week = $days_per_week;
    }

    public static function fromRequest($request): self
    {
        return new self(
            $request->input("member_id"),
            $request->input('subscription_type'),
            $request->input('duration_count'),
            $request->input('start'),
            $request->input('days_per_week')
        );
    }
}
