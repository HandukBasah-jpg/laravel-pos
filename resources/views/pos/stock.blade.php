<x-layouts::app :title="__('Stock')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="grid gap-4 xl:grid-cols-[0.95fr_1.4fr]">
            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Adjust stock</h2>
                <form action="{{ route('stock.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <select name="product_id" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <option value="">Pilih produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }}) - stok {{ $product->stock_on_hand }}</option>
                        @endforeach
                    </select>
                    <select name="type" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                        <option value="stock_in">Stock in</option>
                        <option value="stock_out">Stock out</option>
                        <option value="adjustment">Adjustment / stock opname</option>
                    </select>
                    <input type="number" min="1" name="quantity" placeholder="Jumlah" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                    <textarea name="notes" placeholder="Catatan restock, barang rusak, atau stock opname" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950"></textarea>
                    <button class="rounded-xl bg-neutral-950 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-950">Simpan pergerakan</button>
                </form>
            </section>

            <section class="space-y-4">
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Stock workspace</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="text-neutral-500 dark:text-neutral-400">
                                <tr><th class="pb-3 pr-4">Produk</th><th class="pb-3 pr-4">Kategori</th><th class="pb-3 pr-4">Stok</th><th class="pb-3 pr-4">Threshold</th><th class="pb-3">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="py-3 pr-4"><div class="font-medium text-neutral-900 dark:text-white">{{ $product->name }}</div><div class="text-xs text-neutral-500">{{ $product->sku }}</div></td>
                                        <td class="py-3 pr-4 text-neutral-600 dark:text-neutral-300">{{ $product->category?->name ?? 'Tanpa kategori' }}</td>
                                        <td class="py-3 pr-4 text-neutral-600 dark:text-neutral-300">{{ $product->stock_on_hand }} {{ $product->unit }}</td>
                                        <td class="py-3 pr-4 text-neutral-600 dark:text-neutral-300">{{ $product->low_stock_threshold }}</td>
                                        <td class="py-3"><span class="rounded-full px-3 py-1 text-xs {{ $product->stock_on_hand <= $product->low_stock_threshold ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-200' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-200' }}">{{ $product->stock_on_hand <= $product->low_stock_threshold ? 'Low stock' : 'Aman' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                    <h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Recent stock movements</h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($movements as $movement)
                            <div class="rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-800">
                                <div class="flex items-center justify-between">
                                    <div><p class="font-medium text-neutral-900 dark:text-white">{{ $movement->product->name }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ strtoupper($movement->type) }} · {{ $movement->user?->name ?? 'System' }}</p></div>
                                    <div class="text-right"><p class="font-medium text-neutral-900 dark:text-white">{{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">Saldo {{ $movement->balance_after }}</p></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
