<main class="login-wrapper auth-page">
    <div class="login-card auth-card auth-card-register">
        @include('livewire.auth.partials.intro-panel')

        <section class="auth-form-panel" aria-labelledby="auth-title">
            <div class="auth-form-content">
                <a href="{{ route('home') }}" class="auth-mobile-brand">
                    <img src="{{ $systemSettings->logoUrl() }}" alt="">
                    <span>{{ $systemSettings->app_name }}</span>
                </a>
                <span class="auth-eyebrow">PENDAFTARAN PEMOHON</span>
                <h1 id="auth-title" class="login-title">Buat akun {{ $systemSettings->app_name }}</h1>
                <p class="login-subtitle">Daftarkan diri untuk mulai mengurus perizinan secara online.</p>

                <form wire:submit="register" class="auth-form" novalidate>
                    <div class="login-form-group">
                        <label for="name" class="login-form-label">Nama lengkap <span class="text-danger">*</span></label>
                        <div class="login-input-group">
                            <i class="bi bi-person input-icon" aria-hidden="true"></i>
                            <input type="text" id="name" wire:model="name" class="login-input @error('name') is-invalid @enderror" placeholder="Nama sesuai identitas" autocomplete="name" required aria-describedby="name-error">
                        </div>
                        @error('name') <span id="name-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="email" class="login-form-label">Email <span class="text-danger">*</span></label>
                        <div class="login-input-group">
                            <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                            <input type="email" id="email" wire:model="email" class="login-input @error('email') is-invalid @enderror" placeholder="nama@email.com" autocomplete="email" required aria-describedby="email-error">
                        </div>
                        @error('email') <span id="email-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="phone" class="login-form-label">Nomor telepon <span class="auth-optional">Opsional</span></label>
                        <div class="login-input-group">
                            <i class="bi bi-telephone input-icon" aria-hidden="true"></i>
                            <input type="tel" id="phone" wire:model="phone" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="login-input @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" autocomplete="tel" aria-describedby="phone-error">
                        </div>
                        @error('phone') <span id="phone-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="nik" class="login-form-label">NIK <span class="text-danger">*</span></label>
                        <div class="login-input-group">
                            <i class="bi bi-person-vcard input-icon" aria-hidden="true"></i>
                            <input type="text" id="nik" wire:model="nik" inputmode="numeric" pattern="[0-9]*" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="login-input @error('nik') is-invalid @enderror" placeholder="16 digit NIK" required aria-describedby="nik-error">
                        </div>
                        @error('nik') <span id="nik-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="auth-register-grid">
                        <div class="login-form-group">
                            <label for="tempat_lahir" class="login-form-label">Tempat lahir <span class="text-danger">*</span></label>
                            <input type="text" id="tempat_lahir" wire:model="tempat_lahir" class="login-input auth-input-plain @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Padang Aro" required aria-describedby="tempat-lahir-error">
                            @error('tempat_lahir') <span id="tempat-lahir-error" class="auth-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="login-form-group">
                            <label for="tanggal_lahir" class="login-form-label">Tanggal lahir <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_lahir" wire:model="tanggal_lahir" max="{{ now()->toDateString() }}" class="login-input auth-input-plain @error('tanggal_lahir') is-invalid @enderror" required aria-describedby="tanggal-lahir-error">
                            @error('tanggal_lahir') <span id="tanggal-lahir-error" class="auth-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="login-form-group">
                        <label for="jenis_kelamin" class="login-form-label">Jenis kelamin <span class="text-danger">*</span></label>
                        <select id="jenis_kelamin" wire:model="jenis_kelamin" class="login-input auth-input-plain @error('jenis_kelamin') is-invalid @enderror" required aria-describedby="jenis-kelamin-error">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <span id="jenis-kelamin-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <label for="alamat" class="login-form-label">Alamat lengkap <span class="text-danger">*</span></label>
                        <textarea id="alamat" wire:model="alamat" rows="3" class="login-input auth-input-plain @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat lengkap" required aria-describedby="alamat-error"></textarea>
                        @error('alamat') <span id="alamat-error" class="auth-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="login-form-group">
                        <x-photo-picker input-id="register-photo" label="Foto Profil (Opsional)" :photo-url="$foto ? $foto->temporaryUrl() : null" avatar-alt="Foto profil akun" />
                    </div>

                    <div class="auth-register-grid">
                        <div class="login-form-group">
                            <label for="password" class="login-form-label">Kata sandi</label>
                            <div class="login-input-group">
                                <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                                <input type="password" id="password" wire:model="password" class="login-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" autocomplete="new-password" required aria-describedby="password-hint password-error">
                            </div>
                            <small id="password-hint" class="text-muted">Minimal 8 karakter, dengan huruf besar, huruf kecil, dan angka.</small>
                            @error('password') <span id="password-error" class="auth-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="login-form-group">
                            <label for="password_confirmation" class="login-form-label">Ulangi kata sandi</label>
                            <div class="login-input-group">
                                <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                                <input type="password" id="password_confirmation" wire:model="password_confirmation" class="login-input" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="login-form-group">
                        <label for="register-captcha" class="login-form-label">Kode Keamanan (Huruf Kapital) <span class="text-danger">*</span></label>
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
                                id="register-captcha"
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

                    <button type="submit" class="btn-login" wire:loading.attr="disabled" wire:target="register">
                        <span wire:loading.remove wire:target="register">Buat akun</span>
                        <span wire:loading wire:target="register">Membuat akun...</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="login-footer-text">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                </p>
            </div>
        </section>
    </div>
</main>
