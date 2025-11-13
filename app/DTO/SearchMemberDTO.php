<?php

namespace App\DTO;

class SearchMemberDTO{
    public string $name;

    public function __construct(string $name)
    {
        $this->name=$name;
    }

    public static function fromRequest($request)
    {
        return new self($request->input("name"));
    }
}