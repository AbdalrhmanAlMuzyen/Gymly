<?php

namespace App\Repository;

use App\DTO\CreateGymSettingDTO;
use App\Models\GymSetting;

class GymSettingRepository{

    public function createGymSettting(CreateGymSettingDTO $dto)
    {
        return GymSetting::create([
            "days_per_week"=>$dto->days_per_week,
            "monthly_subscription"=>$dto->monthly_subscription
        ]);
    }

    public function getGymSettings()
    {
        return GymSetting::orderBy("days_per_week","ASC")->get();
    }

    public function findGymSettingByID($gym_setting_id)
    {
        return GymSetting::find($gym_setting_id);
    }
    
    public function deleteGymSetting($gymSetting)
    {
        return $gymSetting->delete();
    }
}