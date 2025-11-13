<?php
namespace App\Repository;

use App\DTO\CreateAdminAccountDTO;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthenticationRepository{

    public function createAdminAccount(CreateAdminAccountDTO $dto)
    {
        return Admin::create([
            "first_name"=>$dto->first_name,
            "last_name"=>$dto->last_name,
            "user_name"=>$dto->user_name,
            "password"=>Hash::make($dto->password)
        ]);
    }

    public function findAdminByUserName($user_name)
    {
        return Admin::where("user_name",$user_name)->first();
    }
}