<?php

namespace App\DTO;

class UpdateMemberProfileDTO{
    public ?string $first_name;
    public ?string $last_name;
    public ?string $gender;
    public ?string $national_number;
    public ?string $joined_at;
    public ?string $date_of_birth;

    public function __construct(?string $first_name=null,?string $last_name=null,?string $gender=null,?string $national_number=null,?string $joined_at=null,?string $date_of_birth=null)
    {
        $this->first_name=$first_name;
        $this->last_name=$last_name;
        $this->gender=$gender;
        $this->national_number=$national_number;
        $this->joined_at=$joined_at;
        $this->date_of_birth=$date_of_birth; 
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