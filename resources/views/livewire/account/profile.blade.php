<div>
    <div class="page-header">
        <h1 class="page-title">Profil</h1>
        <p class="page-subtitle">Perbarui informasi akun Anda.</p>
    </div>
    <div class="table-card-custom p-4">
        <form wire:submit="save" class="row g-3">
            <div class="col-12">
                <x-photo-picker input-id="profile-photo" label="Foto Profil" :photo-url="$foto ? $foto->temporaryUrl() : (auth()->user()->foto ? route('users.photo', auth()->user()) : null)" :avatar-alt="'Foto profil '.$name" />
                @if($foto)
                    <div class="profile-photo-save-reminder" role="status" aria-live="polite">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <span>Foto sudah dipilih. Klik <strong>Simpan Profil</strong> di bawah agar perubahan tersimpan.</span>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <label for="profile-name" class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                <input id="profile-name" type="text" wire:model="name" class="form-control-custom w-100" required>
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-email" class="form-label">Email <span class="text-danger">*</span></label>
                <input id="profile-email" type="email" wire:model="email" class="form-control-custom w-100" required>
                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-phone" class="form-label">Nomor telepon <span class="text-muted small">(Opsional)</span></label>
                <input id="profile-phone" type="tel" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="phone" class="form-control-custom w-100">
                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-nik" class="form-label">NIK <span class="text-danger">*</span></label>
                <input id="profile-nik" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="nik" class="form-control-custom w-100" required>
                @error('nik') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-tempat-lahir" class="form-label">Tempat lahir <span class="text-danger">*</span></label>
                <input id="profile-tempat-lahir" type="text" wire:model="tempat_lahir" class="form-control-custom w-100" placeholder="Contoh: Padang Aro" required>
                @error('tempat_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-tanggal-lahir" class="form-label">Tanggal lahir <span class="text-danger">*</span></label>
                <input id="profile-tanggal-lahir" type="date" max="{{ now()->toDateString() }}" wire:model="tanggal_lahir" class="form-control-custom w-100" required>
                @error('tanggal_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="profile-gender" class="form-label">Jenis kelamin <span class="text-danger">*</span></label>
                <select id="profile-gender" wire:model="jenis_kelamin" class="form-select-custom w-100" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="profile-address" class="form-label">Alamat lengkap <span class="text-danger">*</span></label>
                <textarea id="profile-address" wire:model="alamat" rows="3" class="form-control-custom w-100" required></textarea>
                @error('alamat') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn-custom btn-custom-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">Simpan Profil</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</div>
