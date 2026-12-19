<?php

use App\Models\Category;
use App\Models\User;

test('weekly charts include today and uncategorized expenses for the signed-in user only', function () {
    $this->travelTo('2026-12-19 12:00:00');
    $user = User::factory()->create();
    $wallet = $user->wallets()->create(['name' => 'Карта']);
    $category = Category::create([
        'user_id' => $user->id,
        'type' => 'expense',
        'name' => 'Продукты',
        'color' => '#229966',
    ]);
    $expense = ['wallet_id' => $wallet->id, 'type' => 'expense'];
    $user->transactions()->createMany([
        $expense + ['date' => '2026-12-13', 'amount' => 100],
        $expense + ['date' => '2026-12-14', 'amount' => 10, 'category_id' => $category->id],
        $expense + ['date' => '2026-12-18', 'amount' => 15],
        $expense + ['date' => '2026-12-19', 'amount' => 57.8, 'category_id' => $category->id],
        $expense + ['date' => '2026-12-21', 'amount' => 200],
        ['wallet_id' => $wallet->id, 'type' => 'income', 'date' => '2026-12-19', 'amount' => 120],
    ]);
    $other = User::factory()->create();
    $other->transactions()->create([
        'wallet_id' => $other->wallets()->create(['name' => 'Карта'])->id,
        'type' => 'expense',
        'date' => '2026-12-17',
        'amount' => 300,
    ]);

    $response = $this->actingAs($user)->getJson(route('dashboard.charts', ['period' => 'week']));

    $response->assertOk()->assertExactJson([
        'expenseCategories' => [
            'labels' => ['Продукты', 'Без категории'],
            'data' => [67.8, 15],
            'colors' => ['#229966', '#9CA3AF'],
        ],
        'monthlyStats' => [
            'labels' => ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
            'income' => [0, 0, 0, 0, 0, 120, 0],
            'expense' => [10, 0, 0, 0, 15, 57.8, 0],
        ],
    ]);
});

test('the default chart shows six distinct months on the last day of March', function () {
    $this->travelTo('2026-03-31 12:00:00');
    $user = User::factory()->create();
    $wallet = $user->wallets()->create(['name' => 'Карта']);
    $user->transactions()->createMany([
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2026-02-28', 'amount' => 30],
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2026-03-31', 'amount' => 45],
    ]);

    $response = $this->actingAs($user)->getJson(route('dashboard.charts'));

    $response->assertOk()
        ->assertJsonPath('monthlyStats.labels', ['Oct 2025', 'Nov 2025', 'Dec 2025', 'Jan 2026', 'Feb 2026', 'Mar 2026'])
        ->assertJsonPath('monthlyStats.expense', [0, 0, 0, 0, 30, 45])
        ->assertJsonPath('expenseCategories.data', [45]);
});

test('the yearly charts cover the full calendar year and keep months without transactions', function () {
    $this->travelTo('2026-01-01 12:00:00');
    $user = User::factory()->create();
    $wallet = $user->wallets()->create(['name' => 'Карта']);
    $user->transactions()->createMany([
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2025-12-31', 'amount' => 30],
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2026-01-01', 'amount' => 45],
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2026-12-31', 'amount' => 20],
        ['wallet_id' => $wallet->id, 'type' => 'expense', 'date' => '2027-01-01', 'amount' => 10],
    ]);

    $response = $this->actingAs($user)->getJson(route('dashboard.charts', ['period' => 'year']));

    $response->assertOk()
        ->assertJsonCount(12, 'monthlyStats.labels')
        ->assertJsonPath('monthlyStats.expense', [45, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 20])
        ->assertJsonPath('expenseCategories.data', [65]);
});

test('empty periods return an empty category chart and zero values for both series', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->getJson(route('dashboard.charts', ['period' => 'month']));

    $response->assertOk()
        ->assertJsonPath('expenseCategories.labels', [])
        ->assertJsonPath('expenseCategories.data', [])
        ->assertJsonPath('expenseCategories.colors', [])
        ->assertJsonPath('monthlyStats.income', [0, 0, 0, 0, 0, 0])
        ->assertJsonPath('monthlyStats.expense', [0, 0, 0, 0, 0, 0]);
});

test('the charts endpoint returns 401 for guests', function () {
    $this->getJson(route('dashboard.charts'))->assertUnauthorized();
});

test('the charts endpoint returns 422 for an unsupported period', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->getJson(route('dashboard.charts', ['period' => 'day']));

    $response->assertUnprocessable()->assertInvalid('period');
});
