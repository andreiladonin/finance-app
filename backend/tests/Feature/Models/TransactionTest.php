<?php

use App\Models\Transaction;

test('transaction amounts show the correct sign and ruble formatting', function (string $type, string $expected) {
    $transaction = new Transaction(['type' => $type, 'amount' => '1234.50']);

    $formattedAmount = $transaction->formatted_amount;

    expect($formattedAmount)->toBe($expected);
})->with([
    'income' => ['income', '+1 234,50 ₽'],
    'expense' => ['expense', '-1 234,50 ₽'],
]);
