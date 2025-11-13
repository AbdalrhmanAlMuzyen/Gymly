<?php

namespace App\Service;

use App\DTO\CreateAdminAccountDTO;
use App\DTO\LoginDTO;
use App\Repository\AuthenticationRepository;
use App\ReturnTrait;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthenticationService{

    use ReturnTrait;

    protected $authenticationRepository;

    public function __construct(AuthenticationRepository $authenticationRepository)
    {
        $this->authenticationRepository=$authenticationRepository;
    }

    public function createAdminAccount(CreateAdminAccountDTO $dto)
    {
        try{
            $admin=$this->authenticationRepository->createAdminAccount($dto);

            $admin->token=JWTAuth::fromUser($admin);

            return $this->successReturn(true,"admin account created successfully",$admin,201);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,"Failed to create admin account. Please try again later... ".$e->getMessage());
        }
    }

    public function login(LoginDTO $dto)
    {
        try{
           $admin=$this->authenticationRepository->findAdminByUserName($dto->user_name);
           
           if($admin && Hash::check($dto->password,$admin->password))
           {
                $admin->token=JWTAuth::fromUser($admin);

                return $this->successReturn(true,"login successfully",$admin,200);
           }

           return $this->errorReturn(false,"wrong username or password");
        }
        catch(\Exception $e)
        {
           return $this->errorReturn(false,$e->getMessage());
        }
    }

    public function logout()
    {
        try{
            JWTAuth::invalidate(JWTAuth::getToken());

            return $this->successReturn(true, "Logout successful", null, 200);
        }
        catch(\Exception $e)
        {
           return $this->errorReturn(false,$e->getMessage());
        }
    }




}