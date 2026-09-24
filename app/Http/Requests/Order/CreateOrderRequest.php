<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'customer_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'customer_phone' => [
                'required',
                'string',
                'min:9',
                'max:30',
            ],

            'customer_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'delivery_method' => [
                'required',
                'in:courier,pickup',
            ],

            'delivery_address' => [
                'required_if:delivery_method,courier',
                'nullable',
                'string',
                'max:500',
            ],

            'payment_method' => [
                'required',
                'in:cash,online,qr',
            ],

            'comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Введите ваше имя.',
            'customer_name.min' => 'Имя должно содержать минимум :min символа.',
            'customer_name.max' => 'Имя не должно превышать :max символов.',

            'customer_phone.required' => 'Введите номер телефона.',
            'customer_phone.min' => 'Номер телефона указан некорректно.',
            'customer_phone.max' => 'Номер телефона указан некорректно.',

            'customer_email.email' => 'Введите корректный email.',
            'customer_email.max' => 'Email не должен превышать :max символов.',

            'delivery_method.required' => 'Выберите способ доставки.',
            'delivery_method.in' => 'Выбран некорректный способ доставки.',

            'delivery_address.required_if' => 'Введите адрес доставки.',
            'delivery_address.max' => 'Адрес не должен превышать :max символов.',

            'payment_method.required' => 'Выберите способ оплаты.',
            'payment_method.in' => 'Выбран некорректный способ оплаты.',

            'comment.max' => 'Комментарий не должен превышать :max символов.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'имя',
            'customer_phone' => 'номер телефона',
            'customer_email' => 'email',
            'delivery_method' => 'способ доставки',
            'delivery_address' => 'адрес доставки',
            'payment_method' => 'способ оплаты',
            'comment' => 'комментарий',
        ];
    }
}
