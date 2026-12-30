<div class="v-right-inner">
    <div class="v-right-top">
        <div class="v-welcome">
            <h2>Selamat Datang Kembali</h2>
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a></p>
        </div>
        <a href="{{ route('home') }}" class="v-back"><i class="bi bi-arrow-left"></i> Beranda</a>
    </div>

    {{-- Alert error --}}
    @if ($errors->any())
        <div class="v-alert" role="alert" aria-live="assertive">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @if ($loginError)
                    <strong>{{ $loginError }}</strong>
                @else
                    <strong>Periksa kembali data login Anda.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" wire:submit="authenticate" class="v-form" novalidate>
        @csrf
        <input type="hidden" name="captcha_hash" value="{{ $captchaHash }}">
        <div class="v-field">
            <label for="login-email">Email</label>
            <input type="email" name="email" id="login-email" wire:model.blur="email" class="v-input @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" autocomplete="email" required>
            @error('email') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="login-password">Password</label>
            <div style="position:relative;">
                <input type="password" name="password" id="login-password" wire:model="password" class="v-input @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" autocomplete="current-password" required style="padding-right:2.8rem;">
                <button type="button" data-toggle-password="login-password"
                        style="position:absolute;right:.7rem;top:50%;transform:translateY(-50%);border:0;background:none;color:#94a3b8;cursor:pointer;font-size:1.1rem;">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="login-captcha">Kode Verifikasi</label>
            <div class="v-captcha-row">
                <input type="text" name="captcha" id="login-captcha" wire:model="captcha" class="v-input @error('captcha') is-invalid @enderror"
                       placeholder="5 HURUF KAPITAL" maxlength="5" autocomplete="off" required
                       oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '')"
                       style="text-transform:uppercase; letter-spacing:.15em; font-weight:700;">
                <div class="v-captcha-box">
                    <img src="{{ $captchaSvg }}" alt="Captcha" class="v-captcha-img">
                    <button type="button" class="v-captcha-refresh" wire:click="refreshCaptcha" title="Muat kode baru">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
            </div>
            @error('captcha') <span class="v-error">{{ $message }}</span> @enderror
            <small class="v-hint">Masukkan 5 huruf kapital sesuai gambar di samping.</small>
        </div>

        <div class="v-meta">
            <label class="v-check"><input type="checkbox" name="remember" value="1" wire:model="remember"> Ingat saya</label>
            <a href="#" class="v-forgot">Lupa password?</a>
        </div>

        <button type="submit" class="v-submit" wire:loading.attr="disabled" wire:target="authenticate">
            <span wire:loading.remove wire:target="authenticate">
                <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
            </span>
            <span wire:loading wire:target="authenticate" role="status">
                <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Memproses login...
            </span>
        </button>
    </form>

    <div class="v-divider">Atau masuk dengan</div>

    <div class="v-social">
        <button type="button" class="v-social-btn">
            <svg viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Lanjutkan dengan Google
        </button>
    </div>
</div>