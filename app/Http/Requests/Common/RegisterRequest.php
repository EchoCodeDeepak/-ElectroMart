<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class RegisterRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        return true; // Registration is open to all
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]*$/',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|digits:10|regex:/^[0-9]{10}$/',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,seller',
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
