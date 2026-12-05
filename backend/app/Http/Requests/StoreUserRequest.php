<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'username'        => 'required|string|max:255|unique:users,username',
            'email'           => 'required|string|email|max:255|unique:users,email',
            'password'        => 'required|string|min:8|confirmed', // confirmed требует наличия поля password_confirmation
            'date_birthday'   => 'required|date|before:today', // Дата рождения должна быть в прошлом
        ];
    }

        /**
     * Пользовательские сообщения об ошибках (опционально, но рекомендуется).
     */
    public function messages(): array
    {
        return [
            'name.required'           => 'Имя обязательно для заполнения.',
            'username.unique'         => 'Этот логин (username) уже занят.',
            'email.unique'            => 'Этот email уже зарегистрирован.',
            'email.email'             => 'Введите корректный email адрес.',
            'password.min'            => 'Пароль должен содержать не менее 8 символов.',
            'password.confirmed'      => 'Пароли не совпадают.',
            'date_birthday.before'    => 'Дата рождения не может быть в будущем.',
        ];
    }
}
