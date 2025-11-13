<?php
namespace App\Service;

use App\DTO\CreateMemberDTO;
use App\DTO\UpdateMemberProfileDTO;
use App\Repository\MemberRepository;
use App\ReturnTrait;

class MemberService{

    use ReturnTrait;

    protected $memberRepository;

    public function __construct(MemberRepository $memberRepository)
    {
        $this->memberRepository=$memberRepository;
    }

    public function createMember(CreateMemberDTO $dto)
    {
        try{
            $last_number=$this->memberRepository->getLastNumber();
            if(!$last_number)
            {
                $number=1;
            }
            else{
                $number=$last_number->number+1;
            }
            $member=$this->memberRepository->createMember($dto,$number);
            return $this->successReturn(true,"member created successfully",$member,201);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }

    public function getMembers()
    {
        try {
            $members = $this->memberRepository->getMembers();

            if ($members->isEmpty()) {
                return $this->errorReturn(false, "No members found", [], 404);
            }

            return $this->successReturn(true, "Members retrieved successfully", $members, 200);
        } 
        catch (\Exception $e) {
            return $this->errorReturn(false, "Failed to retrieve members: " . $e->getMessage(), [], 500);
        }
    }

    public function updateMemberProfile(UpdateMemberProfileDTO $dto,$member_id)
    {
        try{
            $member=$this->memberRepository->findMemberByID($member_id);

            if(!$member)
            {
                return $this->errorReturn(false,"member not found",null,404);
            }

            $data=collect([
                "first_name"=>$dto->first_name,
                "last_name"=>$dto->last_name,
                "national_number"=>$dto->national_number,
                "gender"=>$dto->gender,
                "joined_at"=>$dto->joined_at,
                "date_of_birth"=>$dto->date_of_birth
            ])->filter(function($value){
                return  !is_null($value);
            })->toArray();

            if(empty($data))
            {
                return $this->errorReturn(false,"",null,404);
            }
            $this->memberRepository->updateMemberProfile($data,$member);

            return $this->successReturn(true,"updated successfully",$member->fresh(),200);
        }   
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }






}