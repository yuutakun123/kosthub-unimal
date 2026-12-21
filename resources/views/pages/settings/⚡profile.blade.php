<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profil Saya')" :subheading="__('Perbarui nama akun dan alamat email Anda')">
        @php
            $user = auth()->user();
        @endphp
        <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-lg shadow-sm">
                    {{ $user->initials() }}
                </div>
                <div>
                    <h4 class="font-extrabold text-slate-900 text-base leading-tight">{{ $user->name }}</h4>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : ($user->isPemilik() ? 'bg-amber-100 text-amber-800' : ($user->gender === 'putra' ? 'bg-sky-100 text-sky-800' : 'bg-pink-100 text-pink-800')) }}">
                            {{ $user->isAdmin() ? '🛡️ Super Admin' : ($user->isPemilik() ? '🏢 Pemilik Properti Kost' : ($user->gender === 'putra' ? '👦 Pencari Kost Putra' : '🧕 Pencari Kost Putri')) }}
                        </span>
                        @if($user->isPenghuni() && $user->currentRoom)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                🏡 Penghuni {{ $user->currentRoom->nomor_kamar }} ({{ $user->currentRoom->kost->nama_kost }})
                            </span>
                        @elseif($user->isPencari())
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">
                                🔍 Mode Pencari Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="text-xs text-slate-400 sm:text-right shrink-0">
                Terdaftar: <span class="font-semibold text-slate-600">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
            </div>
        </div>

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" :label="__('Nama Lengkap')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Alamat Email')" type="email" required autocomplete="email" />
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Simpan Perubahan') }}
                    </flux:button>
                </div>
            </div>
        </form>

        <livewire:pages::settings.delete-user-form />
    </x-pages::settings.layout>
</section>
