<?php

namespace App\Service;

use App\DTO\CreateGymSettingDTO;
use App\DTO\DeleteGymSettingDTO;
use App\Repository\GymSettingRepository;
use App\ReturnTrait;

class GymSettingService{

    protected $gymSettingRepository;
    use ReturnTrait;

    public function __construct(GymSettingRepository $gymSettingRepository)
    {
        $this->gymSettingRepository=$gymSettingRepository;
    }

    public function createGymSettting(CreateGymSettingDTO $dto)
    {
        try{
            $gymSetting=$this->gymSettingRepository->createGymSettting($dto);
            
            return $this->successReturn(true,"gym setting created successfully",$gymSetting,201);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }

    public function getGymSettings()
    {
        try {
            $gymSettings = $this->gymSettingRepository->getGymSettings();

            if ($gymSettings->isEmpty()) {
                return $this->errorReturn(false,"No gym settings found.",[],404);
            }

            return $this->successReturn(true,"Gym settings retrieved successfully.",$gymSettings,200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false,"Failed to retrieve gym settings. Please try again later. " . $e->getMessage(),[],500);
        }
    }

    public function deleteGymSetting(DeleteGymSettingDTO $dto)
    {
        try {
            $gymSetting = $this->gymSettingRepository->findGymSettingByID($dto->gym_setting_id);

            if (!$gymSetting) {
                return $this->errorReturn(false,"Gym setting not found.",null,404);
            }

            $this->gymSettingRepository->deleteGymSetting($gymSetting);

            return $this->successReturn(true,"Gym setting deleted successfully.",null,200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false,"Failed to delete gym setting. Please try again later. " . $e->getMessage(),null,500);
        }
    }

    

}