<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\DistributionType;
use Illuminate\Validation\Rule;

class AssetDistributionRequest extends FormRequest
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
        $assetId = $this->route('asset')->id;
        
        // if POST, required all
        // if PUT/PATCH, sometimes all
        $baseRules = [
            'type' => ['string', Rule::enum(DistributionType::class)],
            'rate' => ['numeric', 'min:0'], 
            'distribution_date'  => ['date', 'different:financial_end_date'],
            'financial_end_date' => ['date', 'different:distribution_date'],
        ];
        
        if ($this->isMethod('POST')) {
            return [
                'type' => array_merge(['required'], $baseRules['type']),
                'rate' => array_merge(['required'], $baseRules['rate']),
                'distribution_date' => array_merge(['required'], $baseRules['distribution_date']),
                'financial_end_date' => array_merge(['required'], $baseRules['financial_end_date']),
            ];
        } elseif ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return [
                'type' => array_merge(['sometimes'], $baseRules['type']),
                'rate' => array_merge(['sometimes'], $baseRules['rate']),
                'distribution_date' => array_merge(['sometimes'], $baseRules['distribution_date']),
                'financial_end_date' => array_merge(['sometimes'], $baseRules['financial_end_date']),
            ];
        }
        
        return [];
    }
    
    public function messages()
    {
        return [
            'distribution_date.different' => 'Distribution date must be different from financial end date.',
            'financial_end_date.different' => 'Financial end date must be different from distribution date.',
        ];
    }
}
