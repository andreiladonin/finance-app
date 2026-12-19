<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request, string $token): Response|RedirectResponse
    {
        $email = $request->query('email', '');

        if (! is_string($email) || mb_strlen($email) > 255) {
            return $this->invalidLink('');
        }

        if ($email !== '' && ! $this->hasValidToken($email, $token)) {
            return $this->invalidLink($email);
        }

        return response()->view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ])->withHeaders([
            'Referrer-Policy' => 'no-referrer',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['bail', 'required', 'email', 'max:255'],
            'password' => ['bail', 'required', 'string', 'confirmed', Rules\Password::defaults()],
        ], [
            'token.*' => __('passwords.token'),
            'email.*' => __('passwords.email'),
            'password.required' => 'Введите новый пароль.',
            'password.string' => 'Введите пароль текстом.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.min' => 'В пароле должно быть не менее :min символов.',
        ]);

        $status = Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table'))
                    ->where('user_id', $user->getAuthIdentifier())
                    ->delete();
            }

            event(new PasswordReset($user));
        });

        if ($status !== Password::PasswordReset) {
            return $this->invalidLink($credentials['email']);
        }

        return to_route('login')->with('status', __('passwords.reset'));
    }

    private function hasValidToken(string $email, string $token): bool
    {
        return Password::getTimebox()->call(static function () use ($email, $token): bool {
            $user = Password::getUser(['email' => $email]);

            return $user !== null && Password::tokenExists($user, $token);
        }, config('auth.timebox_duration', 200000));
    }

    private function invalidLink(string $email): RedirectResponse
    {
        return to_route('password.request')
            ->header('Referrer-Policy', 'no-referrer')
            ->withInput(['email' => $email])
            ->withErrors(['email' => __('passwords.token')]);
    }
}
