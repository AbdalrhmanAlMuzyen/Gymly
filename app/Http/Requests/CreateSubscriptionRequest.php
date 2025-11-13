<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "member_id"=>"required|integer|exists:members,id",
            "subscription_type"=>"required|string",
            "duration_count"=>"required|integer|min:1",
            "start"=>"required|date_format:Y-m-d",
            "days_per_week"=>"required|in:1,2,3,4,5,6,7",
        ];
    }
}