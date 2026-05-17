<?php

use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PosDashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserManagementController;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $search = trim((string) $request->query('search', ''));
    $categorySlug = trim((string) $request->query('category', ''));
    $sort = trim((string) $request->query('sort', 'recommended'));

    $categories = ProductCategory::query()
        ->where('is_active', true)
        ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
        ->orderBy('name')
        ->get();

    $productsQuery = Product::query()
        ->with('category')
        ->where('is_active', true)
        ->when($search !== '', function ($query) use ($search): void {
            $query->where(function ($inner) use ($search): void {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$search}%"));
            });
        })
        ->when($categorySlug !== '', fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $categorySlug)));

    match ($sort) {
        'price-low' => $productsQuery->orderBy('selling_price'),
        'price-high' => $productsQuery->orderByDesc('selling_price'),
        'stock-desc' => $productsQuery->orderByDesc('stock_on_hand'),
        default => $productsQuery->latest(),
    };

    return view('welcome', [
        'products' => $productsQuery->get(),
        'categories' => $categories,
        'filters' => [
            'search' => $search,
            'category' => $categorySlug,
            'sort' => $sort,
        ],
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('dashboard', PosDashboardController::class)->name('dashboard');

        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::patch('products/{product}', [ProductController::class, 'update'])->name('products.update');

        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::patch('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('stock', [StockController::class, 'index'])->name('stock.index');
        Route::post('stock/adjust', [StockController::class, 'store'])->name('stock.store');

        Route::get('sales', [SalesController::class, 'index'])->name('sales.index');

        Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('users', [UserManagementController::class, 'store'])->name('users.store');
    });

    Route::middleware('role:cashier')->group(function () {
        Route::get('cashier', [CashierController::class, 'index'])->name('cashier.index');
        Route::post('cashier/checkout', [CashierController::class, 'store'])->name('cashier.store');
    });
});

require __DIR__.'/settings.php';
