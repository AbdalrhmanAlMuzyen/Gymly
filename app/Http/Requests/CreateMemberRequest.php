<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMemberRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "first_name"=>"required|string",
            "last_name"=>"required|string",
            "gender"=>"required|string|in:male,female",
            "national_number"=>"required|string",
            "joined_at"=>"required|date_format:Y-m-d",
        ];
    }
}
