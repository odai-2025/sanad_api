<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RechargeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'service_id' => 'required|integer|exists:services,id',
            'provider_id' => 'required|integer|exists:providers,id',
            'target_account' => 'required|string|max:150',
            'amount' => 'required|numeric|min:1',
        ];
    }
}