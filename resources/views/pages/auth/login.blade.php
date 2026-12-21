<x-layouts::auth :title="__('Masuk ke Akun')">
    <div class="flex flex-col gap-6">
        <!-- Header -->
        <div class="space-y-1.5 text-left">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0B0F19] dark:text-white">
                Masuk ke Akun KostHub
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                Akses dashboard kost, pantau tagihan kamar, atau kelola properti Anda di sekitar Unimal.
            </p>
        </div>

        <x-auth-session-status class="text-left" :status="session('status')" />

        @if ($teamInvitation)
            <x-team-invitation-alert :invitation="$teamInvitation" :action="__('Log in')" />
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.store') }}" data-loading-form class="flex flex-col gap-5">
            @csrf

            <flux:input
                name="email"
                :label="__('Alamat Email')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@unimal.ac.id"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Kata Sandi')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Masukkan kata sandi')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-xs font-bold end-0 text-blue-700 hover:text-blue-800 dark:text-blue-400" :href="route('password.request')" wire:navigate>
                        {{ __('Lupa kata sandi?') }}
                    </flux:link>
                @endif
            </div>

            <flux:checkbox name="remember" :label="__('Ingat saya di perangkat ini')" :checked="old('remember')" />

            <button
                type="submit"
                data-loading-text="Memproses..."
                class="w-full min-h-[44px] py-3 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition flex items-center justify-center gap-2"
                data-test="login-button"
            >
                <span>Masuk Sekarang</span>
            </button>
        </form>

        @if (Route::has('register'))
            <div class="text-center text-xs text-slate-600 dark:text-slate-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:text-blue-800 dark:text-blue-400 underline" wire:navigate>
                    Daftar di sini
                </a>
            </div>
        @endif
    </div>
</x-layouts::auth>
