<?php

namespace App\Http\Requests\Holdings;

use Illuminate\Foundation\Http\FormRequest;

class BulkHoldingRequest extends FormRequest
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
            // Validate the array directly (not wrapped in 'holdings')
            '*' => 'required|array', // Each item should be an array
            '*.amount' => 'required|numeric|min:0',
            '*.month' => 'required|integer|min:1|max:12',
            '*.year' => 'required|integer|min:1900|max:' . (date('Y') + 10), // Allow future years
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            '*.required' => 'Each holding item is required.',
            '*.array' => 'Each holding must be an object.',
            '*.amount.required' => 'Amount is required for each holding.',
            '*.amount.numeric' => 'Amount must be a valid number.',
            '*.amount.min' => 'Amount cannot be negative.',
            '*.month.required' => 'Month is required for each holding.',
            '*.month.integer' => 'Month must be a valid integer.',
            '*.month.min' => 'Month must be between 1 and 12.',
            '*.month.max' => 'Month must be between 1 and 12.',
            '*.year.required' => 'Year is required for each holding.',
            '*.year.integer' => 'Year must be a valid integer.',
            '*.year.min' => 'Year must be 1900 or later.',
            '*.year.max' => 'Year cannot be more than 10 years in the future.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // No need to wrap the data since we're validating the array directly
    }

}
