<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-950 text-white">
        <div class="min-h-screen">
            <header class="border-b border-white/10 bg-slate-950/95 backdrop-blur">
                <div class="mx-auto flex max-w-[1600px] items-center justify-between gap-4 px-6 py-4 lg:px-8">
                    <div>
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Cashier Workspace</p>
                        <h1 class="text-lg font-semibold text-white">{{ $title ?? 'Cashier' }}</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400">{{ auth()->user()->email }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 transition hover:bg-white/5">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1600px] px-6 py-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>

        @fluxScripts
    </body>
</html>
