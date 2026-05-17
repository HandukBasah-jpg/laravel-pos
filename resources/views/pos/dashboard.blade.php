<x-layouts::app :title="__('POS Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="rounded-3xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <p class="text-sm font-medium uppercase tracking-[0.24em] text-neutral-500 dark:text-neutral-400">Laravel POS</p>
            <h1 class="mt-2 text-3xl font-semibold text-neutral-950 dark:text-white">Feature set sekarang sudah mengikuti project Next.js POS.</h1>
            <p class="mt-3 max-w-3xl text-sm text-neutral-600 dark:text-neutral-300">
                Dashboard admin, workspace kasir, produk dan kategori, adjustment stok, riwayat penjualan, dan manajemen user sudah terhubung ke Eloquent.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Sales today</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">{{ $stats['sales_today'] }}</p></div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Revenue</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p></div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Products</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">{{ $stats['product_count'] }}</p></div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Categories</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">{{ $stats['category_count'] }}</p></div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Users</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">{{ $stats['user_count'] }}</p></div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"><p class="text-sm text-neutral-500 dark:text-neutral-400">Low stock</p><p class="mt-3 text-3xl font-semibold text-neutral-950 dark:text-white">{{ $stats['low_stock_count'] }}</p></div>
        </div>

        <div class="grid gap-4 xl:grid-cols-[1.35fr_1fr]">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Latest sales</h2><a href="{{ route('sales.index') }}" class="text-sm text-neutral-500 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Lihat semua</a></div>
                <div class="space-y-3">
                    @forelse ($latestSales as $sale)
                        <div class="flex items-center justify-between rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-800">
                            <div><p class="font-medium text-neutral-900 dark:text-white">{{ $sale->sale_number }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $sale->customer?->name ?? 'Walk-in Customer' }} · {{ $sale->cashier->name }}</p></div>
                            <div class="text-right"><p class="font-medium text-neutral-900 dark:text-white">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $sale->payments->first()?->method ?? 'cash' }}</p></div>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">Belum ada transaksi.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Low stock monitor</h2><a href="{{ route('stock.index') }}" class="text-sm text-neutral-500 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Restock</a></div>
                <div class="space-y-3">
                    @forelse ($lowStockProducts as $product)
                        <div class="rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-800">
                            <div class="flex items-center justify-between">
                                <div><p class="font-medium text-neutral-900 dark:text-white">{{ $product->name }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $product->category?->name ?? 'Tanpa kategori' }} · {{ $product->sku }}</p></div>
                                <div class="text-right"><p class="font-medium text-neutral-900 dark:text-white">{{ $product->stock_on_hand }} {{ $product->unit }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">Min {{ $product->low_stock_threshold }}</p></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">Semua stok aman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
