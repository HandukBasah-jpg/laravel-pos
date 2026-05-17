<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdjustStockRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        return view('pos.stock', [
            'products' => Product::query()->with('category')->orderBy('name')->get(),
            'movements' => StockMovement::query()
                ->with(['product', 'user', 'sale'])
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }

    public function store(AdjustStockRequest $request)
    {
        $this->ensureAdmin();

        DB::transaction(function () use ($request): void {
            $product = Product::query()->lockForUpdate()->findOrFail($request->integer('product_id'));
            $requestedQty = $request->integer('quantity');
            $type = $request->string('type')->value();

            $nextStock = match ($type) {
                'stock_in' => $product->stock_on_hand + $requestedQty,
                'stock_out' => $product->stock_on_hand - $requestedQty,
                default => $requestedQty,
            };

            abort_if($nextStock < 0, 422, 'Stok tidak boleh kurang dari nol.');

            $signedQuantity = match ($type) {
                'stock_out' => $requestedQty * -1,
                'adjustment' => $nextStock - $product->stock_on_hand,
                default => $requestedQty,
            };

            $product->update([
                'stock_on_hand' => $nextStock,
            ]);

            StockMovement::query()->create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => $type,
                'quantity' => $signedQuantity,
                'balance_after' => $nextStock,
                'notes' => $request->string('notes')->value() ?: null,
            ]);
        });

        return back()->with('status', 'Stok berhasil diperbarui.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }
}
