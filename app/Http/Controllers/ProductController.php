<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return view('pos.products', [
            'categories' => ProductCategory::query()->withCount('products')->orderBy('name')->get(),
            'products' => Product::query()->with('category')->latest()->get(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $this->ensureAdmin();

        $imagePath = $request->file('image')?->store('products', 'public');

        $product = Product::query()->create([
            'product_category_id' => $request->input('product_category_id') ?: null,
            'name' => $request->string('name')->value(),
            'slug' => Str::slug($request->string('name')->value()).'-'.Str::lower(Str::random(6)),
            'sku' => Str::upper($request->string('sku')->value()),
            'barcode' => $request->string('barcode')->value() ?: null,
            'unit' => $request->string('unit')->value(),
            'description' => $request->string('description')->value() ?: null,
            'image_path' => $imagePath,
            'cost_price' => $request->input('cost_price'),
            'selling_price' => $request->input('selling_price'),
            'stock_on_hand' => $request->integer('stock_on_hand'),
            'low_stock_threshold' => $request->integer('low_stock_threshold'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($product->stock_on_hand > 0) {
            StockMovement::query()->create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => 'opening_stock',
                'quantity' => $product->stock_on_hand,
                'balance_after' => $product->stock_on_hand,
                'notes' => 'Initial stock from product creation',
            ]);
        }

        return back()->with('status', 'Produk berhasil dibuat.');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->ensureAdmin();

        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'product_category_id' => $request->input('product_category_id') ?: null,
            'name' => $request->string('name')->value(),
            'slug' => Str::slug($request->string('name')->value()).'-'.$product->id,
            'sku' => Str::upper($request->string('sku')->value()),
            'barcode' => $request->string('barcode')->value() ?: null,
            'unit' => $request->string('unit')->value(),
            'description' => $request->string('description')->value() ?: null,
            'image_path' => $imagePath,
            'cost_price' => $request->input('cost_price'),
            'selling_price' => $request->input('selling_price'),
            'low_stock_threshold' => $request->integer('low_stock_threshold'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Produk berhasil diperbarui.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }
}
