<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('password can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'password-updated')
        ->assertRedirect('/profile');

    $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create();
    $original = $user->only('id', 'password');

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', ['current_password' => 'Неверный пароль.'])
        ->assertRedirect('/profile');
    $this->assertDatabaseHas('users', $original);
});

test('the profile requires a sufficiently long password and matching confirmation', function (string $password, string $confirmation, string $message): void {
    $user = User::factory()->create();
    $original = $user->only('id', 'password');

    $response = $this->actingAs($user)->from('/profile')->put('/password', [
        'current_password' => 'password',
        'password' => $password,
        'password_confirmation' => $confirmation,
    ]);

    $response->assertRedirect('/profile')
        ->assertSessionHasErrorsIn('updatePassword', ['password' => $message]);
    $this->assertDatabaseHas('users', $original);
})->with([
    'short password' => ['1234567', '1234567', 'В пароле должно быть не менее 8 символов.'],
    'mismatch' => ['new-password', 'other-password', 'Пароли не совпадают.'],
]);
