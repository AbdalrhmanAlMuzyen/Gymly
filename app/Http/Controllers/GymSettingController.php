<?php

namespace App\Http\Controllers;

use App\DTO\CreateGymSettingDTO;
use App\DTO\DeleteGymSettingDTO;
use App\Http\Requests\CreateGymSettingRequest;
use App\Http\Requests\DeleteGymSettingRequest;
use App\Http\Resources\ApiResponseResource;
use App\Service\GymSettingService;

class GymSettingController extends Controller
{
    protected $gymSettingService;

    public function __construct(GymSettingService $gymSettingService)
    {
        $this->gymSettingService=$gymSettingService;
    }

    public function createGymSettting(CreateGymSettingRequest $request)
    {
        $result=$this->gymSettingService->createGymSettting(CreateGymSettingDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function getGymSettings()
    {
        $result=$this->gymSettingService->getGymSettings();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function deleteGymSetting(DeleteGymSettingRequest $request)
    {
        $result=$this->gymSettingService->deleteGymSetting(DeleteGymSettingDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }
}
