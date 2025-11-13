<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateGymSettingRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "days_per_week"=>"required|integer|min:1|unique:gym_settings",
            "monthly_subscription"=>"required|numeric|min:1"
        ];
    }
}
