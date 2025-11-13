<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "member_id"=>"required|integer|exists:members,id",
            "subscription_id"=>"required|integer|exists:subscriptions,id"
        ];
    }
}