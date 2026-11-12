<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1 class="page-title">Security</h1>
            <p class="page-subtitle mb-0">Perbarui kata sandi untuk menjaga keamanan akun SIPANDU.</p>
        </div>
    </div>

    <div class="row g-4 align-items-stretch">
        <div class="col-lg-4">
            <section class="table-card-custom h-100 p-4" aria-labelledby="security-info-title">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="d-flex align-items-center justify-content-center rounded-3" style="width: 46px; height: 46px; background: rgba(7, 47, 31, .08); color: var(--brand-forest-dark);">
                        <i class="bi bi-shield-lock fs-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 id="security-info-title" class="h5 mb-1">Keamanan akun</h2>
                        <span class="small text-success fw-semibold"><i class="bi bi-shield-check me-1" aria-hidden="true"></i>Perlindungan akun</span>
                    </div>
                </div>
                <p class="text-muted small mb-3">Gunakan kata sandi yang kuat dan berbeda dari kata sandi akun lain.</p>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Gunakan minimal 8 karakter.</li>
                    <li class="mb-2">Campurkan huruf, angka, dan simbol.</li>
                    <li>Jangan bagikan kata sandi kepada siapa pun.</li>
                </ul>
            </section>
        </div>

        <div class="col-lg-8">
            <section class="table-card-custom h-100 p-4 p-lg-5" aria-labelledby="change-password-title">
                <div class="mb-4">
                    <h2 id="change-password-title" class="h5 mb-1">Ganti kata sandi</h2>
                    <p class="text-muted small mb-0">Masukkan kata sandi saat ini untuk mengonfirmasi perubahan.</p>
                </div>
                <form wire:submit="save" class="row g-3">
                    <div class="col-12">
                        <label for="current-password" class="form-label">Kata sandi saat ini <span class="text-danger">*</span></label>
                        <input id="current-password" type="password" wire:model="currentPassword" autocomplete="current-password" class="form-control-custom w-100 @error('currentPassword') is-invalid-custom @enderror" required>
                        @error('currentPassword') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="new-password" class="form-label">Kata sandi baru <span class="text-danger">*</span></label>
                        <input id="new-password" type="password" wire:model="password" autocomplete="new-password" class="form-control-custom w-100 @error('password') is-invalid-custom @enderror" required>
                        <small class="text-muted d-block mt-1">Minimal 8 karakter.</small>
                        @error('password') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="confirm-password" class="form-label">Ulangi kata sandi baru <span class="text-danger">*</span></label>
                        <input id="confirm-password" type="password" wire:model="password_confirmation" autocomplete="new-password" class="form-control-custom w-100" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end pt-2">
                        <button type="submit" class="btn-custom btn-custom-primary" wire:loading.attr="disabled">
                            <i class="bi bi-shield-check me-2" aria-hidden="true"></i>
                            <span wire:loading.remove wire:target="save">Perbarui Kata Sandi</span>
                            <span wire:loading wire:target="save">Memperbarui...</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
