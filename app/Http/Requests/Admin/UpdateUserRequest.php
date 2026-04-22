<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class UpdateUserRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasPermission('edit user');
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? null;
        
        return [
            'name' => $this->name(),
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'phone' => $this->phone(),
            'role_id' => ['required', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'role_id.required' => 'Please select a role.',
            'role_id.exists' => 'The selected role does not exist.',
        ]);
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
