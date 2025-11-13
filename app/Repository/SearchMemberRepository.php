<?php

namespace App\Repository;

use App\Models\Member;

class SearchMemberRepository{
    
    public function searchMember($name)
    {
        return Member::whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["{$name}%"])
            ->orderByRaw("
                (SELECT COUNT(*) FROM subscriptions WHERE subscriptions.member_id = members.id) DESC,
                first_name ASC,
                last_name ASC
            ")
            ->get();
    }


}