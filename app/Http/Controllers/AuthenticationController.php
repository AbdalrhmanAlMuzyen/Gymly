<?php

namespace App\Http\Controllers;

use App\DTO\CreateAdminAccountDTO;
use App\DTO\LoginDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAdminAccountRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\ApiResponseResource;
use App\Service\AuthenticationService;

class AuthenticationController extends Controller
{
    protected $authenticationService;

    public function __construct(AuthenticationService $authenticationService)
    {
        $this->authenticationService=$authenticationService;
    }

    public function createAdminAccount(CreateAdminAccountRequest $request)
    {
        $result=$this->authenticationService->createAdminAccount(CreateAdminAccountDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function login(LoginRequest $request)
    {
        $result=$this->authenticationService->login(LoginDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    } 

    public function logout()
    {
        $result=$this->authenticationService->logout();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);        
    }
}