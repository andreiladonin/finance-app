<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['bail', 'required', 'string', 'max:255'],
            'username' => [
                'bail',
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()),
            ],
            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()),
            ],
            'date_birthday' => ['bail', 'sometimes', 'required', 'date_format:Y-m-d', 'before:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Введите имя.',
            'full_name.string' => 'Введите имя текстом.',
            'full_name.max' => 'Имя не должно превышать :max символов.',
            'username.required' => 'Введите логин.',
            'username.string' => 'Введите логин текстом.',
            'username.max' => 'Логин не должен превышать :max символов.',
            'username.unique' => 'Этот логин уже занят.',
            'email.required' => 'Введите адрес электронной почты.',
            'email.string' => __('passwords.email'),
            'email.email' => __('passwords.email'),
            'email.max' => 'Адрес электронной почты не должен превышать :max символов.',
            'email.unique' => 'Этот адрес уже используется.',
            'date_birthday.required' => 'Укажите дату рождения.',
            'date_birthday.date_format' => 'Укажите корректную дату рождения.',
            'date_birthday.before' => 'Дата рождения должна быть раньше сегодняшнего дня.',
        ];
    }
}
