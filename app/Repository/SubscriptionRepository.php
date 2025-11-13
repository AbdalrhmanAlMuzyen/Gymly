<?php

namespace App\Repository;

use App\DTO\CreateSubscriptionDTO;
use App\Models\GymSetting;
use App\Models\Subscription;

class SubscriptionRepository{

    public function getMonthlySubscription($days_per_week)
    {
        return GymSetting::where("days_per_week",$days_per_week)->pluck("monthly_subscription");
    }
    
    public function getDaysPerWeek()
    {
        return GymSetting::pluck("days_per_week");
    }

    public function createSubscription(CreateSubscriptionDTO $dto,$subscriptionData)
    {
        return Subscription::create([
            "member_id"=>$dto->member_id,
            "subscription_type"=>$dto->subscription_type,
            "duration_count"=>$dto->duration_count,
            "start"=>$dto->start,
            "end"=>$subscriptionData["end"],
            "total_allowed_days"=>$subscriptionData["total_allowed_days"],
            "remaining_days"=>$subscriptionData["total_allowed_days"],
            "days_per_week"=>$dto->days_per_week,
            "price"=>$subscriptionData["price"]
        ]);
    }

    public function getMemberSubscriptions($member)
    {   
        return $member->subscriptions()->orderByRaw("start DESC")->get();
    }

    public function findSubscription($member,$subscription_id)
    {
        return $member->subscriptions()->find($subscription_id);
    }

    public function deleteSubscription($subscription)
    {
        return $subscription->delete();
    }
    
    public function getTheLatestMemberSubscription($member)
    {
        return $member->subscriptions()->orderBy("start","DESC")->first();
    }

    public function hasActiveSubscription($member)
    {
        return $member->subscriptions()->whereDate("end",">=",today())->exists();    
    }

    public function processMemberAccess($subscription)
    {
        return $subscription->update([
            "remaining_days"=>$subscription->remaining_days - 1,
        ]);
    }

    public function createAttendance($member,$subscription_id)
    {
        return $member->attendances()->create([
            "subscription_id"=>$subscription_id,
            "date"=>today()
        ]);
    }
}
            