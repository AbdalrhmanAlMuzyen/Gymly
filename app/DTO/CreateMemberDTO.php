<?php

namespace App\DTO;

class CreateMemberDTO{
    public string $first_name;
    public string $last_name;
    public string $gender;
    public string $national_number;
    public string $joined_at;

    public function __construct(string $first_name,string $last_name,string $gender,string $national_number,string $joined_at)
    {
        $this->first_name=$first_name;
        $this->last_name=$last_name;
        $this->gender=$gender;
        $this->national_number=$national_number;
        $this->joined_at=$joined_at; 
    }

    public static function fromRequest($request)
    {
        return new self(
            $request->input("first_name"),
            $request->input("last_name"),
            $request->input("gender"),
            $request->input("national_number"),
            $request->input("joined_at"),
        );
    }
}