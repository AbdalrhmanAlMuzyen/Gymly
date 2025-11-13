<?php

namespace App\Repository;

use App\DTO\CreateMemberDTO;
use App\Models\Member;

class MemberRepository{

    public function getLastNumber()
    {
        return Member::select("number")->orderBy("number","DESC")->first();
    }

    public function createMember(CreateMemberDTO $dto,$number)
    {
        return Member::create([
            "first_name"=>$dto->first_name,
            "last_name"=>$dto->last_name,
            "national_number"=>$dto->national_number,
            "gender"=>$dto->gender,
            "joined_at"=>$dto->joined_at,
            "number"=>$number
        ]);
    }

    public function getMembers()
    {
        return Member::orderByRaw("(SELECT MAX(start) FROM subscriptions WHERE start <= CURDATE() AND end >=CURDATE() AND member_id=members.id) DESC , (SELECT COUNT(*) FROM subscriptions WHERE member_id=members.id) DESC")->get();
    }

    public function findMemberByID($member_id)
    {
        return Member::find($member_id);
    }

    public function findMemberByNumber($number)
    {
        return Member::where("number",$number)->first();
    }

    public function updateMemberProfile(array $data,$member)
    {
        return $member->update($data);
    }

    
}