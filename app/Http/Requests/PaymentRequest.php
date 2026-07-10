<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Finance');
    }

    public function rules(): array
    {
        return [
            'balance' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'balance.required' => 'Saldo wajib diisi.',
            'balance.numeric'  => 'Saldo harus berupa angka.',
            'balance.min'      => 'Saldo tidak boleh negatif.',
        ];
    }
}
