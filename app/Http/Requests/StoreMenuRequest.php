<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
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
            '1' => 'nullable|integer|min:0|max:5',
            '2' => 'nullable|integer|min:0|max:5',
            '3' => 'nullable|integer|min:0|max:5',
            '4' => 'nullable|integer|min:0|max:5',
            '5' => 'nullable|integer|min:0|max:5',
            '6' => 'nullable|integer|min:0|max:5',
            '7' => 'nullable|integer|min:0|max:5',
            '8' => 'nullable|integer|min:0|max:5',
            '9' => 'nullable|integer|min:0|max:5',
            '10' => 'nullable|integer|min:0|max:5',
            '11' => 'nullable|integer|min:0|max:5',
            '12' => 'nullable|integer|min:0|max:5',
            '13' => 'nullable|integer|min:0|max:5',
            '14' => 'nullable|integer|min:0|max:5',
        ];
    }
}
