<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class CreateAdminAccountRequest extends FormRequest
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
            "user_name"=>"required|unique:admins",
            "password"=>"required|string|min:6"
        ];
    }
}
