<x-layouts::app :title="__('Produk')">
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
                    <h2 class="text-2xl font-semibold text-neutral-950 dark:text-white">Tambah produk</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-neutral-500 dark:text-neutral-400">
                        Tambahkan produk baru beserta harga, stok awal, dan threshold stok. Penyesuaian lanjutan dikelola dari halaman stok.
                    </p>
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="barcode" value="">
                        <input type="hidden" name="description" value="">
                        <input type="hidden" name="cost_price" value="0">

                        <div class="space-y-2">
                            <label for="product-image" class="text-sm font-semibold text-neutral-950 dark:text-white">Gambar produk</label>
                            <input id="product-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm text-neutral-700 file:mr-4 file:rounded-xl file:border-0 file:bg-neutral-950 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-200 dark:file:bg-white dark:file:text-neutral-950">
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">Opsional. Format JPG, PNG, atau WEBP maksimal 3 MB.</p>
                        </div>

                        <div class="space-y-2">
                            <label for="name" class="text-sm font-semibold text-neutral-950 dark:text-white">Nama produk</label>
                            <input id="name" name="name" placeholder="Es Kopi Susu Gula Aren" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-2">
                                <label for="sku" class="text-sm font-semibold text-neutral-950 dark:text-white">SKU</label>
                                <input id="sku" name="sku" placeholder="KOPI-001" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm uppercase dark:border-neutral-700 dark:bg-neutral-950" required>
                            </div>

                            <div class="space-y-2">
                                <label for="product-category-id" class="text-sm font-semibold text-neutral-950 dark:text-white">Kategori</label>
                                <select id="product-category-id" name="product_category_id" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                                    <option value="">Tanpa kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="selling-price" class="text-sm font-semibold text-neutral-950 dark:text-white">Harga jual</label>
                                <input id="selling-price" name="selling_price" type="number" min="0" step="0.01" placeholder="25000" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                            </div>

                            <div class="space-y-2">
                                <label for="stock-on-hand" class="text-sm font-semibold text-neutral-950 dark:text-white">Stok awal</label>
                                <input id="stock-on-hand" name="stock_on_hand" type="number" min="0" value="0" placeholder="10" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                            </div>

                            <div class="space-y-2">
                                <label for="low-stock-threshold" class="text-sm font-semibold text-neutral-950 dark:text-white">Batas low stock</label>
                                <input id="low-stock-threshold" name="low_stock_threshold" type="number" min="0" value="5" placeholder="5" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                            </div>

                            <div class="space-y-2">
                                <label for="unit" class="text-sm font-semibold text-neutral-950 dark:text-white">Satuan</label>
                                <input id="unit" name="unit" placeholder="pcs, botol, cup" value="pcs" class="w-full rounded-2xl border border-neutral-200 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                            </div>
                        </div>

                        <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300">
                            <input type="checkbox" name="is_active" value="1" checked>
                            Aktif dijual
                        </label>

                        <button class="rounded-2xl bg-neutral-950 px-5 py-3 text-sm font-semibold text-white dark:bg-white dark:text-neutral-950">Simpan produk</button>
                    </form>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Daftar produk</h2>
                        <span class="text-sm text-neutral-500 dark:text-neutral-400">{{ $products->count() }} produk</span>
                    </div>
                    <div class="space-y-4">
                        @forelse ($products as $product)
                            <details class="group rounded-2xl border border-neutral-200 bg-neutral-50/60 dark:border-neutral-800 dark:bg-neutral-950/40">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-4">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-base font-semibold text-neutral-950 dark:text-white">{{ $product->name }}</h3>
                                            <span class="rounded-full border border-neutral-200 px-2.5 py-1 text-xs text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">{{ $product->sku }}</span>
                                            <span class="rounded-full px-2.5 py-1 text-xs {{ $product->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-200' : 'bg-neutral-200 text-neutral-700 dark:bg-neutral-800 dark:text-neutral-300' }}">
                                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-neutral-500 dark:text-neutral-400">
                                            <span>Kategori: {{ $product->category?->name ?? 'Tanpa kategori' }}</span>
                                            <span>Harga jual: Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</span>
                                            <span>Stok: {{ $product->stock_on_hand }} {{ $product->unit }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Edit produk</span>
                                        <span class="inline-flex size-9 items-center justify-center rounded-full border border-neutral-200 text-neutral-500 transition group-open:rotate-180 dark:border-neutral-700 dark:text-neutral-300">
                                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.51a.75.75 0 0 1-1.08 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </div>
                                </summary>

                                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="border-t border-neutral-200 px-4 py-4 dark:border-neutral-800">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center">
                                        <div class="flex size-20 items-center justify-center overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @else
                                                <span class="text-xs uppercase tracking-[0.24em] text-neutral-400">{{ strtoupper(substr($product->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <div class="flex-1 space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Ganti foto produk</label>
                                            <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm text-neutral-700 file:mr-4 file:rounded-lg file:border-0 file:bg-neutral-950 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-200 dark:file:bg-white dark:file:text-neutral-950">
                                        </div>
                                    </div>
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Nama produk</label>
                                            <input name="name" value="{{ $product->name }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">SKU</label>
                                            <input name="sku" value="{{ $product->sku }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm uppercase dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Barcode</label>
                                            <input name="barcode" value="{{ $product->barcode }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Satuan</label>
                                            <input name="unit" value="{{ $product->unit }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Kategori</label>
                                            <select name="product_category_id" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                                                <option value="">Tanpa kategori</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" @selected($product->product_category_id === $category->id)>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Stok saat ini</label>
                                            <input value="{{ $product->stock_on_hand }} {{ $product->unit }}" class="w-full rounded-xl border border-neutral-200 bg-neutral-100 px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-800" disabled>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Harga modal</label>
                                            <input name="cost_price" type="number" min="0" step="0.01" value="{{ $product->cost_price }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Harga jual</label>
                                            <input name="selling_price" type="number" min="0" step="0.01" value="{{ $product->selling_price }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Batas low stock</label>
                                            <input name="low_stock_threshold" type="number" min="0" value="{{ $product->low_stock_threshold }}" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                                        </div>
                                        <div class="flex items-end">
                                            <label class="flex items-center gap-2 text-sm text-neutral-600 dark:text-neutral-300">
                                                <input type="checkbox" name="is_active" value="1" @checked($product->is_active)>
                                                Aktif dijual
                                            </label>
                                        </div>
                                        <div class="space-y-2 md:col-span-2">
                                            <label class="text-sm font-medium text-neutral-700 dark:text-neutral-200">Deskripsi produk</label>
                                            <textarea name="description" class="min-h-24 w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">{{ $product->description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex items-center justify-between">
                                        <span class="text-xs uppercase tracking-[0.2em] text-neutral-500">ID produk {{ $product->id }}</span>
                                        <button class="rounded-xl border border-neutral-200 px-4 py-2 text-sm font-medium dark:border-neutral-700">Simpan perubahan</button>
                                    </div>
                                </form>
                            </details>
                        @empty
                            <div class="rounded-2xl border border-dashed border-neutral-300 px-4 py-10 text-center dark:border-neutral-700">
                                <p class="text-base font-medium text-neutral-900 dark:text-white">Belum ada produk.</p>
                                <p class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">Tambahkan produk pertama untuk mulai mengelola katalog toko.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
