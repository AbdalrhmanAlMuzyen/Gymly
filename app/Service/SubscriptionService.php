<?php

namespace App\Service;

use App\DTO\CreateSubscriptionDTO;
use App\DTO\DeleteSubscriptionDTO;
use App\DTO\GetMemberSubscriptionsDTO;
use App\DTO\ProcessMemberAccessDTO;
use App\Repository\MemberRepository;
use App\Repository\SubscriptionRepository;
use App\ReturnTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService{

    protected $subscriptionRepository;
    protected $memberRepository;

    use ReturnTrait;

    public function __construct(SubscriptionRepository $subscriptionRepository,MemberRepository $memberRepository)
    {
        $this->subscriptionRepository=$subscriptionRepository;
        $this->memberRepository=$memberRepository;
    }

    public function getDaysPerWeek()
    {
        try{
            $dayPerWeeks=$this->subscriptionRepository->getDaysPerWeek();

            if(empty($dayPerWeeks))
            {
                return $this->errorReturn(false,"not found",[],404);
            }

            return $this->successReturn(true,"done",$dayPerWeeks);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }

    public function calculateEndDate($subscription_type,$duration_count,$start)
    {
        $start=Carbon::createFromFormat("Y-m-d",$start);
        switch($subscription_type)
        {
            case "yearly":
                $end=$start->addDays($duration_count * 356);
            break;

            default:
                $end=$start->addDays($duration_count*30);
            break;
        }
        
        return $end;
    }

    public function calculateTotalAllowedDays($subscription_type,$duration_count,$days_per_week)
    {
        switch($subscription_type)
        {
            case "yearly" :
                $totalAllowedDays=floor( ($days_per_week*365*$duration_count)/7 );                
            break;
            
            default:
                $totalAllowedDays=floor( ($days_per_week*30*$duration_count)/7 );
            break;
        }

        return $totalAllowedDays;
    }

    public function calculatePrice($subscription_type,$duration_count,$days_per_week)
    {
        $monthly_subscription=$this->subscriptionRepository->getMonthlySubscription($days_per_week);

        switch($subscription_type)
        {
            case "yearly":
                $price=$monthly_subscription[0] * 12 * $duration_count ;
            break;
            
            default :
                $price=$monthly_subscription[0] * $duration_count;
        }

        return $price;
    }

    public function createSubscription(CreateSubscriptionDTO $dto)
    {
        try{
            $member=$this->memberRepository->findMemberByID($dto->member_id);

            if($this->subscriptionRepository->hasActiveSubscription($member))
            {
                return $this->errorReturn(false, "Member already has an active subscription", null, 400);
            }

            $subscriptionData =[
                "end"=>$this->calculateEndDate($dto->subscription_type,$dto->duration_count,$dto->start),
                "total_allowed_days"=>$this->calculateTotalAllowedDays($dto->subscription_type,$dto->duration_count,$dto->days_per_week),
                "price"=>$this->calculatePrice($dto->subscription_type,$dto->duration_count,$dto->days_per_week)
            ];
            $subscription=$this->subscriptionRepository->createSubscription($dto,$subscriptionData);

            return $this->successReturn(true,"subscription create successfully",$subscription->fresh(),201);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }

    public function getMemberSubscriptions(GetMemberSubscriptionsDTO $dto)
    {
        try {
            $member = $this->memberRepository->findMemberByID($dto->member_id);

            if (!$member) {
                return $this->errorReturn(false,"Member not found.",[],404);
            }

            $subscriptions = $this->subscriptionRepository->getMemberSubscriptions($member);

            if ($subscriptions->isEmpty()) {
                return $this->errorReturn(false,"No subscriptions found for this member.",[],404);
            }

            return $this->successReturn(true,"Member subscriptions retrieved successfully.",$subscriptions,200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false,"An error occurred while retrieving member subscriptions. " . $e->getMessage(),[],500);
        }
    }

    public function deleteSubscription(DeleteSubscriptionDTO $dto)
    {
        try {
            $member = $this->memberRepository->findMemberByID($dto->member_id);

            if (!$member) {
                return $this->errorReturn(false,"Member not found.",null,404);
            }

            $subscription = $this->subscriptionRepository->findSubscription($member, $dto->subscription_id);

            if (!$subscription) {
                return $this->errorReturn(false,"Subscription not found for this member.",null,404);
            }

            $this->subscriptionRepository->deleteSubscription($subscription);

            return $this->successReturn(true,"Subscription deleted successfully.",null,200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false,"Failed to delete subscription. Please try again later. " . $e->getMessage(),null,500);
        }
    }

    public function isSubscriptionActive($end)
    {
        if(today()->greaterThan($end->startOfDay()))
        {
            return false;
        }
        return true;
    }


    public function processMemberAccess(ProcessMemberAccessDTO $dto)
    {
        try {
            $member = $this->memberRepository->findMemberByNumber($dto->number);
            if (!$member) {
                return $this->errorReturn(false, "Member not found", null, 404);
            }

            $subscription = $this->subscriptionRepository->getTheLatestMemberSubscription($member);
            if (!$subscription) {
                return $this->errorReturn(false, "No active subscription found for this member", null, 404);
            }

            if (!$this->isSubscriptionActive(Carbon::createFromFormat("Y-m-d", $subscription->end))) {
                return $this->errorReturn(false, "Member subscription has expired", null, 400);
            }

            DB::beginTransaction();
            $this->subscriptionRepository->processMemberAccess($subscription);
            $this->subscriptionRepository->createAttendance($member,$subscription->id);
            DB::commit();

            return $this->successReturn(true, "Member access processed successfully", $subscription, 200);
        } 
        catch (\Exception $e) {
            DB::rollBack();
            return $this->errorReturn(false, "An error occurred: ".$e->getMessage(), null, 500);
        }
    }


}
