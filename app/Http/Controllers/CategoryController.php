<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request)
    {
        $this->ensureAdmin();

        ProductCategory::query()->create([
            'name' => $request->string('name')->value(),
            'slug' => Str::slug($request->string('name')->value()).'-'.Str::lower(Str::random(5)),
            'description' => $request->string('description')->value() ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Kategori berhasil dibuat.');
    }

    public function update(UpdateCategoryRequest $request, ProductCategory $category)
    {
        $this->ensureAdmin();

        $category->update([
            'name' => $request->string('name')->value(),
            'slug' => Str::slug($request->string('name')->value()).'-'.$category->id,
            'description' => $request->string('description')->value() ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(ProductCategory $category)
    {
        $this->ensureAdmin();

        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk, pindahkan dulu produknya.');
        }

        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }
}
