<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PosSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@pos.test'],
            [
                'name' => 'POS Admin',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        $cashier = User::query()->updateOrCreate(
            ['email' => 'cashier@pos.test'],
            [
                'name' => 'POS Cashier',
                'role' => 'cashier',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ],
        );

        $beverages = ProductCategory::query()->updateOrCreate(
            ['slug' => 'beverages'],
            ['name' => 'Beverages', 'description' => 'Minuman siap jual', 'is_active' => true],
        );

        $snacks = ProductCategory::query()->updateOrCreate(
            ['slug' => 'snacks'],
            ['name' => 'Snacks', 'description' => 'Cemilan dan makanan ringan', 'is_active' => true],
        );

        $products = collect([
            [
                'product_category_id' => $beverages->id,
                'name' => 'Es Kopi Susu',
                'slug' => 'es-kopi-susu',
                'sku' => 'BEV-001',
                'barcode' => '899100000001',
                'unit' => 'cup',
                'cost_price' => 12000,
                'selling_price' => 22000,
                'stock_on_hand' => 40,
                'low_stock_threshold' => 10,
            ],
            [
                'product_category_id' => $beverages->id,
                'name' => 'Teh Lemon',
                'slug' => 'teh-lemon',
                'sku' => 'BEV-002',
                'barcode' => '899100000002',
                'unit' => 'cup',
                'cost_price' => 8000,
                'selling_price' => 18000,
                'stock_on_hand' => 30,
                'low_stock_threshold' => 8,
            ],
            [
                'product_category_id' => $snacks->id,
                'name' => 'Croissant Cokelat',
                'slug' => 'croissant-cokelat',
                'sku' => 'SNK-001',
                'barcode' => '899100000003',
                'unit' => 'pcs',
                'cost_price' => 10000,
                'selling_price' => 20000,
                'stock_on_hand' => 18,
                'low_stock_threshold' => 5,
            ],
        ])->map(fn (array $product) => Product::query()->updateOrCreate(
            ['sku' => $product['sku']],
            $product + ['is_active' => true],
        ));

        $walkInCustomer = Customer::query()->updateOrCreate(
            ['code' => 'CUS-WALKIN'],
            ['name' => 'Walk-in Customer', 'is_active' => true],
        );

        $memberCustomer = Customer::query()->updateOrCreate(
            ['code' => 'CUS-001'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'email' => 'budi@example.com',
                'address' => 'Jakarta',
                'is_active' => true,
            ],
        );

        foreach ($products as $product) {
            StockMovement::query()->updateOrCreate(
                [
                    'product_id' => $product->id,
                    'type' => 'opening_stock',
                ],
                [
                    'user_id' => $admin->id,
                    'quantity' => $product->stock_on_hand,
                    'balance_after' => $product->stock_on_hand,
                    'notes' => 'Seed opening stock',
                ],
            );
        }

        $soldAt = Carbon::now()->subHour();

        $sale = Sale::query()->updateOrCreate(
            ['sale_number' => 'SALE-20260505-0001'],
            [
                'customer_id' => $memberCustomer->id,
                'cashier_id' => $cashier->id,
                'status' => 'completed',
                'payment_status' => 'paid',
                'sold_at' => $soldAt,
                'subtotal_amount' => 60000,
                'discount_amount' => 2000,
                'tax_amount' => 0,
                'total_amount' => 58000,
                'notes' => 'Contoh transaksi MVP',
            ],
        );

        $saleItems = [
            [
                'product' => $products->firstWhere('sku', 'BEV-001'),
                'quantity' => 2,
                'unit_price' => 22000,
                'discount_amount' => 2000,
                'line_subtotal' => 44000,
                'line_total' => 42000,
            ],
            [
                'product' => $products->firstWhere('sku', 'SNK-001'),
                'quantity' => 1,
                'unit_price' => 20000,
                'discount_amount' => 0,
                'line_subtotal' => 20000,
                'line_total' => 20000,
            ],
        ];

        foreach ($saleItems as $item) {
            SaleItem::query()->updateOrCreate(
                [
                    'sale_id' => $sale->id,
                    'product_sku' => $item['product']->sku,
                ],
                [
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'discount_amount' => $item['discount_amount'],
                    'line_subtotal' => $item['line_subtotal'],
                    'line_total' => $item['line_total'],
                ],
            );
        }

        Payment::query()->updateOrCreate(
            [
                'sale_id' => $sale->id,
                'method' => 'cash',
            ],
            [
                'received_by' => $cashier->id,
                'amount' => 58000,
                'reference' => 'CASH',
                'paid_at' => $soldAt,
                'notes' => 'Pembayaran tunai',
            ],
        );

        $products->each(function (Product $product) use ($sale, $cashier): void {
            $soldQuantity = (int) $sale->items()
                ->where('product_id', $product->id)
                ->sum('quantity');

            if ($soldQuantity === 0) {
                return;
            }

            $openingBalance = StockMovement::query()
                ->where('product_id', $product->id)
                ->where('type', 'opening_stock')
                ->value('balance_after') ?? $product->stock_on_hand;

            $currentBalance = $openingBalance - $soldQuantity;

            StockMovement::query()->updateOrCreate(
                [
                    'product_id' => $product->id,
                    'sale_id' => $sale->id,
                    'type' => 'sale',
                ],
                [
                    'user_id' => $cashier->id,
                    'quantity' => -$soldQuantity,
                    'balance_after' => $currentBalance,
                    'notes' => 'Stock reduced from seeded sale',
                ],
            );

            $product->forceFill([
                'stock_on_hand' => $currentBalance,
            ])->save();
        });

        Customer::query()->whereKey($walkInCustomer->id)->update(['is_active' => true]);
    }
}
