<?php

namespace App\Http\Controllers;

use App\DTO\CreateSubscriptionDTO;
use App\DTO\DeleteSubscriptionDTO;
use App\DTO\GetMemberSubscriptionsDTO;
use App\DTO\ProcessMemberAccessDTO;
use App\Http\Requests\CreateSubscriptionRequest;
use App\Http\Requests\DeleteSubscriptionRequest;
use App\Http\Requests\GetMemberSubscriptionsRequest;
use App\Http\Requests\ProcessMemberAccessRequest;
use App\Http\Resources\ApiResponseResource;
use App\Service\SubscriptionService;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService=$subscriptionService;
    }

    public function getDaysPerWeek()
    {
        $result=$this->subscriptionService->getDaysPerWeek();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }

    public function createSubscription(CreateSubscriptionRequest $request)
    {   
        $result=$this->subscriptionService->createSubscription(CreateSubscriptionDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }

    public function getMemberSubscriptions(GetMemberSubscriptionsRequest $request)
    {
        $result=$this->subscriptionService->getMemberSubscriptions(GetMemberSubscriptionsDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }

    public function deleteSubscription(DeleteSubscriptionRequest $request)
    {
        $result=$this->subscriptionService->deleteSubscription(DeleteSubscriptionDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }
    
    public function processMemberAccess(ProcessMemberAccessRequest $request)
    {
        $result=$this->subscriptionService->processMemberAccess(ProcessMemberAccessDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }

    
    
}
