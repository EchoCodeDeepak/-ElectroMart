<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class UpdateProfileRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        return auth()->check() && auth()->id() == $this->route('user')?->id;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]*$/',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'required|digits:10|regex:/^[0-9]{10}$/',
            'avatar' => 'nullable|file|mimes:jpeg,jpg,png|max:2048',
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
            'email' => trim($this->email),
            'phone' => preg_replace('/[^0-9]/', '', $this->phone),
        ]);
    }
}
