<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ];
    }

    public function attribute()
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'password' => 'Kata Sandi',
        ];

    }

    public function massages()
    {
        return [
          'required' => 'attribute harus diisi',
          'string' => 'atrribute harus berupa string',
          'max' => 'attribute maksimal:max karakter',
          'min' => 'atrribute minimal:min karakter',
          'unique' => 'attribute sudah ada',
          'email' => 'atrribute harus berupa email',
        ];
    }
}
