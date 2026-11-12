<?php

namespace App\Livewire\Account;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Security - SIPANDU')]
class Settings extends Component
{
    public function boot(): void
    {
        abort_unless(auth()->check(), 401);
    }

    public string $currentPassword = '';

    public string $password = '';

    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'currentPassword' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function save(): void
    {
        $user = auth()->user();
        $throttleKey = 'password-update:'.($user?->id ?? request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'currentPassword' => "Terlalu banyak percobaan ubah kata sandi. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        try {
            $validated = $this->validate();
        } catch (ValidationException $e) {
            RateLimiter::hit($throttleKey, 300);
            throw $e;
        }

        RateLimiter::clear($throttleKey);
        Gate::authorize('update', $user);
        $user->update(['password' => $validated['password']]);
        request()->session()->regenerate();
        $this->reset();
        session()->flash('success', 'Kata sandi berhasil diperbarui.');
    }

    public function render(): View
    {
        return view('livewire.account.settings');
    }
}
