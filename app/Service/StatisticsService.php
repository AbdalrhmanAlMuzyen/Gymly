<?php

namespace App\Service;

use App\Repository\StatisticsRepository;
use App\ReturnTrait;

class StatisticsService{

    protected $statisticsRepository;
    use ReturnTrait;

    public function __construct(StatisticsRepository $statisticsRepository)
    {
        $this->statisticsRepository=$statisticsRepository;
    }

    public function getBasicStats()
    {
        try {
            $stats = $this->statisticsRepository->getBasicStats();

            if (!$stats) {
                return $this->errorReturn(false, "No statistics available", [], 404);
            }

            return $this->successReturn(true, "Basic statistics retrieved successfully", $stats, 200);
        }
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to retrieve statistics: " . $e->getMessage(), [], 500);
        }
    }

    public function getMonthlyNewMembers()
    {
        try {
            $newMembers = $this->statisticsRepository->getMonthlyNewMembers();

            if ($newMembers->isEmpty()) {
                return $this->errorReturn(false, "No member data found for the given period.", [], 404);
            }

            return $this->successReturn(true, "Monthly new members fetched successfully.", $newMembers, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), [], 500);
        }
    }

    public function getAverageSubscriptionDuration()
    {
        try {
            $averageDuration = $this->statisticsRepository->getAverageSubscriptionDuration();

            if (!$averageDuration) {
                return $this->errorReturn(false, "No subscription data found to calculate average duration.", null, 404);
            }

            return $this->successReturn(true, "Average subscription duration calculated successfully.", $averageDuration, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), null, 500);
        }
    }


    public function getMonthlyRevenue()
    {
        try {
            $revenues = $this->statisticsRepository->getMonthlyRevenue();

            if ($revenues->isEmpty()) {
                return $this->errorReturn(false, "No revenue data found", [], 404);
            }

            return $this->successReturn(true, "Monthly revenue retrieved successfully", $revenues, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to retrieve monthly revenue. " . $e->getMessage(), [], 500);
        }
    }

    public function getMonthlyMemberGrowth()
    {
        try {
            $growth = $this->statisticsRepository->getMonthlyMemberGrowth();

            if (!$growth) {
                return $this->errorReturn(false, "No growth data available", null, 404);
            }

            return $this->successReturn(true, "Monthly member growth calculated successfully", $growth, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), null, 500);
        }
    }

    public function getARPMPerMonth()
    {
        try {
            $arpm = $this->statisticsRepository->getARPMPerMonth();

            if ($arpm->isEmpty()) {
                return $this->errorReturn(false, "No subscription data found", [], 404);
            }

            return $this->successReturn(true, "Average revenue per member calculated successfully", $arpm, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), [], 500);
        }
    }

    public function getMembersAboutToExpire()
    {
        try {
            $members = $this->statisticsRepository->getMembersAboutToExpire();

            if ($members->isEmpty()) {
                return $this->errorReturn(false, "No members are about to expire soon.", [], 404);
            }

            return $this->successReturn(true, "Members whose subscriptions are about to expire retrieved successfully.", $members, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to retrieve members about to expire. " . $e->getMessage(), null, 500);
        }
    }

    public function getMonthWithHighestRevenue()
    {
        try {
            $month = $this->statisticsRepository->getMonthWithHighestRevenue();

            if (!$month) {
                return $this->errorReturn(false, "No subscription data found to calculate highest revenue month.", [], 404);
            }

            return $this->successReturn(true, "Month with highest revenue retrieved successfully.", $month, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to retrieve highest revenue month. " . $e->getMessage(), null, 500);
        }
    }

    public function getWeeklyMemberGrowth()
    {
        try {
            $growth = $this->statisticsRepository->getWeeklyMemberGrowth();

            if (!$growth) {
                return $this->errorReturn(false, "No member data found to calculate weekly growth.", [], 404);
            }

            return $this->successReturn(true, "Weekly member growth calculated successfully.", $growth, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to calculate weekly member growth. " . $e->getMessage(), null, 500);
        }
    }

    public function getWeeklyNewMembers()
    {
        try {
            $weeklyNewMembers = $this->statisticsRepository->getWeeklyNewMembers();

            if ($weeklyNewMembers->isEmpty()) {
                return $this->errorReturn(false, "No new members found", [], 404);
            }

            return $this->successReturn(true, "Weekly new members retrieved successfully", $weeklyNewMembers, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage());
        }
    }

    public function getMostActiveDays()
    {
        try {
            $data = $this->statisticsRepository->getMostActiveDays();
            if($data->isEmpty())
            {
                return $this->errorReturn(false, "No attendance records found", [], 404);
            }
            return $this->successReturn(true, "Most active days retrieved successfully", $data, 200);
        }
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), null, 500);
        }
    }

    public function commitmentRate()
    {
        try {
            $commitmentRate = $this->statisticsRepository->commitmentRate();

            if ($commitmentRate->isEmpty()) {
                return $this->errorReturn(false, "No attendance data found", [], 404);
            }

            return $this->successReturn(true, "Commitment rate retrieved successfully", $commitmentRate, 200);
        }   
        catch (\Exception $e) {
            return $this->errorReturn(false, $e->getMessage(), null, 500);
        }
    }


}