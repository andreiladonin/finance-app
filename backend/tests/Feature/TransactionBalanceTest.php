<?php

use App\Models\User;

test('a new transaction updates only the selected wallet', function (string $type, string $expectedBalance): void {
    $user = User::factory()->create();
    $otherWallet = $user->wallets()->create(['name' => 'Наличные', 'balance' => '500.00']);
    $wallet = $user->wallets()->create(['name' => 'Карта', 'balance' => '1000.00']);

    $response = $this->actingAs($user)->post(route('transactions.store'), [
        'wallet_id' => $wallet->id,
        'type' => $type,
        'amount' => '250.50',
        'date' => '2026-12-19',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirectToRoute('transactions.index');
    expect($wallet->refresh()->balance)->toBe($expectedBalance)
        ->and($otherWallet->refresh()->balance)->toBe('500.00');
})->with([
    'income' => ['income', '1250.50'],
    'expense' => ['expense', '749.50'],
]);

test('moving an income reverses the original credit and credits the new wallet once', function (): void {
    $user = User::factory()->create();
    $original = $user->wallets()->create(['name' => 'Карта', 'balance' => '1250.50']);
    $destination = $user->wallets()->create(['name' => 'Наличные', 'balance' => '500.00']);
    $transaction = $user->transactions()->create([
        'wallet_id' => $original->id,
        'type' => 'income',
        'amount' => '250.50',
        'date' => '2026-12-19',
    ]);

    $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
        'wallet_id' => $destination->id,
        'type' => 'income',
        'amount' => '300.25',
        'date' => '2026-12-19',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirectToRoute('transactions.index');
    expect($original->refresh()->balance)->toBe('1000.00')
        ->and($destination->refresh()->balance)->toBe('800.25');
});

test('deleting a transaction restores the previous wallet balance', function (string $type, string $currentBalance): void {
    $user = User::factory()->create();
    $wallet = $user->wallets()->create(['name' => 'Карта', 'balance' => $currentBalance]);
    $transaction = $user->transactions()->create([
        'wallet_id' => $wallet->id,
        'type' => $type,
        'amount' => '250.50',
        'date' => '2026-12-19',
    ]);

    $response = $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

    $response->assertSessionHasNoErrors()->assertRedirectToRoute('transactions.index');
    $this->assertModelMissing($transaction);
    expect($wallet->refresh()->balance)->toBe('1000.00');
})->with([
    'income' => ['income', '1250.50'],
    'expense' => ['expense', '749.50'],
]);
