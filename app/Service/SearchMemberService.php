<?php

namespace App\Service;

use App\DTO\SearchMemberDTO;
use App\Repository\SearchMemberRepository;
use App\ReturnTrait;

class SearchMemberService{
    protected $searchMemberRepository;
    use ReturnTrait;

    public function __construct(SearchMemberRepository $searchMemberRepository)
    {
        $this->searchMemberRepository=$searchMemberRepository;
    }

    public function searchMember(SearchMemberDTO $dto)
    {
        try{
            $members=$this->searchMemberRepository->searchMember($dto->name);

            if($members->isEmpty())
            {
                return $this->errorReturn(false,"not found",[],404);
            }

            return $this->successReturn(true,"done",$members,200);
        }
        catch(\Exception $e)
        {
            return $this->errorReturn(false,$e->getMessage());
        }
    }

    

}