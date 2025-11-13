<?php

namespace App\DTO;

class LoginDTO{
    public string $user_name;  
    public string $password;

    public function __construct(string $user_name,string $password)
    {
        $this->user_name=$user_name;
        $this->password=$password;
    }

    public static function fromRequest($request)
    {
        return new self(
            $request->input("user_name"),
            $request->input("password")
        );
    } 
}