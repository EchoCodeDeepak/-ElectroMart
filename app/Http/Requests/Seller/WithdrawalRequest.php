<?php

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawalRequest extends FormRequest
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
            'amount' => ['required', 'numeric', 'min:100', 'max:9999999.99'],
            'bank_account_holder' => ['required', 'string', 'max:255'],
            'bank_account_number' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'bank_ifsc_code' => ['required', 'string', 'size:11', 'regex:/^[A-Z0-9]+$/'],
            'bank_name' => ['required', 'string', 'max:100'],
            'withdrawal_method' => ['required', 'in:bank_transfer,upi'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Withdrawal amount is required',
            'amount.numeric' => 'Amount must be a valid number',
            'amount.min' => 'Minimum withdrawal amount is ₹100',
            'bank_account_holder.required' => 'Account holder name is required',
            'bank_account_number.required' => 'Bank account number is required',
            'bank_account_number.regex' => 'Account number must contain only digits',
            'bank_ifsc_code.required' => 'IFSC code is required',
            'bank_ifsc_code.size' => 'IFSC code must be exactly 11 characters',
            'bank_ifsc_code.regex' => 'IFSC code must be in uppercase with no special characters',
            'bank_name.required' => 'Bank name is required',
            'withdrawal_method.required' => 'Please select a withdrawal method',
            'withdrawal_method.in' => 'Invalid withdrawal method selected',
        ];
    }
}
