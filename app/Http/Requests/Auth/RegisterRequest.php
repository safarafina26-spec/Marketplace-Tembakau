<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'business_name' => ['nullable', 'string', 'max:180'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,email'],
            'phone' => [
                'required',
                'string',
                'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/',
                'unique:users,phone',
            ],
            'role' => ['required', Rule::in(array_keys(User::PUBLIC_ROLES))],
            'kecamatan' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Nomor telepon/WhatsApp harus menggunakan format nomor Indonesia yang valid (contoh: 081234567890).',
            'role.in' => 'Jenis akun harus dipilih antara Petani, Pengepul, Pedagang, atau Gudang Tembakau.',
        ];
    }
}
