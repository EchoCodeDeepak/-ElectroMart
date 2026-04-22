<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class StoreCategoryRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasPermission('create category');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]*$/',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|file|mimes:jpeg,jpg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return self::getCustomMessages();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim($this->name),
        ]);
    }
}
