<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['bail', 'required', 'string', 'current_password'],
            'password' => ['bail', 'required', 'string', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'Введите текущий пароль.',
            'current_password.string' => __('auth.password'),
            'current_password.current_password' => __('auth.password'),
            'password.required' => 'Введите новый пароль.',
            'password.string' => 'Введите пароль текстом.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.min' => 'В пароле должно быть не менее :min символов.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
