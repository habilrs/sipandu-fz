<div class="v-right-inner">
    <div class="v-right-top">
        <div class="v-welcome">
            <h2>Buat Akun Baru</h2>
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
        <a href="{{ route('home') }}" class="v-back"><i class="bi bi-arrow-left"></i> Beranda</a>
    </div>

    @if ($errors->any())
        <div class="v-alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Data belum lengkap</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form wire:submit="register" class="v-form" novalidate>
        <div class="v-field">
            <label for="reg-name">Nama Lengkap</label>
            <input type="text" id="reg-name" wire:model.blur="name" class="v-input @error('name') is-invalid @enderror"
                   placeholder="Nama sesuai KTP" required>
            @error('name') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="reg-email">Email</label>
            <input type="email" id="reg-email" wire:model.blur="email" class="v-input @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" autocomplete="email" required>
            @error('email') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="reg-nik">NIK</label>
            <input type="text" id="reg-nik" wire:model.blur="nik" class="v-input @error('nik') is-invalid @enderror"
                   placeholder="16 digit NIK" maxlength="16" inputmode="numeric" required
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            @error('nik') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="reg-phone">Nomor WhatsApp <span style="color:var(--v-muted);font-weight:500;">(opsional)</span></label>
            <input type="text" id="reg-phone" wire:model.blur="phone" class="v-input @error('phone') is-invalid @enderror"
                   placeholder="08xxxxxxxxxx" inputmode="numeric"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            @error('phone') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="v-field">
                <label for="reg-ttl">Tempat Lahir</label>
                <input type="text" id="reg-ttl" wire:model.blur="tempat_lahir" class="v-input @error('tempat_lahir') is-invalid @enderror"
                       placeholder="Kota kelahiran" required>
                @error('tempat_lahir') <span class="v-error">{{ $message }}</span> @enderror
            </div>
            <div class="v-field">
                <label for="reg-tgl">Tanggal Lahir</label>
                <input type="date" id="reg-tgl" wire:model.blur="tanggal_lahir" class="v-input @error('tanggal_lahir') is-invalid @enderror"
                       max="{{ now()->toDateString() }}" required>
                @error('tanggal_lahir') <span class="v-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="v-field">
            <label for="reg-jk">Jenis Kelamin</label>
            <select id="reg-jk" wire:model.blur="jenis_kelamin" class="v-input @error('jenis_kelamin') is-invalid @enderror" required>
                <option value="">— Pilih —</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            @error('jenis_kelamin') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="reg-alamat">Alamat Lengkap</label>
            <textarea id="reg-alamat" wire:model.blur="alamat" class="v-input @error('alamat') is-invalid @enderror"
                      rows="3" placeholder="Jalan, desa, kecamatan, kabupaten" required></textarea>
            @error('alamat') <span class="v-error">{{ $message }}</span> @enderror
        </div>

        <div class="v-field">
            <label for="reg-foto">Foto Profil <span style="color:var(--v-muted);font-weight:500;">(opsional)</span></label>
            <input type="file" id="reg-foto" wire:model="foto" class="v-input" accept="image/jpeg,image/png,image/webp">
            @error('foto') <span class="v-error">{{ $message }}</span> @enderror
            <small class="v-hint">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="v-field">
                <label for="reg-pw">Kata Sandi</label>
                <input type="password" id="reg-pw" wire:model="password" class="v-input @error('password') is-invalid @enderror"
                       placeholder="Min. 8 karakter" autocomplete="new-password" data-pw-strength required>
                <div class="v-pw-meter" data-pw-meter><span></span><span></span><span></span><span></span></div>
                <small class="v-hint">Huruf besar, huruf kecil, dan angka.</small>
                @error('password') <span class="v-error">{{ $message }}</span> @enderror
            </div>
            <div class="v-field">
                <label for="reg-pw2">Konfirmasi Kata Sandi</label>
                <input type="password" id="reg-pw2" wire:model="password_confirmation" class="v-input @error('password_confirmation') is-invalid @enderror"
                       placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                @error('password_confirmation') <span class="v-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="v-field">
            <label for="reg-captcha">Kode Verifikasi</label>
            <div class="v-captcha-row">
                <input type="text" id="reg-captcha" wire:model="captcha" class="v-input @error('captcha') is-invalid @enderror"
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
        </div>

        <button type="submit" class="v-submit" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="register"><i class="bi bi-person-plus"></i> Daftar Sekarang</span>
            <span wire:loading wire:target="register"><span class="spinner-border spinner-border-sm"></span> Mendaftarkan...</span>
        </button>
    </form>
</div>