<div>
    <div class="page-header">
        <h1 class="page-title">Pengaturan Sistem</h1>
        <p class="page-subtitle">Kelola identitas aplikasi dan informasi kantor yang tampil di seluruh {{ $systemSettings->app_name }}.</p>
    </div>

    <form wire:submit="save" class="d-grid gap-4">
        <section class="table-card-custom p-4" aria-labelledby="system-branding-title">
            <div class="mb-4">
                <h2 id="system-branding-title" class="h5 mb-1">Identitas aplikasi</h2>
                <p class="text-muted small mb-0">Nama dan logo ini digunakan pada navbar, halaman masuk, landing page, dan footer.</p>
            </div>

            <div class="row g-3 align-items-start">
                <div class="col-md-6">
                    <label for="system-app-name" class="form-label">Nama aplikasi <span class="text-danger">*</span></label>
                    <input id="system-app-name" type="text" wire:model="appName" class="form-control-custom w-100 @error('appName') is-invalid-custom @enderror" maxlength="100" required>
                    @error('appName') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="system-logo" class="form-label">Logo aplikasi <span class="text-muted small">(Opsional)</span></label>
                    <input id="system-logo" type="file" wire:model="logo" accept="image/jpeg,image/png,image/webp" class="visually-hidden" aria-label="Pilih file logo aplikasi" tabindex="-1">
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                        <button type="button" class="btn-custom btn-custom-light photo-picker-button" aria-controls="system-logo" onclick="document.getElementById('system-logo').click()" wire:loading.attr="disabled" wire:target="logo">
                            <i class="bi bi-camera me-2" aria-hidden="true"></i>Pilih Foto
                        </button>
                        <span class="photo-picker-filename" aria-live="polite">
                            <span wire:loading wire:target="logo">Mengunggah logo...</span>
                            <span wire:loading.remove wire:target="logo">{{ $logo?->getClientOriginalName() ?? 'JPG, PNG, atau WEBP, maksimal 2 MB.' }}</span>
                        </span>
                    </div>
                    @error('logo') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    <div class="mt-3">
                        <span class="d-block small text-muted mb-2">Pratinjau logo</span>
                        <img src="{{ $logo ? $logo->temporaryUrl() : $settings->logoUrl() }}" alt="Pratinjau logo aplikasi" style="max-width: 180px; max-height: 90px; object-fit: contain;">
                    </div>
                </div>
            </div>
        </section>

        <section class="table-card-custom p-4" aria-labelledby="system-office-title">
            <div class="mb-4">
                <h2 id="system-office-title" class="h5 mb-1">Informasi kantor</h2>
                <p class="text-muted small mb-0">Informasi ini tampil pada area kontak aplikasi dan landing page.</p>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label for="office-location" class="form-label">Lokasi kantor <span class="text-danger">*</span></label>
                    <textarea id="office-location" wire:model="officeLocation" rows="2" maxlength="1000" class="form-control-custom w-100 @error('officeLocation') is-invalid-custom @enderror" required></textarea>
                    @error('officeLocation') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="office-email" class="form-label">Alamat email kantor <span class="text-danger">*</span></label>
                    <input id="office-email" type="email" wire:model="officeEmail" maxlength="255" class="form-control-custom w-100 @error('officeEmail') is-invalid-custom @enderror" required>
                    @error('officeEmail') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="office-phone" class="form-label">Nomor telepon kantor <span class="text-danger">*</span></label>
                    <input id="office-phone" type="tel" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="officePhone" maxlength="50" class="form-control-custom w-100 @error('officePhone') is-invalid-custom @enderror" required>
                    @error('officePhone') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="office-hours" class="form-label">Jam operasi kantor <span class="text-danger">*</span></label>
                    <input id="office-hours" type="text" wire:model="officeHours" maxlength="255" placeholder="Senin - Jumat: 08.00 - 16.00 WIB" class="form-control-custom w-100 @error('officeHours') is-invalid-custom @enderror" required>
                    @error('officeHours') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="table-card-custom p-4" aria-labelledby="system-social-title">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 id="system-social-title" class="h5 mb-1">Akun media sosial</h2>
                    <p class="text-muted small mb-0">Tambahkan atau hapus akun yang akan ditampilkan pada footer landing page.</p>
                </div>
                <button type="button" wire:click="addSocialLink" class="btn-custom btn-custom-light">
                    <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Tambah akun
                </button>
            </div>

            @forelse($socialLinks as $index => $socialLink)
                <div class="row g-3 align-items-end mb-3" wire:key="social-link-{{ $index }}">
                    <div class="col-md-4">
                        <label for="social-platform-{{ $index }}" class="form-label">Platform <span class="text-danger">*</span></label>
                        <select id="social-platform-{{ $index }}" wire:model="socialLinks.{{ $index }}.platform" class="form-select-custom w-100 @error('socialLinks.'.$index.'.platform') is-invalid-custom @enderror" required>
                            <option value="">Pilih platform</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Instagram">Instagram</option>
                            <option value="YouTube">YouTube</option>
                            <option value="TikTok">TikTok</option>
                            <option value="X">X</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Website">Website</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        @error('socialLinks.'.$index.'.platform') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="social-url-{{ $index }}" class="form-label">Tautan akun <span class="text-danger">*</span></label>
                        <input id="social-url-{{ $index }}" type="url" wire:model="socialLinks.{{ $index }}.url" placeholder="https://" class="form-control-custom w-100 @error('socialLinks.'.$index.'.url') is-invalid-custom @enderror" required>
                        @error('socialLinks.'.$index.'.url') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2">
                        <button type="button" wire:click="removeSocialLink({{ $index }})" class="btn-custom btn-custom-sm btn-custom-danger" aria-label="Hapus akun media sosial {{ $index + 1 }}" title="Hapus akun">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i> Hapus
                        </button>
                    </div>
                </div>
            @empty
                <p class="mb-0 text-muted">Belum ada akun media sosial. Gunakan tombol Tambah akun untuk menambahkannya.</p>
            @endforelse
            @error('socialLinks') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
        </section>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-custom btn-custom-primary" wire:loading.attr="disabled" wire:target="save,logo">
                <span wire:loading.remove wire:target="save,logo"><i class="bi bi-save me-2" aria-hidden="true"></i>Simpan Pengaturan</span>
                <span wire:loading wire:target="save,logo">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
