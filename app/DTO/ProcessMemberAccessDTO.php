<?php

namespace App\DTO;

class ProcessMemberAccessDTO{

    public int $number;

    public function __construct(int $number)
    {
        $this->number=$number;
    }

    public static function fromRequest($request)
    {
        return new self($request->input("number"));
    }
}