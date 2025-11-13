<?php

namespace App\Repository;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Subscription;

class StatisticsRepository{

    public function getBasicStats()
    {
        return Member::selectRaw("
            COUNT(*) AS total_members,
            COUNT(CASE WHEN subscriptions.end >= CURDATE() THEN 1 END) AS active_subscriptions,
            COUNT(CASE WHEN subscriptions.end < CURDATE() AND subscriptions.end >= DATE_SUB(CURDATE(), INTERVAL 10 DAY) THEN 1 END) AS recently_expired,
            ROUND((COUNT(CASE WHEN members.gender='male' THEN 1 END) / NULLIF(COUNT(*),0)) * 100, 2) AS male_percentage,
            ROUND((COUNT(CASE WHEN members.gender='female' THEN 1 END) / NULLIF(COUNT(*),0)) * 100, 2) AS female_percentage,
            COUNT(CASE WHEN subscriptions.start >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) AS new_subscriptions_last_30_days
        ")->leftJoin("subscriptions","subscriptions.member_id","members.id")
        ->first();
    }

    public function getMonthlyNewMembers()
    {
        return Member::selectRaw("DATE_FORMAT(joined_at,'%Y-%m') AS month,COUNT(*) AS new_members")->groupBy("month")->get();
    }

    public function getAverageSubscriptionDuration()
    {
        return Subscription::selectRaw("ROUND(AVG(DATEDIFF(end,start)),2) AS avg_duration_days")->get();
    }

    public function getMonthlyRevenue()
    {
        return Subscription::selectRaw("
            DATE_FORMAT(start, '%Y-%m') AS month,
            ROUND( SUM(price) , 3) AS total_revenue
        ")
        ->groupBy('month')
        ->orderBy('month', 'ASC')
        ->get();
    }

    public function getMonthlyMemberGrowth()
    {
        return Member::selectRaw("
            (
                COUNT(CASE WHEN DATE_FORMAT(joined_at, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') THEN 1 END)
                -
                COUNT(CASE WHEN DATE_FORMAT(joined_at, '%Y-%m') = DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m') THEN 1 END)
            ) AS new_members_growth
        ")->first();
    }

    public function getARPMPerMonth()
    {
        return Subscription::selectRaw("
            DATE_FORMAT(start, '%Y-%m') AS month,
            ROUND(SUM(price) / NULLIF(COUNT(*), 0), 2) AS arpm
        ")
        ->groupBy('month')
        ->get();
    }

    public function getMembersAboutToExpire()
    {
        return Member::whereHas("subscriptions",function($query){
            $query->whereRaw("( DATEDIFF(subscriptions.end,CURDATE()) BETWEEN 1 AND 2 ) AND subscriptions.end >= CURDATE()");
        })->get();
    }


    public function getMonthWithHighestRevenue()
    {
        return Subscription::selectRaw("
            DATE_FORMAT(start, '%Y-%m') AS month,
            ROUND(SUM(price), 2) AS total
        ")
        ->groupBy('month')
        ->orderBy('total', 'DESC')
        ->first();
    }

    public function getWeeklyMemberGrowth()
    {
        return Member::selectRaw("
        (
            (
                COUNT(CASE WHEN joined_at >= DATE_SUB(CURDATE(),INTERVAL 7 DAY) THEN 1 END)
                -
                COUNT(CASE WHEN joined_at >= DATE_SUB(CURDATE(),INTERVAL 14 DAY) AND joined_at < DATE_SUB(CURDATE(),INTERVAL 7 DAY) THEN 1 END)
            )
            /
            NULLIF( COUNT(CASE WHEN joined_at >= DATE_SUB(CURDATE(),INTERVAL 14 DAY) AND joined_at < DATE_SUB(CURDATE(),INTERVAL 7 DAY) THEN 1 END) , 0 )
        )    
        *100 AS weekly_growth
        ")->first();
    }

    public function getWeeklyNewMembers()
    {
        return Member::selectRaw("
           YEAR(joined_at) AS year,
           WEEK(joined_at) AS week_number,
           COUNT(*) AS new_members
        ")->groupBy("year","week_number")->orderBy("year","DESC")->orderBy("week_number","ASC")->get();
    }

    public function getMostActiveDays()
    {
        return Attendance::selectRaw("YEAR(date) AS year,DAY(date) AS day,COUNT(*) AS attendance_count")->groupBy("year","day")->orderBy("attendance_count","DESC")->get();
    }

    public function commitmentRate()
    {
        return Member::selectRaw("
            members.first_name,
            members.last_name,
            (
                COUNT(attendances.id) / SUM(subscriptions.total_allowed_days)
            )
            *100 AS 
        ")
        ->groupBy("first_name","last_name")
        ->join("subscriptions","subscriptions.member_id")
        ->join("attendances","attendances.subscription_id","subscriptions.id")
        ->get();
    }

    

}   