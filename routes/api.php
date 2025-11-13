<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\GymSettingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SearchMemberController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

//Auth
Route::post("/create/admin/account",[AuthenticationController::class,"createAdminAccount"]);
Route::post("/login",[AuthenticationController::class,"login"]);


Route::middleware("JWTAuthenticationMiddleware")->group(function(){

    Route::post("/logout",[AuthenticationController::class,"logout"]);

    //member
    Route::post("/create/member",[MemberController::class,"createMember"]);
    Route::get("/get/members",[MemberController::class,"getMembers"]);
    Route::get("/update/member/profile",[MemberController::class,"updateMemberProfile"]);


    //search
    Route::get("/search/member",[SearchMemberController::class,"searchMember"]);

    //gym setting
    Route::post("/create/gym/setting",[GymSettingController::class,"createGymSettting"]);
    Route::get("/get/gym/settings",[GymSettingController::class,"getGymSettings"]);
    Route::post("/delete/gym/setting",[GymSettingController::class,"deleteGymSetting"]);

    //subscription
    Route::get("/get/days/per/week",[SubscriptionController::class,"getDaysPerWeek"]);
    Route::post("/create/subscription",[SubscriptionController::class,"createSubscription"]);
    Route::post("/get/member/subscriptions",[SubscriptionController::class,"getMemberSubscriptions"]);
    Route::post("/delete/subscription",[SubscriptionController::class,"deleteSubscription"]);
    Route::post("/process/member/access",[SubscriptionController::class,"processMemberAccess"]);


    //statistics
    Route::get("/get/basic/stats",[StatisticsController::class,"getBasicStats"]);
    Route::get("/get/monthly/new/members",[StatisticsController::class,"getMonthlyNewMembers"]);
    Route::get("/get/average/subscription/duration",[StatisticsController::class,"getAverageSubscriptionDuration"]);
    Route::get("/get/monthly/revenue",[StatisticsController::class,"getMonthlyRevenue"]);
    Route::get("/get/monthly/member/growth",[StatisticsController::class,"getMonthlyMemberGrowth"]);
    Route::get("/get/ARPM/per/month",[StatisticsController::class,"getARPMPerMonth"]);
    Route::get("/get/members/about/to/expire",[StatisticsController::class,"getMembersAboutToExpire"]);
    Route::get("/get/month/with/highest/revenue",[StatisticsController::class,"getMonthWithHighestRevenue"]);
    Route::get("/get/weekly/member/growth",[StatisticsController::class,"getWeeklyMemberGrowth"]);
    Route::get("/get/weekly/new/members",[StatisticsController::class,"getWeeklyNewMembers"]);
    Route::get("/get/most/active/days",[StatisticsController::class,"getMostActiveDays"]);
    Route::get("/commitment/rate",[StatisticsController::class,"commitmentRate"]);
});


