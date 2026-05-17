<x-layouts::app :title="__('Users')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        @include('pos.partials.flash')

        <div class="grid gap-4 xl:grid-cols-[0.9fr_1.4fr]">
            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <h1 class="text-2xl font-semibold text-neutral-950 dark:text-white">Tambah user</h1>
                <p class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">Buat akun admin atau cashier baru langsung dari panel admin.</p>
                <form action="{{ route('users.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input name="name" placeholder="Nama user" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                    <input name="email" type="email" placeholder="cashier@tokokita.com" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                    <select name="role" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required><option value="cashier">Cashier</option><option value="admin">Admin</option></select>
                    <input name="password" type="password" placeholder="Password" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                    <input name="password_confirmation" type="password" placeholder="Konfirmasi password" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-950" required>
                    <button class="rounded-xl bg-neutral-950 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-950">Simpan user</button>
                </form>
            </section>

            <section class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold text-neutral-950 dark:text-white">Akun aktif</h2><span class="text-sm text-neutral-500 dark:text-neutral-400">{{ $users->count() }} user</span></div>
                <div class="grid gap-3 md:grid-cols-2">
                    @foreach ($users as $user)
                        <div class="rounded-2xl border border-neutral-200 p-4 dark:border-neutral-800">
                            <div class="flex items-center justify-between">
                                <div><p class="font-medium text-neutral-900 dark:text-white">{{ $user->name }}</p><p class="text-sm text-neutral-500 dark:text-neutral-400">{{ $user->email }}</p></div>
                                <span class="rounded-full px-3 py-1 text-xs uppercase tracking-[0.18em] {{ $user->role === 'admin' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/50 dark:text-amber-200' : 'bg-sky-100 text-sky-700 dark:bg-sky-950/50 dark:text-sky-200' }}">{{ $user->role }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
