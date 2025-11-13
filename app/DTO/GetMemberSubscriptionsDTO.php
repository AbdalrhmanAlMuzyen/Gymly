<?php
namespace App\DTO;

class GetMemberSubscriptionsDTO{
    public int $member_id;

    public function __construct(int $member_id)
    {
        $this->member_id=$member_id;
    }

    public static function fromRequest($request){
        return new self(
            $request->input("member_id")
        );
    } 
}