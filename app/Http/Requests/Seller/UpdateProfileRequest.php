<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('seller');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'shop_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\d\+\-\s\(\)]+$/'],
            'logo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,webp'],
            'banner' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,png,webp'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'shop_name.required' => 'Shop name is required',
            'phone.regex' => 'Phone number format is invalid',
            'logo.image' => 'Logo must be an image file',
            'logo.max' => 'Logo cannot exceed 2MB',
            'banner.image' => 'Banner must be an image file',
            'banner.max' => 'Banner cannot exceed 5MB',
        ];
    }
}
