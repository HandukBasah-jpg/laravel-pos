<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => 'POS MVP Starter'])
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,196,88,0.28),_transparent_22%),linear-gradient(180deg,_#fffaf0_0%,_#fffdfa_18%,_#ffffff_48%)] text-slate-950">
        <header class="sticky top-0 z-20 border-b border-amber-200/60 bg-white/88 backdrop-blur">
            <div class="mx-auto flex max-w-[1600px] items-center gap-4 px-5 py-5 lg:px-8">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-4">
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-950 text-white shadow-sm">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M7 10h10"></path>
                            <path d="M7 14h6"></path>
                            <path d="M6 4h12l1 16H5L6 4Z"></path>
                            <path d="M9 8a3 3 0 0 1 6 0"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-semibold tracking-tight text-slate-950">TokoKita POS</p>
                        <p class="text-sm text-slate-500">Katalog produk</p>
                    </div>
                </a>

                <form method="GET" action="{{ route('home') }}" class="ml-auto hidden min-w-0 flex-1 items-center gap-4 lg:flex">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-5 top-1/2 size-5 -translate-y-1/2 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 1 0 3.473 9.765l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 8.5 3ZM4.5 8.5a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>
                        </svg>
                        <input name="search" value="{{ $filters['search'] }}" placeholder="Cari produk, SKU, atau kategori" class="h-14 w-full rounded-full border border-amber-200 bg-slate-50/90 pl-14 pr-5 text-lg outline-none transition focus:border-amber-400 focus:bg-white">
                    </div>
                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                </form>

                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-lg font-medium text-slate-950 shadow-sm transition hover:border-amber-300 hover:bg-amber-50">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 2a3 3 0 0 0-3 3v1H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-1V5a3 3 0 0 0-3-3ZM8.5 6V5a1.5 1.5 0 1 1 3 0v1h-3Z" clip-rule="evenodd"/>
                    </svg>
                    Login
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-[1600px] px-5 py-8 lg:px-8">
            <section class="rounded-[2.25rem] border border-amber-200/70 bg-white/92 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.07)] lg:p-7">
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                        <div>
                            <span class="inline-flex rounded-full bg-amber-500 px-4 py-1.5 text-base font-semibold text-white">Produk yang dijual</span>
                            <h1 class="mt-4 max-w-4xl text-4xl font-semibold tracking-tight text-slate-950 lg:text-5xl">Katalog produk toko yang lebih bersih dan fokus.</h1>
                            <p class="mt-3 max-w-3xl text-xl text-slate-600">Temukan produk dengan cepat lewat pencarian, filter kategori, dan pengurutan yang lebih rapi.</p>
                        </div>

                        <div class="flex items-center gap-3 text-base font-medium text-slate-950">
                            <span class="rounded-full border border-slate-200 bg-white px-4 py-1.5">{{ $products->count() }} produk tampil</span>
                            <span class="rounded-full border border-slate-200 bg-white px-4 py-1.5">{{ $categories->count() }} kategori</span>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('home') }}" class="grid gap-4 xl:grid-cols-[1fr_360px]">
                        <div class="space-y-4">
                            <div class="lg:hidden">
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-5 top-1/2 size-5 -translate-y-1/2 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 1 0 3.473 9.765l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 8.5 3ZM4.5 8.5a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/>
                                    </svg>
                                    <input name="search" value="{{ $filters['search'] }}" placeholder="Cari produk, SKU, atau kategori" class="h-14 w-full rounded-full border border-amber-200 bg-slate-50/90 pl-14 pr-5 text-lg outline-none transition focus:border-amber-400 focus:bg-white">
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('home', array_filter(['search' => $filters['search'], 'sort' => $filters['sort']])) }}" class="rounded-full border px-6 py-3 text-lg transition {{ $filters['category'] === '' ? 'border-amber-500 bg-amber-500 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-amber-300' }}">Semua</a>
                                @foreach ($categories as $category)
                                    <a href="{{ route('home', array_filter(['search' => $filters['search'], 'category' => $category->slug, 'sort' => $filters['sort']])) }}" class="rounded-full border px-6 py-3 text-lg transition {{ $filters['category'] === $category->slug ? 'border-amber-500 bg-amber-500 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-amber-300' }}">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <input type="hidden" name="search" value="{{ $filters['search'] }}">
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                            <select name="sort" onchange="this.form.submit()" class="h-14 w-full rounded-full border border-slate-200 bg-white px-6 text-lg text-slate-700 outline-none transition focus:border-amber-400">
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
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($products as $product)
                            <article class="overflow-hidden rounded-[2rem] border border-amber-200/70 bg-white shadow-[0_15px_35px_rgba(15,23,42,0.06)] transition hover:-translate-y-1 hover:shadow-[0_24px_45px_rgba(15,23,42,0.09)]">
                                <div class="relative flex aspect-[5/3] items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_#fff8df,_#ffd95a_72%)]">
                                    <div class="absolute left-5 top-5 rotate-[-8deg] rounded-full bg-white/55 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Fresh pick</div>
                                    <div class="flex size-36 items-center justify-center rounded-[2rem] border border-white/70 bg-white/90 text-5xl font-semibold text-amber-600 shadow-lg">
                                        {{ strtoupper(substr($product->name, 0, 2)) }}
                                    </div>
                                    <div class="absolute right-6 top-6 text-amber-500">✦</div>
                                </div>

                                <div class="space-y-4 p-5">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ $product->category?->name ?? 'Tanpa kategori' }}</span>
                                        <span class="rounded-full border border-slate-200 px-3 py-1 text-sm font-medium {{ $product->stock_on_hand <= 0 ? 'text-rose-600' : 'text-slate-700' }}">
                                            {{ $product->stock_on_hand <= 0 ? 'Habis' : 'Tersedia' }}
                                        </span>
                                    </div>

                                    <div>
                                        <h3 class="text-2xl font-semibold tracking-tight text-slate-950">{{ $product->name }}</h3>
                                        <p class="mt-3 text-base text-slate-400">SKU {{ $product->sku }}</p>
                                    </div>

                                    <div>
                                        <p class="text-4xl font-semibold tracking-tight text-slate-950">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</p>
                                        <p class="mt-2 text-xl text-slate-500">Stok: {{ $product->stock_on_hand }} {{ $product->unit }}</p>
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
