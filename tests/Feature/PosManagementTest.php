<?php

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\PosSeeder;

it('allows an admin to open the main pos management pages', function () {
    $this->seed(PosSeeder::class);

    $admin = User::query()->where('role', 'admin')->firstOrFail();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('products.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('stock.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('sales.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk();
});

it('creates a cashier sale and reduces stock', function () {
    $this->seed(PosSeeder::class);

    $cashier = User::query()->where('role', 'cashier')->firstOrFail();
    $product = Product::query()->where('sku', 'BEV-002')->firstOrFail();
    $startingStock = $product->stock_on_hand;

    $this->actingAs($cashier)
        ->post(route('cashier.store'), [
            'customer_name' => 'Testing Customer',
            'payment_method' => 'cash',
            'amount_paid' => 36000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ])
        ->assertRedirect(route('cashier.index'));

    expect(Sale::query()->count())->toBeGreaterThan(1);
    expect($product->fresh()->stock_on_hand)->toBe($startingStock - 2);
});

it('prevents cashiers from entering the admin dashboard', function () {
    $this->seed(PosSeeder::class);

    $cashier = User::query()->where('role', 'cashier')->firstOrFail();

    $this->actingAs($cashier)
        ->get(route('dashboard'))
        ->assertForbidden();
});

it('renders the cashier workspace without the admin sidebar menu', function () {
    $this->seed(PosSeeder::class);

    $cashier = User::query()->where('role', 'cashier')->firstOrFail();

    $this->actingAs($cashier)
        ->get(route('cashier.index'))
        ->assertOk()
        ->assertSee('Cashier Workspace')
        ->assertDontSee('Platform');
});
