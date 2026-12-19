<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['bail', 'required', 'email', 'max:255'],
        ], [
            'email.*' => __('passwords.email'),
        ]);

        try {
            Password::sendResetLink($credentials);
        } catch (TransportExceptionInterface $exception) {
            report($exception);
        }

        return to_route('password.request')
            ->withInput($credentials)
            ->with('status', __('passwords.sent'));
    }
}
