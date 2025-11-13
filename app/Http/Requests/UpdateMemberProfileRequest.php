<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "first_name"=>"nullable|string",
            "last_name"=>"nullable|string",
            "gender"=>"nullable|string|in:gender,male",
            "national_number"=>"nullable|string",
            "joined_at"=>"nullable|date_format:Y-m-d"
        ];
    }
}