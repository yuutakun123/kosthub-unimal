<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use App\Models\Billing;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        $user = Auth::user();

        // Cegah penghuni menghapus akun jika masih memiliki tagihan yang belum lunas
        $unpaidCount = Billing::where('user_id', $user->id)
            ->where('status', 'belum_lunas')
            ->count();

        if ($unpaidCount > 0) {
            throw ValidationException::withMessages([
                'password' => ["Akun tidak dapat dihapus karena Anda masih memiliki {$unpaidCount} tagihan kost yang belum lunas. Harap lunasi seluruh tagihan Anda terlebih dahulu."],
            ]);
        }

        // Cegah penghuni menghapus akun jika masih aktif menempati kamar kost
        if ($user->isPenghuni()) {
            throw ValidationException::withMessages([
                'password' => ['Akun tidak dapat dihapus selama Anda masih terdaftar menghuni kamar kost. Silakan lakukan proses Check-Out terlebih dahulu dari dashboard penghuni.'],
            ]);
        }

        tap($user, $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
    <form method="POST" wire:submit="deleteUser" class="space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Are you sure you want to delete your account?') }}</flux:heading>

            <flux:subheading>
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </flux:subheading>
        </div>

        <flux:input wire:model="password" :label="__('Password')" type="password" viewable />

        <div class="flex justify-end space-x-2 rtl:space-x-reverse">
            <flux:modal.close>
                <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
            </flux:modal.close>

            <flux:button variant="danger" type="submit" data-test="confirm-delete-user-button">
                {{ __('Delete account') }}
            </flux:button>
        </div>
    </form>
</flux:modal>
