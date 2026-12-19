<?php

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportException;

test('reset password link screen can be rendered', function (): void {
    $response = $this->get('/forgot-password');

    $response->assertOk()->assertSee(route('password.email'))->assertSee('name="email"', false);
});

test('reset password link can be requested', function (): void {
    config(['app.url' => 'https://finance.example']);
    Notification::fake();
    $user = User::factory()->create();

    $response = $this->post('/forgot-password', ['email' => $user->email]);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', __('passwords.sent'));
    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification, array $channels) use ($user): bool {
        $message = $notification->toMail($user);
        expect($channels)->toContain('mail');
        expect($message->subject)->toContain('пароля');
        expect($message->actionText)->toContain('пароль');
        expect($message->actionUrl)->toBe('https://finance.example'.route('password.reset', [
            'token' => $notification->token,
            'email' => $user->email,
        ], absolute: false));

        return true;
    });
});

test('an unknown email gets the same reset confirmation without a notification', function (): void {
    Notification::fake();

    $response = $this->post('/forgot-password', ['email' => 'unknown@example.com']);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', __('passwords.sent'));
    Notification::assertNothingSent();
});

test('an immediate repeat request keeps the same confirmation and sends just one email', function (): void {
    Notification::fake();
    $this->freezeTime();
    $user = User::factory()->create();
    $this->post('/forgot-password', ['email' => $user->email]);

    $response = $this->post('/forgot-password', ['email' => $user->email]);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', __('passwords.sent'));
    Notification::assertSentToOnce($user, ResetPassword::class);
});

test('a malformed email cannot request a reset link', function (): void {
    Notification::fake();

    $response = $this->post('/forgot-password', ['email' => 'invalid']);

    $response->assertSessionHasErrors(['email' => __('passwords.email')]);
    Notification::assertNothingSent();
});

test('a mail transport failure is reported without revealing the account', function (): void {
    Exceptions::fake();
    Password::expects('sendResetLink')->andThrow(new TransportException('Mail unavailable'));

    $response = $this->post('/forgot-password', ['email' => 'user@example.com']);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', __('passwords.sent'));
    Exceptions::assertReported(TransportException::class);
});

test('reset link requests and password submissions have separate limits', function (): void {
    $this->freezeTime();
    foreach (['/forgot-password', '/reset-password'] as $endpoint) {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post($endpoint)->assertRedirect();
        }

        $this->post($endpoint)->assertTooManyRequests();
    }
});

test('reset password screen can be rendered', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        $response = $this->get($notification->toMail($user)->actionUrl);

        $response->assertOk()
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertSee(route('password.store'))
            ->assertSee($user->email)
            ->assertSee($notification->token);

        return true;
    });
});

test('opening an expired link offers a new one before asking for a password', function (): void {
    $user = User::factory()->create();
    $link = route('password.reset', ['token' => Password::createToken($user), 'email' => $user->email]);
    $this->travel(61)->minutes();

    $response = $this->get($link);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasInput('email', $user->email)
        ->assertSessionHasErrors(['email' => __('passwords.token')]);
});

test('after a resend only the latest link opens the reset form', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    $this->post(route('password.email'), ['email' => $user->email]);
    $this->travel(61)->seconds();
    $this->post(route('password.email'), ['email' => $user->email]);

    $messages = Notification::sent($user, ResetPassword::class);
    expect($messages)->toHaveCount(2);
    $this->get($messages->first()->toMail($user)->actionUrl)->assertRedirectToRoute('password.request');
    $this->get($messages->last()->toMail($user)->actionUrl)->assertOk()->assertSee('name="password"', false);
});

test('password can be reset with valid token', function (): void {
    Notification::fake();
    $user = User::factory()->create();
    Event::fake([PasswordReset::class]);
    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        $response = $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirectToRoute('login')
            ->assertSessionHas('status', __('passwords.reset'));

        return true;
    });

    Event::assertDispatched(PasswordReset::class, fn (PasswordReset $event): bool => $event->user->is($user));
    expect($user->fresh()->remember_token)->not->toBe($user->remember_token);
    $this->assertGuest();
    $this->post('/login', ['username' => $user->username, 'password' => 'New-password-123!'])
        ->assertRedirectToRoute('dashboard');
    $this->assertAuthenticatedAs($user);
});

test('resetting a password revokes database sessions only for the affected account', function (): void {
    config(['session.driver' => 'database']);
    $user = User::factory()->create();
    $other = User::factory()->create();
    $activeSession = ['payload' => '', 'last_activity' => now()->timestamp];
    DB::table('sessions')->insert([
        ['id' => 'phone', 'user_id' => $user->id] + $activeSession,
        ['id' => 'desktop', 'user_id' => $user->id] + $activeSession,
        ['id' => 'other', 'user_id' => $other->id] + $activeSession,
    ]);

    $response = $this->post('/reset-password', [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ]);

    $response->assertRedirectToRoute('login');
    $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
    $this->assertDatabaseHas('sessions', ['id' => 'other', 'user_id' => $other->id]);
});

test('a link issued for another account cannot change the password', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $response = $this->post('/reset-password', [
        'token' => Password::createToken($other),
        'email' => $user->email,
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ]);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasErrors(['email' => __('passwords.token')]);
    expect($user->fresh()->password)->toBe($user->password);
    expect($other->fresh()->password)->toBe($other->password);
});

test('an unknown email also receives the generic invalid link error', function (): void {
    $response = $this->post('/reset-password', [
        'token' => 'invalid',
        'email' => 'unknown@example.com',
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ]);

    $response->assertRedirectToRoute('password.request')
        ->assertSessionHasErrors(['email' => __('passwords.token')]);
});

test('an expired link cannot change the password', function (): void {
    $user = User::factory()->create();
    $token = Password::createToken($user);
    $this->travel(61)->minutes();

    $response = $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ]);

    $response->assertSessionHasErrors(['email' => __('passwords.token')]);
    expect($user->fresh()->password)->toBe($user->password);
});

test('a reset link can be used only once', function (): void {
    $user = User::factory()->create();
    $link = ['token' => Password::createToken($user), 'email' => $user->email];
    $this->post('/reset-password', $link + [
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ])->assertRedirectToRoute('login');
    $user->refresh();

    $response = $this->post('/reset-password', $link + [
        'password' => 'Other-password-123!',
        'password_confirmation' => 'Other-password-123!',
    ]);

    $response->assertSessionHasErrors(['email' => __('passwords.token')]);
    expect($user->fresh()->password)->toBe($user->password);
});

test('a new password requires eight characters and matching confirmation', function (string $password, ?string $confirmation, string $error): void {
    $user = User::factory()->create();

    $response = $this->post('/reset-password', [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => $password,
        'password_confirmation' => $confirmation,
    ]);

    $response->assertSessionHasErrors(['password' => $error]);
    expect($user->fresh()->password)->toBe($user->password);
})->with([
    'short password' => ['1234567', '1234567', 'В пароле должно быть не менее 8 символов.'],
    'missing confirmation' => ['New-password-123!', null, 'Пароли не совпадают.'],
    'incorrect confirmation' => ['New-password-123!', 'Another-password-123!', 'Пароли не совпадают.'],
]);
