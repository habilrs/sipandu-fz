<style>
    .user-form-page .page-header {
        background: linear-gradient(135deg, #0F2A4A, #163B63);
        border-color: #0F2A4A;
    }

    .user-form-page .users-primary-action {
        background: #1D63DC;
        border-color: #1D63DC;
        color: #FFFFFF;
    }

    .user-form-page .users-primary-action:hover {
        background: #1A56C4;
        border-color: #1A56C4;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(29, 99, 220, .22);
    }

    .user-form-page .users-primary-action:focus-visible {
        outline: 3px solid #93C5FD;
        outline-offset: 2px;
    }
</style>

<div class="user-form-page">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">{{ $userIdBeingEdited ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}</h1>
            <p class="page-subtitle">Lengkapi informasi akun, profil, dan hak akses pengguna.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn-custom btn-custom-light"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
    <form wire:submit="save" class="table-card-custom">
                        <div class="p-4">
                            <div class="row g-3">
                                
                                <!-- Nama Lengkap -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-name">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input 
                                        type="text"
                                        id="input-name"
                                        wire:model="name" 
                                        class="form-control-custom @error('name') is-invalid-custom @enderror" 
                                        placeholder="Contoh: Rahmat Hidayat, S.STP"
                                        required
                                    >
                                    @error('name') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Alamat Email -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-email">Alamat Email <span class="text-danger">*</span></label>
                                    <input 
                                        type="email" 
                                        id="input-email"
                                        wire:model="email" 
                                        class="form-control-custom @error('email') is-invalid-custom @enderror" 
                                        placeholder="nama@sipandu.go.id"
                                        required
                                    >
                                    @error('email') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Role Pengguna -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="select-role">Role Pengguna <span class="text-danger">*</span></label>
                                    <select wire:model.live="role_id" id="select-role" class="form-select-custom @error('role_id') is-invalid-custom @enderror" required>
                                        <option value="">-- Pilih Role Pengguna --</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('role_id') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Instansi OPD (KONDISIONAL: HANYA MUNCUL DAN WAJIB JIKA ROLE = OPD) -->
                                @if($this->isOpdRole)
                                    <div class="col-md-6">
                                        <label class="form-label-custom" for="select-opd" style="color: var(--brand-forest-dark);">
                                            <i class="bi bi-building me-2 text-success"></i> Instansi OPD Terhubung <span class="text-danger">*</span>
                                        </label>
                                        <select wire:model="opd_id" id="select-opd" class="form-select-custom @error('opd_id') is-invalid-custom @enderror" style="border-color: var(--brand-forest-medium);" required>
                                            <option value="">-- Pilih Instansi OPD Terkait --</option>
                                            @foreach($opds as $opd)
                                                <option value="{{ $opd->id }}">{{ $opd->singkatan ? $opd->singkatan . ' - ' . $opd->nama : $opd->nama }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                            Pengguna dengan role OPD wajib ditautkan ke tabel instansi OPD terkait.
                                        </small>
                                        @error('opd_id') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                    </div>
                                @endif

                                <!-- Nomor Telepon / WhatsApp -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-phone">Nomor Telepon / WhatsApp <small class="text-muted">(Opsional)</small></label>
                                    <input 
                                        type="tel"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        id="input-phone"
                                        wire:model="phone" 
                                        class="form-control-custom @error('phone') is-invalid-custom @enderror" 
                                        placeholder="081234567890"
                                    >
                                    @error('phone') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- NIK (Nomor Induk Kependudukan) -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-nik">NIK (16 Digit) <span class="text-danger">*</span></label>
                                    <input 
                                        type="text" 
                                        id="input-nik"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        wire:model="nik" 
                                        maxlength="16"
                                        class="form-control-custom @error('nik') is-invalid-custom @enderror" 
                                        placeholder="1303xxxxxxxxxxxx"
                                        required
                                    >
                                    @error('nik') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-tempat-lahir">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" id="input-tempat-lahir" wire:model="tempat_lahir" class="form-control-custom @error('tempat_lahir') is-invalid-custom @enderror" placeholder="Contoh: Padang Aro" required>
                                    @error('tempat_lahir') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-tanggal-lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" id="input-tanggal-lahir" wire:model="tanggal_lahir" max="{{ now()->toDateString() }}" class="form-control-custom @error('tanggal_lahir') is-invalid-custom @enderror" required>
                                    @error('tanggal_lahir') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-jenis-kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select id="input-jenis-kelamin" wire:model="jenis_kelamin" class="form-select-custom @error('jenis_kelamin') is-invalid-custom @enderror" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <x-photo-picker input-id="user-photo" label="Foto Pengguna (Opsional)" :photo-url="$foto ? $foto->temporaryUrl() : ($currentFotoPath ? route('users.photo', $userIdBeingEdited) : null)" avatar-alt="Foto pengguna" />
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-password">
                                        Kata Sandi 
                                        @if(!$userIdBeingEdited) <span class="text-danger">*</span> @else <small class="text-muted">(Opsional, kosongkan jika tidak diubah)</small> @endif
                                    </label>
                                    <input 
                                        type="password" 
                                        id="input-password"
                                        wire:model="password" 
                                        class="form-control-custom @error('password') is-invalid-custom @enderror" 
                                        placeholder="••••••••"
                                        @if(!$userIdBeingEdited) required @endif
                                    >
                                    @error('password') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Status Aktif (Switch Component) -->
                                <div class="col-md-6 d-flex align-items-center pt-md-4">
                                    <label class="form-switch-custom cursor-pointer mb-0">
                                        <input 
                                            class="form-switch-input-custom" 
                                            type="checkbox" 
                                            id="isActiveSwitch" 
                                            wire:model="is_active"
                                        >
                                        <span class="font-weight-600 text-main ms-2">
                                            Akun Aktif (Dapat Login)
                                        </span>
                                    </label>
                                </div>

                                <!-- Alamat -->
                                <div class="col-12">
                                    <label class="form-label-custom" for="input-alamat">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea 
                                        id="input-alamat"
                                        wire:model="alamat" 
                                        rows="2" 
                                        class="form-control-custom @error('alamat') is-invalid-custom @enderror" 
                                        placeholder="Masukkan alamat lengkap..."
                                        required
                                    ></textarea>
                                    @error('alamat') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2 px-4 py-3 border-top">
                            <a href="{{ route('users.index') }}" class="btn-custom btn-custom-light">
                                Batal
                            </a>
                            <button type="submit" class="btn-custom btn-custom-primary users-primary-action" wire:loading.attr="disabled" id="btn-save-user">
                                <span wire:loading.remove>
                                    <i class="bi bi-save me-2"></i> {{ $userIdBeingEdited ? 'Simpan Perubahan' : 'Tambahkan Pengguna' }}
                                </span>
                                <span wire:loading>
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
</div>


