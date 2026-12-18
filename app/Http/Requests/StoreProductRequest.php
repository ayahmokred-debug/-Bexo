<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'production_date' => 'required|date',
            'expiry_date' => 'required|date|after:production_date',

        ];
    }
    public function messages()
{
    return [
        'production_date.required' => 'تاريخ الإنتاج مطلوب.',
        'production_date.date' => 'يجب أن يكون تاريخ الإنتاج صالحًا.',
        'expiry_date.required' => 'تاريخ الانتهاء مطلوب.',
        'expiry_date.date' => 'يجب أن يكون تاريخ الانتهاء صالحًا.',
        'expiry_date.after' => 'يجب أن يكون تاريخ الانتهاء بعد تاريخ الإنتاج.',
    ];
}
}
