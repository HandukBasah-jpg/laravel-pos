<x-layouts::app :title="__('Sales')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <h1 class="text-2xl font-semibold text-neutral-950 dark:text-white">Sales history</h1>
            <form method="GET" action="{{ route('sales.index') }}" class="mt-4 grid gap-3 md:grid-cols-5">
                <input name="query" value="{{ $filters['query'] ?? '' }}" placeholder="Cari invoice atau customer" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                <select name="payment_method" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950"><option value="">Semua pembayaran</option>@foreach (['cash', 'card', 'transfer', 'qris'] as $method)<option value="{{ $method }}" @selected(($filters['payment_method'] ?? '') === $method)>{{ strtoupper($method) }}</option>@endforeach</select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950">
                <button class="rounded-xl bg-neutral-950 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-950">Filter</button>
            </form>
        </div>

        <div class="grid gap-4 xl:grid-cols-[1.15fr_0.95fr]">
            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <div class="space-y-3">
                    @forelse ($sales as $sale)
                        <a href="{{ route('sales.index', array_filter($filters + ['sale' => $sale->sale_number])) }}" class="block rounded-2xl border px-4 py-3 {{ $selectedSale?->id === $sale->id ? 'border-neutral-950 bg-neutral-950 text-white dark:border-white dark:bg-white dark:text-neutral-950' : 'border-neutral-200 dark:border-neutral-800' }}">
                            <div class="flex items-center justify-between">
                                <div><p class="font-medium">{{ $sale->sale_number }}</p><p class="text-sm {{ $selectedSale?->id === $sale->id ? 'text-neutral-300 dark:text-neutral-700' : 'text-neutral-500 dark:text-neutral-400' }}">{{ $sale->customer?->name ?? 'Walk-in Customer' }} · {{ $sale->cashier->name }}</p></div>
                                <div class="text-right"><p class="font-medium">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</p><p class="text-sm {{ $selectedSale?->id === $sale->id ? 'text-neutral-300 dark:text-neutral-700' : 'text-neutral-500 dark:text-neutral-400' }}">{{ $sale->sold_at->format('d M Y H:i') }}</p></div>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">Belum ada penjualan.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                @if ($selectedSale)
                    <div class="flex items-center justify-between">
                        <div><h2 class="text-lg font-semibold text-neutral-950 dark:text-white">{{ $selectedSale->sale_number }}</h2><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $selectedSale->sold_at->format('d M Y H:i') }}</p></div>
                        <span class="rounded-full bg-neutral-100 px-3 py-1 text-xs uppercase tracking-[0.2em] text-neutral-700 dark:bg-neutral-800 dark:text-neutral-200">{{ strtoupper($selectedSale->payments->first()?->method ?? 'cash') }}</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @foreach ($selectedSale->items as $item)
                            <div class="flex items-center justify-between rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-800">
                                <div><p class="font-medium text-neutral-900 dark:text-white">{{ $item->product_name }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $item->quantity }} x Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</p></div>
                                <p class="font-medium text-neutral-900 dark:text-white">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 space-y-2 border-t border-neutral-200 pt-4 text-sm dark:border-neutral-800">
                        <div class="flex items-center justify-between"><span class="text-neutral-500 dark:text-neutral-400">Customer</span><span class="text-neutral-900 dark:text-white">{{ $selectedSale->customer?->name ?? 'Walk-in Customer' }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-neutral-500 dark:text-neutral-400">Cashier</span><span class="text-neutral-900 dark:text-white">{{ $selectedSale->cashier->name }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-neutral-500 dark:text-neutral-400">Total</span><span class="text-lg font-semibold text-neutral-900 dark:text-white">Rp {{ number_format((float) $selectedSale->total_amount, 0, ',', '.') }}</span></div>
                    </div>
                @else
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Pilih transaksi untuk melihat detail.</p>
                @endif
            </section>
        </div>
    </div>
</x-layouts::app>
