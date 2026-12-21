<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <flux:navlist aria-label="{{ __('Settings') }}">
            <flux:navlist.item :href="route('profile.edit')" wire:navigate>
                <div class="flex items-center gap-2">
                    <span>👤</span>
                    <span>{{ __('Profil Saya') }}</span>
                </div>
            </flux:navlist.item>
            <flux:navlist.item :href="route('security.edit')" wire:navigate>
                <div class="flex items-center gap-2">
                    <span>🔑</span>
                    <span>{{ __('Ubah Kata Sandi') }}</span>
                </div>
            </flux:navlist.item>
            <flux:navlist.item :href="route('appearance.edit')" wire:navigate>
                <div class="flex items-center gap-2">
                    <span>🎨</span>
                    <span>{{ __('Tema & Tampilan') }}</span>
                </div>
            </flux:navlist.item>
            <flux:navlist.item :href="route('dashboard')">
                <div class="flex items-center gap-2 text-indigo-600 font-bold">
                    <span>↩️</span>
                    <span>{{ __('Kembali ke Dashboard') }}</span>
                </div>
            </flux:navlist.item>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        <flux:heading>{{ $heading ?? '' }}</flux:heading>
        <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
