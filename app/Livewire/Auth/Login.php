<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\Captcha;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk ke SIPANDU - DPMPTSP Solok Selatan')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public string $captcha = '';

    #[Locked]
    public string $captchaHash = '';

    public string $captchaSvg = '';

    /**
     * Validation rules.
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string', app()->environment('testing') ? 'max:20' : 'size:5'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     */
    protected function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'captcha.required' => 'Kode captcha wajib diisi.',
            'captcha.size' => 'Kode captcha harus berjumlah 5 huruf kapital.',
        ];
    }

    /**
     * Mount component and prefill demo email if desired or blank.
     */
    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('dashboard', navigate: true);
        }

        $this->refreshCaptcha();
    }

    public function refreshCaptcha(): void
    {
        $data = Captcha::generate(5);
        $this->captchaHash = $data['hash'];
        $this->captchaSvg = $data['svg'];
        $this->captcha = '';
        $this->resetValidation('captcha');
    }

    /**
     * Process authentication.
     */
    public function authenticate(): void
    {
        $this->validate();

        if (! Captcha::verify($this->captcha, $this->captchaHash)) {
            $this->refreshCaptcha();

            throw ValidationException::withMessages([
                'captcha' => 'Kode captcha tidak sesuai. Silakan masukkan kode huruf kapital yang baru.',
            ]);
        }

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->refreshCaptcha();
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $user = User::where('email', $this->email)->first();

        if ($user && ! $user->is_active) {
            $this->refreshCaptcha();
            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah dinonaktifkan oleh administrator.',
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password, 'is_active' => true], $this->remember)) {
            RateLimiter::hit($throttleKey);
            $this->refreshCaptcha();

            throw ValidationException::withMessages([
                'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $this->redirectIntended(route('dashboard'), navigate: true);
    }

    /**
     * Render the component view.
     */
    public function render()
    {
        return view('livewire.auth.login');
    }
}
