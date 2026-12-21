<x-layouts::auth :title="__('Daftar Akun Baru')">
    <div class="flex flex-col gap-6">
        <div class="space-y-1.5 text-left">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0B0F19] dark:text-white">
                Daftar Akun KostHub
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                Buat akun Pencari Kost atau Pemilik Kost untuk mulai menggunakan layanan KostHub Unimal.
            </p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" data-loading-form class="flex flex-col gap-4">
            @csrf

            <flux:input
                name="name"
                :label="__('Nama Lengkap')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap sesuai identitas"
            />

            <flux:input
                name="email"
                :label="__('Alamat Email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="nama@unimal.ac.id"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Daftar Sebagai
                    </label>
                    <select id="role" name="role" required
                            class="w-full min-h-[42px] text-sm px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-[#0B0F19] dark:text-white">
                        <option value="pencari" {{ old('role', 'pencari') === 'pencari' ? 'selected' : '' }}>Pencari / Penghuni Kost</option>
                        <option value="pemilik" {{ old('role') === 'pemilik' ? 'selected' : '' }}>Pemilik Kost</option>
                    </select>
                    @error('role')
                        <p class="text-xs text-rose-700 dark:text-rose-400 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Kategori Syariah
                    </label>
                    <select id="gender" name="gender" required
                            class="w-full min-h-[42px] text-sm px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#111622] text-[#0B0F19] dark:text-white">
                        <option value="putra" {{ old('gender', 'putra') === 'putra' ? 'selected' : '' }}>Putra (Mahasiswa)</option>
                        <option value="putri" {{ old('gender') === 'putri' ? 'selected' : '' }}>Putri (Mahasiswi)</option>
                    </select>
                    @error('gender')
                        <p class="text-xs text-rose-700 dark:text-rose-400 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <flux:input
                name="password"
                :label="__('Kata Sandi')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Minimal 8 karakter')"
                viewable
            />

            <flux:input
                name="password_confirmation"
                :label="__('Konfirmasi Kata Sandi')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Ulangi kata sandi')"
                viewable
            />

            <button
                type="submit"
                data-loading-text="Membuat akun..."
                class="w-full min-h-[44px] mt-2 py-3 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition flex items-center justify-center gap-2"
                data-test="register-button"
            >
                <span>Buat Akun KostHub</span>
            </button>
        </form>

        <div class="text-center text-xs text-slate-600 dark:text-slate-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:text-blue-800 dark:text-blue-400 underline" wire:navigate>
                Masuk di sini
            </a>
        </div>
    </div>
</x-layouts::auth>
