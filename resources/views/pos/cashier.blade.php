<x-layouts.cashier :title="__('Cashier')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="grid gap-4 xl:grid-cols-[1.45fr_0.95fr]">
            <section class="rounded-3xl border border-slate-800 bg-slate-950 p-5 shadow-sm">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.24em] text-slate-400">Cashier workspace</p>
                        <h1 class="mt-1 text-3xl font-semibold text-white">Checkout flow ala project Next.js sudah dipindah ke Laravel.</h1>
                    </div>
                    <div class="text-sm text-slate-300">{{ $products->count() }} produk aktif</div>
                </div>

                <form action="{{ route('cashier.store') }}" method="POST" id="cashier-form" class="mt-6 grid gap-4 lg:grid-cols-[1.15fr_0.85fr]">
                    @csrf
                    <div class="space-y-4">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <input id="product-search" type="search" placeholder="Cari produk berdasarkan nama atau SKU" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                        </div>
                        <div id="product-grid" class="grid gap-3 md:grid-cols-2">
                            @foreach ($products as $product)
                                <button type="button" class="product-card rounded-2xl border border-white/10 bg-white/5 p-4 text-left transition hover:border-amber-400/60" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-sku="{{ $product->sku }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_on_hand }}" data-unit="{{ $product->unit }}">
                                    <div class="flex items-start justify-between gap-4">
                                        <div><div class="font-medium text-white">{{ $product->name }}</div><div class="mt-1 text-xs uppercase tracking-[0.18em] text-slate-400">{{ $product->sku }}</div></div>
                                        <span class="rounded-full px-3 py-1 text-xs {{ $product->stock_on_hand <= $product->low_stock_threshold ? 'bg-rose-500/20 text-rose-100' : 'bg-emerald-500/20 text-emerald-100' }}">{{ $product->stock_on_hand <= 0 ? 'Habis' : $product->stock_on_hand.' '.$product->unit }}</span>
                                    </div>
                                    <div class="mt-5 flex items-center justify-between"><span class="text-lg font-semibold text-amber-300">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</span><span class="text-sm text-slate-400">Tambah</span></div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between"><h2 class="text-lg font-semibold text-white">Current Cart</h2><span id="cart-count" class="text-sm text-slate-300">0 item</span></div>
                            <div id="cart-empty" class="mt-6 rounded-2xl border border-dashed border-white/10 px-4 py-8 text-center text-sm text-slate-400">Cart masih kosong.</div>
                            <div id="cart-items" class="mt-4 space-y-3"></div>
                            <div id="items-inputs"></div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="space-y-3">
                                <input name="customer_name" placeholder="Nama customer opsional" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                                <select name="payment_method" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white" required><option value="cash">Cash</option><option value="card">Card</option><option value="transfer">Transfer</option><option value="qris">QRIS</option></select>
                                <input name="amount_paid" id="amount-paid" type="number" min="0" step="0.01" placeholder="Jumlah bayar" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500" required>
                                <textarea name="notes" placeholder="Catatan transaksi" class="w-full rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500"></textarea>
                            </div>
                            <div class="mt-5 space-y-2 text-sm text-slate-300">
                                <div class="flex items-center justify-between"><span>Total item</span><span id="summary-items">0</span></div>
                                <div class="flex items-center justify-between"><span>Total belanja</span><span id="summary-total">Rp 0</span></div>
                                <div class="flex items-center justify-between"><span>Kembalian</span><span id="summary-change">Rp 0</span></div>
                            </div>
                            <button class="mt-5 w-full rounded-xl bg-amber-400 px-4 py-3 text-sm font-semibold text-slate-950">Checkout sekarang</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Recent cashier sales</h2><span class="text-sm text-neutral-500 dark:text-neutral-400">Transaksi terbaru</span></div>
                <div class="space-y-3">
                    @foreach ($recentSales as $sale)
                        <div class="rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-800">
                            <div class="flex items-center justify-between">
                                <div><p class="font-medium text-neutral-900 dark:text-white">{{ $sale->sale_number }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $sale->customer?->name ?? 'Walk-in Customer' }}</p></div>
                                <div class="text-right"><p class="font-medium text-neutral-900 dark:text-white">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $sale->cashier->name }}</p></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <script>
        (() => {
            const products = Array.from(document.querySelectorAll('.product-card')).map((element) => ({
                id: element.dataset.id,
                name: element.dataset.name,
                sku: element.dataset.sku,
                price: Number(element.dataset.price),
                stock: Number(element.dataset.stock),
                unit: element.dataset.unit,
                element,
            }));
            const cart = new Map();
            const searchInput = document.getElementById('product-search');
            const cartItems = document.getElementById('cart-items');
            const cartEmpty = document.getElementById('cart-empty');
            const itemsInputs = document.getElementById('items-inputs');
            const cartCount = document.getElementById('cart-count');
            const summaryItems = document.getElementById('summary-items');
            const summaryTotal = document.getElementById('summary-total');
            const summaryChange = document.getElementById('summary-change');
            const amountPaidInput = document.getElementById('amount-paid');
            const formatCurrency = (value) => `Rp ${new Intl.NumberFormat('id-ID').format(value)}`;

            function syncHiddenInputs() {
                itemsInputs.innerHTML = '';
                Array.from(cart.values()).forEach((item, index) => {
                    itemsInputs.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${index}][product_id]" value="${item.id}"><input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">`);
                });
            }

            function renderCart() {
                const items = Array.from(cart.values());
                const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);
                const total = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const paid = Number(amountPaidInput.value || 0);
                const change = Math.max(0, paid - total);
                cartCount.textContent = `${totalItems} item`;
                summaryItems.textContent = totalItems;
                summaryTotal.textContent = formatCurrency(total);
                summaryChange.textContent = formatCurrency(change);
                cartEmpty.style.display = items.length ? 'none' : 'block';
                cartItems.innerHTML = items.map((item) => `<div class="rounded-2xl border border-white/10 bg-slate-900/70 p-3"><div class="flex items-start justify-between gap-3"><div><div class="font-medium text-white">${item.name}</div><div class="text-xs uppercase tracking-[0.18em] text-slate-500">${item.sku}</div></div><button type="button" data-remove="${item.id}" class="text-sm text-rose-300">Hapus</button></div><div class="mt-3 flex items-center justify-between"><span class="text-sm text-slate-400">${formatCurrency(item.price)}</span><div class="flex items-center gap-2"><button type="button" data-decrease="${item.id}" class="rounded-lg border border-white/10 px-2 py-1 text-white">-</button><span class="min-w-8 text-center text-white">${item.quantity}</span><button type="button" data-increase="${item.id}" class="rounded-lg border border-white/10 px-2 py-1 text-white">+</button></div></div></div>`).join('');
                syncHiddenInputs();
                cartItems.querySelectorAll('[data-remove]').forEach((button) => button.addEventListener('click', () => { cart.delete(button.dataset.remove); renderCart(); }));
                cartItems.querySelectorAll('[data-decrease]').forEach((button) => button.addEventListener('click', () => updateQuantity(button.dataset.decrease, -1)));
                cartItems.querySelectorAll('[data-increase]').forEach((button) => button.addEventListener('click', () => updateQuantity(button.dataset.increase, 1)));
            }

            function updateQuantity(productId, diff) {
                const item = cart.get(productId);
                const product = products.find((entry) => entry.id === productId);
                if (!item || !product) return;
                const nextQuantity = Math.min(product.stock, Math.max(0, item.quantity + diff));
                if (nextQuantity <= 0) cart.delete(productId);
                else { item.quantity = nextQuantity; cart.set(productId, item); }
                renderCart();
            }

            products.forEach((product) => {
                product.element.addEventListener('click', () => {
                    if (product.stock <= 0) return;
                    const current = cart.get(product.id);
                    if (current) { current.quantity = Math.min(product.stock, current.quantity + 1); cart.set(product.id, current); }
                    else { cart.set(product.id, { ...product, quantity: 1 }); }
                    renderCart();
                });
            });

            searchInput.addEventListener('input', () => {
                const term = searchInput.value.trim().toLowerCase();
                products.forEach((product) => {
                    const visible = [product.name, product.sku].some((value) => value.toLowerCase().includes(term));
                    product.element.style.display = visible ? '' : 'none';
                });
            });

            amountPaidInput.addEventListener('input', renderCart);
            renderCart();
        })();
    </script>
</x-layouts.cashier>
