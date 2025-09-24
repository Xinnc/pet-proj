<?php

namespace App\Http\Requests;

use App\Exceptions\ApiException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'photo' => 'required|mimes:jpeg,png,jpg|max:2048',
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', Password::min(3)->mixedCase()->numbers()],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        // Вызываем ваш ApiException с ошибками валидации
        throw new ApiException(
            422,
            'Validation failed',
            $validator->errors()->toArray()
        );
    }

}
