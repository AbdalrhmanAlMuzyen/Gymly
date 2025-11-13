<?php

namespace App\DTO;

class DeleteSubscriptionDTO{
    public int $member_id;
    public int $subscription_id;

    public function __construct(int $member_id,int $subscription_id)
    {
        $this->member_id=$member_id;
        $this->subscription_id=$subscription_id;
    }

    public static function fromRequest($request)
    {
        return new self(
            $request->input("member_id"),
            $request->input("subscription_id")
        );
    }
}