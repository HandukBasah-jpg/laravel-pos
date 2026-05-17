<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        return view('pos.cashier', [
            'products' => Product::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'recentSales' => Sale::query()
                ->with(['cashier', 'customer'])
                ->latest('sold_at')
                ->limit(8)
                ->get(),
        ]);
    }

    public function store(StoreSaleRequest $request)
    {
        $sale = DB::transaction(function () use ($request): Sale {
            $items = collect($request->validated('items'));
            $productIds = $items->pluck('product_id')->all();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $saleLines = $items->map(function (array $item) use ($products) {
                $product = $products->get((int) $item['product_id']);

                abort_unless($product, 422, 'Produk tidak tersedia.');
                abort_if($product->stock_on_hand < (int) $item['quantity'], 422, "Stok {$product->name} tidak cukup.");

                $quantity = (int) $item['quantity'];
                $lineSubtotal = $quantity * (float) $product->selling_price;

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => (float) $product->selling_price,
                    'line_subtotal' => $lineSubtotal,
                    'line_total' => $lineSubtotal,
                ];
            });

            $subtotal = $saleLines->sum('line_subtotal');
            $total = $subtotal;
            $amountPaid = (float) $request->input('amount_paid');

            abort_if($amountPaid < $total, 422, 'Jumlah bayar kurang dari total belanja.');

            $customerName = trim((string) $request->input('customer_name', ''));
            $customer = $customerName !== ''
                ? Customer::query()->firstOrCreate(
                    ['name' => $customerName],
                    ['code' => 'CUS-'.str_pad((string) (Customer::query()->count() + 1), 4, '0', STR_PAD_LEFT), 'is_active' => true],
                )
                : Customer::query()->firstWhere('code', 'CUS-WALKIN');

            $sale = Sale::query()->create([
                'sale_number' => 'SALE-'.now()->format('YmdHis').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer?->id,
                'cashier_id' => $request->user()->id,
                'status' => 'completed',
                'payment_status' => 'paid',
                'sold_at' => now(),
                'subtotal_amount' => $subtotal,
                'discount_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => $total,
                'notes' => $request->string('notes')->value() ?: null,
            ]);

            foreach ($saleLines as $line) {
                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'product_sku' => $line['product']->sku,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'discount_amount' => 0,
                    'line_subtotal' => $line['line_subtotal'],
                    'line_total' => $line['line_total'],
                ]);

                $remainingStock = $line['product']->stock_on_hand - $line['quantity'];

                $line['product']->update([
                    'stock_on_hand' => $remainingStock,
                ]);

                StockMovement::query()->create([
                    'product_id' => $line['product']->id,
                    'user_id' => $request->user()->id,
                    'sale_id' => $sale->id,
                    'type' => 'sale',
                    'quantity' => $line['quantity'] * -1,
                    'balance_after' => $remainingStock,
                    'notes' => 'Checkout from cashier workspace',
                ]);
            }

            Payment::query()->create([
                'sale_id' => $sale->id,
                'received_by' => $request->user()->id,
                'method' => $request->string('payment_method')->value(),
                'amount' => $total,
                'reference' => strtoupper($request->string('payment_method')->value()),
                'paid_at' => now(),
                'notes' => $amountPaid > $total ? 'Bayar: '.$amountPaid.', kembalian: '.($amountPaid - $total) : null,
            ]);

            return $sale;
        });

        return redirect()
            ->route('cashier.index')
            ->with('status', "Transaksi {$sale->sale_number} berhasil dibuat.");
    }
}
