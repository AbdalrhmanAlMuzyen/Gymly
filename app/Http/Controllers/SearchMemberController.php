<?php

namespace App\Http\Controllers;

use App\DTO\SearchMemberDTO;
use App\Http\Requests\SearchMemberRequest;
use App\Http\Resources\ApiResponseResource;
use App\Service\SearchMemberService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SearchMemberController extends Controller
{
    protected $searchMemberService;

    public function __construct(SearchMemberService $searchMemberService)
    {
        $this->searchMemberService=$searchMemberService;
    }

    public function searchMember(SearchMemberRequest $request)
    {
        $result=$this->searchMemberService->searchMember(SearchMemberDTO::fromRequest($request));
        return new ApiResponseResource($result["data"],$result["success"],$result["message"],$result["code"]);
    }
}
