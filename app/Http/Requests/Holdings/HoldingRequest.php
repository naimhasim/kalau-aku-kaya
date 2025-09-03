<?php

namespace App\Http\Requests\Holdings;

use Illuminate\Foundation\Http\FormRequest;

class HoldingRequest extends FormRequest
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
        return [
            // 'asset_id' => 'required|integer|exists:assets,id',
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            // 'asset_id.required' => 'Asset is required.',
            // 'asset_id.exists' => 'The selected asset does not exist.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Amount cannot be negative.',
            'month.required' => 'Month is required.',
            'month.integer' => 'Month must be an integer.',
            'month.min' => 'Month must be between 1 and 12.',
            'month.max' => 'Month must be between 1 and 12.',
            'year.required' => 'Year is required.',
            'year.integer' => 'Year must be an integer.',
            'year.min' => 'Year must be 1900 or later.',
            'year.max' => 'Year cannot be more than 10 years in the future.',
        ];
    }
}
