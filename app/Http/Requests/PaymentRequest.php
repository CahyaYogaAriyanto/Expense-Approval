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
            // Tidak ada validasi input karena proses otomatis berdasarkan budget
        ];
    }

    public function messages(): array
    {
        return [];
    }
}
