<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ValidationRules;

class StoreProductRequest extends FormRequest
{
    use ValidationRules;

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasPermission('create product');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0.01|max:999999.99',
            'stock' => 'required|integer|min:0|max:10000',
            'description' => 'required|string|max:5000',
            'images.*' => 'required|file|mimes:jpeg,jpg,png|max:2048',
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
            'price' => (float) $this->price,
            'stock' => (int) $this->stock,
        ]);
    }
}
