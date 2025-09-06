<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                'name' => 'sometimes|string|max:255',
                'principal_value' => 'sometimes|numeric|min:0',
                'dividend_value' => 'sometimes|numeric|min:0',
                'investment_value' => 'sometimes|numeric|min:0',
                'currency' => 'sometimes|string|min:3|max:5',
                'asset_id' => 'sometimes|exists:assets,id',
            ];
        }
        
        return [
            'name' => 'required|string|max:255',
            'principal_value' => 'sometimes|numeric|min:0',
            'dividend_value' => 'sometimes|numeric|min:0',
            'investment_value' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|string|min:3|max:5',
            'asset_id' => 'required|exists:assets,id',
        ];
    }
}
