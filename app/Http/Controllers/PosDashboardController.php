<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sale;
use App\Models\User;

class PosDashboardController extends Controller
{
    public function __invoke()
    {
        $todaySales = Sale::query()->whereDate('sold_at', now()->toDateString());

        return view('pos.dashboard', [
            'stats' => [
                'sales_today' => $todaySales->count(),
                'revenue_today' => (float) $todaySales->sum('total_amount'),
                'product_count' => Product::query()->count(),
                'category_count' => ProductCategory::query()->count(),
                'user_count' => User::query()->count(),
                'low_stock_count' => Product::query()
                    ->whereColumn('stock_on_hand', '<=', 'low_stock_threshold')
                    ->count(),
            ],
            'latestSales' => Sale::query()
                ->with(['cashier', 'customer', 'payments'])
                ->latest('sold_at')
                ->limit(5)
                ->get(),
            'lowStockProducts' => Product::query()
                ->with('category')
                ->whereColumn('stock_on_hand', '<=', 'low_stock_threshold')
                ->orderBy('stock_on_hand')
                ->limit(6)
                ->get(),
        ]);
    }
}
