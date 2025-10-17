<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna dapat mengirim request ini.
     */
    public function authorize(): bool
    {
        return true; // pastikan diaktifkan agar request berjalan
    }

    /**
     * Aturan validasi yang berlaku untuk form profil.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'            => ['nullable', 'string', 'max:255'],
            'email'           => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone_number'    => ['nullable', 'string', 'max:20'],
            'address'         => ['nullable', 'string', 'max:500'],
            'gender'          => ['nullable', Rule::in(['male', 'female'])],
            'marital_status'  => ['nullable', Rule::in(['single', 'married', 'divorced'])],
        ];
    }
}
