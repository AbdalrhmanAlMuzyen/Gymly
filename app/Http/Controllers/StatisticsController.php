<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResponseResource;
use App\Service\StatisticsService;

class StatisticsController extends Controller
{
    protected $statisticsService;

    public function __construct(StatisticsService $statisticsService)
    {
        $this->statisticsService=$statisticsService;
    }

    public function getBasicStats()
    {
        $result=$this->statisticsService->getBasicStats();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function getMonthlyNewMembers()
    {
        $result=$this->statisticsService->getMonthlyNewMembers();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function getAverageSubscriptionDuration()
    {
        $result=$this->statisticsService->getAverageSubscriptionDuration();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function getMonthlyRevenue()
    {
        $result=$this->statisticsService->getMonthlyRevenue();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);   
    }   
    
    public function getMonthlyMemberGrowth()
    {
        $result=$this->statisticsService->getMonthlyMemberGrowth();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);        
    }

    public function getARPMPerMonth()
    {
        $result=$this->statisticsService->getARPMPerMonth();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);        
    }

    public function getMembersAboutToExpire()
    {
        $result=$this->statisticsService->getMembersAboutToExpire();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);         
    }
    
    public function getMonthWithHighestRevenue()
    {
        $result=$this->statisticsService->getMonthWithHighestRevenue();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);          
    }

    public function getWeeklyMemberGrowth()
    {
        $result=$this->statisticsService->getWeeklyMemberGrowth();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);         
    }

    public function getWeeklyNewMembers()
    {
        $result=$this->statisticsService->getWeeklyNewMembers();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);         
    }

    public function getMostActiveDays()
    {
        $result=$this->statisticsService->getMostActiveDays();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);         
    }

    public function commitmentRate()
    {
        $result=$this->statisticsService->commitmentRate();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);        
    }
}
