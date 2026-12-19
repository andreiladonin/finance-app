<?php

use App\Models\User;

test('profile page shows saved account details and security controls', function (): void {
    $user = User::factory()->create([
        'full_name' => 'Мария Волкова',
        'username' => 'maria.v',
        'email' => 'maria@example.com',
        'date_birthday' => '1993-04-18',
    ]);

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk()
        ->assertSeeText(['Личные данные', 'Безопасность'])
        ->assertSee('name="full_name"', false)
        ->assertSee('value="Мария Волкова"', false)
        ->assertSee('value="maria.v"', false)
        ->assertSee('value="1993-04-18"', false)
        ->assertSee('value="maria@example.com"', false)
        ->assertSee(route('password.update'))
        ->assertSeeText('Удалить аккаунт');
});

test('guests must log in to change a profile', function (): void {
    $this->patch('/profile')->assertRedirectToRoute('login');
});

test('profile information can be updated', function (): void {
    $user = User::factory()->create();
    $protectedFields = $user->only('password', 'created_at');

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'full_name' => 'Иван Иванов',
            'username' => 'ivan_ivanov',
            'email' => 'test@example.com',
            'date_birthday' => '1995-03-10',
            'password' => 'unexpected-password',
            'created_at' => '2000-01-01',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'profile-updated')
        ->assertRedirect('/profile');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'full_name' => 'Иван Иванов',
        'username' => 'ivan_ivanov',
        'email' => 'test@example.com',
        'email_verified_at' => null,
        'date_birthday' => '1995-03-10',
    ] + $protectedFields);
});

test('email verification status is unchanged when the email address is unchanged', function (): void {
    $user = User::factory()->create(['email' => 'MyName@example.com']);
    $original = $user->only('username', 'date_birthday', 'email', 'email_verified_at');

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'full_name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertDatabaseHas('users', ['id' => $user->id, 'full_name' => 'Test User'] + $original);
});

test('another account cannot be excluded from login and email uniqueness checks', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $original = $user->only('id', 'full_name', 'username', 'email');

    $response = $this->actingAs($user)->from('/profile')->patch('/profile', [
        'id' => $other->id,
        'full_name' => 'Test User',
        'username' => $other->username,
        'email' => $other->email,
    ]);

    $response->assertRedirect('/profile')->assertSessionHasErrors([
        'username' => 'Этот логин уже занят.',
        'email' => 'Этот адрес уже используется.',
    ]);
    $this->assertDatabaseHas('users', $original);
});

test('empty profile fields cannot overwrite saved data', function (): void {
    $user = User::factory()->create();
    $original = $user->only('id', 'full_name', 'username', 'email', 'date_birthday');

    $response = $this->actingAs($user)->patch('/profile', [
        'full_name' => '',
        'email' => '',
        'username' => '',
        'date_birthday' => '',
    ]);

    $response->assertSessionHasErrors([
        'full_name' => 'Введите имя.',
        'email' => 'Введите адрес электронной почты.',
        'username' => 'Введите логин.',
        'date_birthday' => 'Укажите дату рождения.',
    ]);
    $this->assertDatabaseHas('users', $original);
});

test('the profile requires a valid birthday in the past', function (string $date, string $message): void {
    $this->travelTo('2026-12-19 12:00:00');
    $user = User::factory()->create();
    $original = $user->only('id', 'full_name', 'date_birthday');

    $response = $this->actingAs($user)->patch('/profile', [
        'full_name' => 'Test User',
        'username' => $user->username,
        'email' => $user->email,
        'date_birthday' => $date,
    ]);

    $response->assertSessionHasErrors(['date_birthday' => $message])
        ->assertSessionDoesntHaveErrors(['username', 'email']);
    $this->assertDatabaseHas('users', $original);
})->with([
    'invalid day' => ['2025-02-30', 'Укажите корректную дату рождения.'],
    'today' => ['2026-12-19', 'Дата рождения должна быть раньше сегодняшнего дня.'],
    'future' => ['2026-12-20', 'Дата рождения должна быть раньше сегодняшнего дня.'],
]);

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', ['password' => 'Неверный пароль.'])
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
