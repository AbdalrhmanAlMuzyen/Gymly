<?php

namespace App\DTO;

class DeleteGymSettingDTO{
    public int $gym_setting_id;

    public function __construct(int $gym_setting_id)
    {
        $this->gym_setting_id=$gym_setting_id;
    }

    public static function fromRequest($request)
    {
        return new self($request->input("gym_setting_id"));
    } 
}