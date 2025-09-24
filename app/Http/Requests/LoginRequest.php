<?php

namespace App\Http\Requests;

use App\Exceptions\ApiException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'username' => 'required',
            'email' => 'required|email',
            'password' => 'required'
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
