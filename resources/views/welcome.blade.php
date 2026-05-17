<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => 'POS MVP Starter'])
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(127,29,29,0.24),_transparent_20%),linear-gradient(180deg,_#0a0a0b_0%,_#111113_26%,_#161618_100%)] text-zinc-100">
        <header class="sticky top-0 z-20 border-b border-white/8 bg-black/50 backdrop-blur">
            <div class="mx-auto flex max-w-[1400px] items-center gap-4 px-4 py-4 lg:px-6">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-4">
                    <div class="flex size-10 items-center justify-center rounded-2xl bg-red-700 text-white shadow-sm shadow-red-950/40">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M7 10h10"></path>
                            <path d="M7 14h6"></path>
                            <path d="M6 4h12l1 16H5L6 4Z"></path>
                            <path d="M9 8a3 3 0 0 1 6 0"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xl font-semibold tracking-tight text-white">RakMerah</p>
                        <p class="text-xs text-zinc-400">Katalog produk toko</p>
                    </div>
                </a>

                <form method="GET" action="{{ route('home') }}" class="ml-auto hidden min-w-0 flex-1 items-center gap-4 lg:flex">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-5 top-1/2 size-5 -translate-y-1/2 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 1 0 3.473 9.765l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 8.5 3ZM4.5 8.5a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>
                        </svg>
                        <input name="search" value="{{ $filters['search'] }}" placeholder="Cari produk, SKU, atau kategori" class="h-12 w-full rounded-full border border-white/10 bg-white/5 pl-12 pr-4 text-base text-white outline-none transition placeholder:text-zinc-500 focus:border-red-500 focus:bg-white/8">
                    </div>
                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                </form>

                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/6 px-4 py-2.5 text-base font-medium text-white shadow-sm transition hover:border-red-500/60 hover:bg-red-600/10">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 2a3 3 0 0 0-3 3v1H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-1V5a3 3 0 0 0-3-3ZM8.5 6V5a1.5 1.5 0 1 1 3 0v1h-3Z" clip-rule="evenodd"/>
                    </svg>
                    Login
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-[1400px] px-4 py-6 lg:px-6">
            <section class="rounded-[2rem] border border-white/8 bg-white/4 p-5 shadow-[0_24px_80px_rgba(0,0,0,0.28)] lg:p-6">
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                        <div>
                            <span class="inline-flex rounded-full bg-red-700 px-3 py-1 text-sm font-semibold text-white">Produk yang dijual</span>
                            <h1 class="mt-3 max-w-4xl text-3xl font-semibold tracking-tight text-white lg:text-4xl">Temukan produk RakMerah dengan cepat dan lebih rapi.</h1>
                            <p class="mt-2 max-w-3xl text-base text-zinc-400">Jelajahi katalog produk aktif, cari berdasarkan nama atau SKU, lalu saring per kategori sesuai kebutuhan belanja.</p>
                        </div>

                        <div class="flex items-center gap-3 text-sm font-medium text-white">
                            <span class="rounded-full border border-white/10 bg-white/6 px-3 py-1.5">{{ $products->count() }} produk tampil</span>
                            <span class="rounded-full border border-white/10 bg-white/6 px-3 py-1.5">{{ $categories->count() }} kategori</span>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('home') }}" class="grid gap-4 xl:grid-cols-[1fr_360px]">
                        <div class="space-y-4">
                            <div class="lg:hidden">
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-5 top-1/2 size-5 -translate-y-1/2 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 1 0 3.473 9.765l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 8.5 3ZM4.5 8.5a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>
                                    </svg>
                                    <input name="search" value="{{ $filters['search'] }}" placeholder="Cari produk, SKU, atau kategori" class="h-12 w-full rounded-full border border-white/10 bg-white/5 pl-12 pr-4 text-base text-white outline-none transition placeholder:text-zinc-500 focus:border-red-500 focus:bg-white/8">
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('home', array_filter(['search' => $filters['search'], 'sort' => $filters['sort']])) }}" class="rounded-full border px-4 py-2 text-sm transition {{ $filters['category'] === '' ? 'border-red-600 bg-red-700 text-white' : 'border-white/10 bg-white/5 text-zinc-300 hover:border-red-500/60' }}">Semua</a>
                                @foreach ($categories as $category)
                                    <a href="{{ route('home', array_filter(['search' => $filters['search'], 'category' => $category->slug, 'sort' => $filters['sort']])) }}" class="rounded-full border px-4 py-2 text-sm transition {{ $filters['category'] === $category->slug ? 'border-red-600 bg-red-700 text-white' : 'border-white/10 bg-white/5 text-zinc-300 hover:border-red-500/60' }}">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <input type="hidden" name="search" value="{{ $filters['search'] }}">
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                            <select name="sort" onchange="this.form.submit()" class="h-12 w-full rounded-full border border-white/10 bg-white/5 px-5 text-sm text-zinc-200 outline-none transition focus:border-red-500">
                                <option value="recommended" @selected($filters['sort'] === 'recommended')>Rekomendasi</option>
                                <option value="price-low" @selected($filters['sort'] === 'price-low')>Harga termurah</option>
                                <option value="price-high" @selected($filters['sort'] === 'price-high')>Harga tertinggi</option>
                                <option value="stock-desc" @selected($filters['sort'] === 'stock-desc')>Stok terbanyak</option>
                            </select>
                        </div>
                    </form>
                </div>
            </section>

            <section class="mt-7">
                @if ($products->isEmpty())
                    <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white/80 px-8 py-16 text-center shadow-sm">
                        <h2 class="text-2xl font-semibold text-slate-950">Belum ada produk yang cocok.</h2>
                        <p class="mt-3 text-lg text-slate-500">Coba ubah pencarian atau pilih kategori lain.</p>
                    </div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($products as $product)
                            <article class="overflow-hidden rounded-[1.75rem] border border-white/8 bg-[#18181b] shadow-[0_18px_40px_rgba(0,0,0,0.28)] transition hover:-translate-y-1 hover:border-red-500/30">
                                <div class="relative flex aspect-[5/3] items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_#7f1d1d,_#2b0c0f_72%)]">
                                    <div class="absolute left-4 top-4 z-10 rotate-[-8deg] rounded-full bg-black/30 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.24em] text-red-200">Fresh pick</div>
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-black/10 to-transparent"></div>
                                    @else
                                        <div class="flex size-28 items-center justify-center rounded-[1.75rem] border border-white/10 bg-black/20 text-4xl font-semibold text-red-200 shadow-lg">
                                            {{ strtoupper(substr($product->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="absolute right-5 top-5 z-10 text-red-300">✦</div>
                                </div>

                                <div class="space-y-4 p-4">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="rounded-full bg-white/8 px-3 py-1 text-xs font-medium text-zinc-200">{{ $product->category?->name ?? 'Tanpa kategori' }}</span>
                                        <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-medium {{ $product->stock_on_hand <= 0 ? 'text-rose-300' : 'text-zinc-300' }}">
                                            {{ $product->stock_on_hand <= 0 ? 'Habis' : 'Tersedia' }}
                                        </span>
                                    </div>

                                    <div>
                                        <h3 class="text-xl font-semibold tracking-tight text-white">{{ $product->name }}</h3>
                                        <p class="mt-2 text-sm text-zinc-500">SKU {{ $product->sku }}</p>
                                    </div>

                                    <div>
                                        <p class="text-3xl font-semibold tracking-tight text-white">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-base text-zinc-400">Stok: {{ $product->stock_on_hand }} {{ $product->unit }}</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </main>
    </body>
</html>
