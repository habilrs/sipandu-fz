<main class="login-wrapper auth-page">
    <div class="login-card auth-card">
        @include('livewire.auth.partials.intro-panel')

        <section class="auth-form-panel" aria-labelledby="auth-title">
            <div class="auth-form-content">
                <a href="{{ route('home') }}" class="auth-mobile-brand">
                    <img src="{{ $systemSettings->logoUrl() }}" alt="">
                    <span>{{ $systemSettings->app_name }}</span>
                </a>
                <span class="auth-eyebrow">AKUN PEMOHON</span>
                <h1 id="auth-title" class="login-title">Masuk ke {{ $systemSettings->app_name }}</h1>
                <p class="login-subtitle">Gunakan akun Anda untuk mengajukan dan memantau perizinan.</p>

                @if ($errors->any())
                    <div class="auth-error-summary" role="alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <span>Periksa kembali email atau kata sandi yang Anda masukkan.</span>
                    </div>
                @endif

                <form wire:submit="authenticate" class="auth-form" novalidate>
                    <div class="login-form-group">
                        <label for="email" class="login-form-label">Email</label>
                        <div class="login-input-group">
                            <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                            <input type="email" id="email" wire:model="email" class="login-input @error('email') is-invalid @enderror" placeholder="nama@email.com" autocomplete="email" required aria-describedby="email-error">
                        </div>
                        @error('email') <span id="email-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="password" class="login-form-label">Kata sandi</label>
                        <div class="login-input-group">
                            <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                            <input type="password" id="password" wire:model="password" class="login-input login-input-password @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" autocomplete="current-password" required aria-describedby="password-error">
                            <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password') <span id="password-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="captcha" class="login-form-label">Kode Keamanan (Huruf Kapital)</label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ $captchaSvg }}" alt="Kode Keamanan Captcha" style="height: 44px; border-radius: 8px; border: 1px solid #cbd5e1; display: block;">
                            <button type="button" wire:click="refreshCaptcha" class="btn btn-light border d-inline-flex align-items-center justify-content-center" style="height: 44px; width: 44px; border-radius: 8px;" title="Ganti kode captcha" aria-label="Ganti kode captcha">
                                <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="login-input-group">
                            <i class="bi bi-shield-check input-icon" aria-hidden="true"></i>
                            <input
                                type="text"
                                id="captcha"
                                wire:model="captcha"
                                maxlength="5"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '')"
                                class="login-input @error('captcha') is-invalid @enderror"
                                placeholder="MASUKKAN 5 HURUF KAPITAL"
                                autocomplete="off"
                                style="text-transform: uppercase; letter-spacing: 0.16em; font-weight: 700;"
                                required
                                aria-describedby="captcha-error"
                            >
                        </div>
                        @error('captcha') <span id="captcha-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-options">
                        <label class="custom-control-label" for="rememberMe">
                            <input type="checkbox" wire:model="remember" class="custom-checkbox-input" id="rememberMe">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-login" id="btn-submit" wire:loading.attr="disabled" wire:target="authenticate">
                        <span wire:loading.remove wire:target="authenticate">Masuk</span>
                        <span wire:loading wire:target="authenticate">Memeriksa akun...</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="login-footer-text">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pemohon</a>
                </p>
            </div>
        </section>
    </div>
</main>
