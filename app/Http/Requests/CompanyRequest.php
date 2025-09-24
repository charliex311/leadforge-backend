<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|string|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'address' => 'array',
            'address.street' => 'nullable|string|max:255',
            'address.house_no' => 'nullable|string|max:255',
            'address.city' => 'nullable|string|max:255',
            'address.post_code' => 'nullable|string|max:10',
            'address.country_id' => 'nullable|exists:countries,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'The company name is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.string' => 'The email must be a string.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'phone.string' => 'The phone number must be a string.',
            'phone.max' => 'The phone number may not be greater than 255 characters.',
            'website.url' => 'The website must be a valid URL.',
        ];
    }
}
