<?php

namespace App\Http\Controllers;

use App\DTO\CreateMemberDTO;
use App\DTO\UpdateMemberProfileDTO;
use App\Http\Requests\CreateMemberRequest;
use App\Http\Requests\UpdateMemberProfileRequest;
use App\Http\Resources\ApiResponseResource;
use App\Service\MemberService;

class MemberController extends Controller
{
    protected $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService=$memberService;
    }

    public function createMember(CreateMemberRequest $request)
    {
        $result=$this->memberService->createMember(CreateMemberDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function getMembers()
    {
        $result=$this->memberService->getMembers();
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }

    public function updateMemberProfile(UpdateMemberProfileRequest $request,$member_id)
    {
        $result=$this->memberService->updateMemberProfile(UpdateMemberProfileDTO::fromRequest($request),$member_id);
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }




}
