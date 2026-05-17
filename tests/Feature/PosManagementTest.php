<?php

use App\Models\Product;
use App\Models\ProductCategory;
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
    $category = ProductCategory::query()->create([
        'name' => 'Minuman',
        'slug' => 'minuman',
        'is_active' => true,
    ]);
    $product = Product::query()->create([
        'product_category_id' => $category->id,
        'name' => 'Teh Lemon',
        'slug' => 'teh-lemon',
        'sku' => 'BEV-002',
        'barcode' => '899100000002',
        'unit' => 'cup',
        'cost_price' => 8000,
        'selling_price' => 18000,
        'stock_on_hand' => 30,
        'low_stock_threshold' => 8,
        'is_active' => true,
    ]);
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

    expect(Sale::query()->count())->toBe(1);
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
