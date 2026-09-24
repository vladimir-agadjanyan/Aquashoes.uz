<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'min:9',
                'max:30',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя.',
            'name.min' => 'Имя должно содержать минимум :min символа.',
            'name.max' => 'Имя не должно превышать :max символов.',

            'phone.required' => 'Введите номер телефона.',
            'phone.min' => 'Введите корректный номер телефона.',
            'phone.max' => 'Номер телефона не должен превышать :max символов.',

            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'email.max' => 'Email не должен превышать :max символов.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'имя',
            'phone' => 'телефон',
            'email' => 'email',
        ];
    }
}
