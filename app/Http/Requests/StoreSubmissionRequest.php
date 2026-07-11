<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Staff');
    }

    public function rules(): array
    {
        return [
            'category_id'    => ['required', 'exists:categories,id'],
            'amount'         => ['required', 'numeric', 'min:1'],
            'description'    => ['required', 'string', 'max:2000'],
            'attachment'     => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'attachments'    => ['nullable', 'array', 'max:5'],
            'attachments.*'  => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'   => 'Kategori wajib dipilih.',
            'category_id.exists'     => 'Kategori tidak valid.',
            'amount.required'        => 'Nilai pengajuan wajib diisi.',
            'amount.numeric'         => 'Nilai pengajuan harus berupa angka.',
            'amount.min'             => 'Nilai pengajuan minimal Rp 1.',
            'description.required'   => 'Deskripsi wajib diisi.',
            'attachments.max'        => 'Maksimal 5 file lampiran.',
            'attachments.*.mimes'    => 'Format lampiran harus pdf, jpg, jpeg, atau png.',
            'attachments.*.max'      => 'Ukuran tiap lampiran maksimal 5 MB.',
        ];
    }
}
