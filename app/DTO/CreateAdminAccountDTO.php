<?php

namespace App\DTO;

class CreateAdminAccountDTO{
    public string $first_name;
    public string $last_name;
    public string $user_name;
    public string $password;

    public function __construct(string $first_name,string $last_name,string $user_name,$password)
    {
        $this->first_name=$first_name;
        $this->last_name=$last_name;
        $this->user_name=$user_name;
        $this->password=$password;
    }

    public static function fromRequest($request)
    {
        return new self(
            $request->input("first_name"),
            $request->input("last_name"),
            $request->input("user_name"),
            $request->input("password")
        );
    } 
}