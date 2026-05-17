<?php

use App\Models\User;
use Database\Seeders\PosSeeder;

it('redirects admin users to dashboard after login', function () {
    $this->seed(PosSeeder::class);

    $response = $this->post('/login', [
        'email' => 'admin@pos.test',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
});

it('redirects cashier users to cashier workspace after login', function () {
    $this->seed(PosSeeder::class);

    $response = $this->post('/login', [
        'email' => 'cashier@pos.test',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('cashier.index'));
});

it('redirects newly registered users to cashier workspace by default', function () {
    $response = $this->post('/register', [
        'name' => 'New Cashier',
        'email' => 'newcashier@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('cashier.index'));

    expect(User::query()->where('email', 'newcashier@example.com')->value('role'))->toBe('cashier');
});
