<?php

namespace App\Http\Requests;

use App\Enums\AssetType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssetRequest extends FormRequest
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
        $baseRules = [
            'name' => 'string|max:255',
            'type' => ['string', Rule::enum(AssetType::class)],
            'amount' => 'numeric|min:0',
        ];

        // Different rules based on HTTP method
        if ($this->isMethod('POST')) {
            // For creating assets (store method) - all fields required
            return [
                'name' => 'required|' . $baseRules['name'],
                'type' => array_merge(['required'], $baseRules['type']),
                'amount' => 'required|' . $baseRules['amount'],
            ];
        } elseif ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // For updating assets (update method) - all fields optional
            return [
                'name' => 'sometimes|' . $baseRules['name'],
                'type' => array_merge(['sometimes'], $baseRules['type']),
                'amount' => 'sometimes|' . $baseRules['amount'],
            ];
        }

        // Default fallback (shouldn't be reached in normal usage)
        return [];
    }
    
    public function messages()
    {
        return [
            'name.required' => 'The asset name is required.',
            'name.string' => 'The asset name must be a string.',
            'name.max' => 'The asset name may not be greater than 255 characters.',
            
            'type.required' => 'The asset type is required.',
            'type.string' => 'The asset type must be a string.',
            'type.Illuminate\\Validation\\Rules\\Enum' => 'Asset type is not recognized. Ensure it is a valid option.',
            
            'amount.required' => 'The asset amount is required.',
            'amount.numeric' => 'The asset amount must be a number.',
            'amount.min' => 'The asset amount must be at least 0.',
        ];
    }
}
