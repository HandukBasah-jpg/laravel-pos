<x-layouts::app :title="__('Products')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="grid gap-4 xl:grid-cols-[0.9fr_1.4fr]">
            <section class="space-y-4">
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Tambah kategori</h2>
                    <form action="{{ route('categories.store') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <input name="name" placeholder="Nama kategori" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <textarea name="description" placeholder="Deskripsi singkat" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950"></textarea>
                        <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                        <button class="rounded-xl bg-neutral-950 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-950">Simpan kategori</button>
                    </form>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Daftar kategori</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($categories as $category)
                            <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-800">
                                <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <input name="name" value="{{ $category->name }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <textarea name="description" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">{{ $category->description }}</textarea>
                                    <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Aktif</label>
                                    <div class="flex items-center justify-between"><span class="text-xs uppercase tracking-[0.2em] text-neutral-500">{{ $category->products_count }} produk</span><button class="rounded-xl border border-neutral-200 px-3 py-2 text-sm dark:border-neutral-700">Update</button></div>
                                </form>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="mt-2">@csrf @method('DELETE') <button class="text-sm text-rose-600 dark:text-rose-400">Hapus kategori</button></form>
                            </div>
                        @empty
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">Belum ada kategori.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Tambah produk</h2>
                    <form action="{{ route('products.store') }}" method="POST" class="mt-4 grid gap-3 md:grid-cols-2">
                        @csrf
                        <input name="name" placeholder="Nama produk" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <input name="sku" placeholder="SKU" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm uppercase dark:border-neutral-700 dark:bg-neutral-950" required>
                        <input name="barcode" placeholder="Barcode" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                        <input name="unit" placeholder="Unit" value="pcs" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <select name="product_category_id" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950"><option value="">Tanpa kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
                        <input name="stock_on_hand" type="number" min="0" value="0" placeholder="Stok awal" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <input name="cost_price" type="number" min="0" step="0.01" placeholder="Harga modal" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <input name="selling_price" type="number" min="0" step="0.01" placeholder="Harga jual" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <input name="low_stock_threshold" type="number" min="0" value="5" placeholder="Batas low stock" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300"><input type="checkbox" name="is_active" value="1" checked> Aktif dijual</label>
                        <textarea name="description" placeholder="Deskripsi produk" class="md:col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950"></textarea>
                        <button class="md:col-span-2 rounded-xl bg-neutral-950 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-950">Simpan produk</button>
                    </form>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Inventory products</h2>
                        <span class="text-sm text-neutral-500 dark:text-neutral-400">{{ $products->count() }} produk</span>
                    </div>
                    <div class="space-y-4">
                        @foreach ($products as $product)
                            <form action="{{ route('products.update', $product) }}" method="POST" class="rounded-2xl border border-neutral-200 p-4 dark:border-neutral-800">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-3 md:grid-cols-2">
                                    <input name="name" value="{{ $product->name }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <input name="sku" value="{{ $product->sku }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm uppercase dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <input name="barcode" value="{{ $product->barcode }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                                    <input name="unit" value="{{ $product->unit }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <select name="product_category_id" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                                        <option value="">Tanpa kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($product->product_category_id === $category->id)>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <input value="{{ $product->stock_on_hand }} {{ $product->unit }}" class="rounded-xl border border-neutral-200 bg-neutral-100 px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-800" disabled>
                                    <input name="cost_price" type="number" min="0" step="0.01" value="{{ $product->cost_price }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <input name="selling_price" type="number" min="0" step="0.01" value="{{ $product->selling_price }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <input name="low_stock_threshold" type="number" min="0" value="{{ $product->low_stock_threshold }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                    <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300"><input type="checkbox" name="is_active" value="1" @checked($product->is_active)> Aktif dijual</label>
                                    <textarea name="description" class="md:col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">{{ $product->description }}</textarea>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-xs uppercase tracking-[0.2em] text-neutral-500">{{ $product->category?->name ?? 'Tanpa kategori' }}</span>
                                    <button class="rounded-xl border border-neutral-200 px-3 py-2 text-sm dark:border-neutral-700">Update produk</button>
                                </div>
                            </form>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
