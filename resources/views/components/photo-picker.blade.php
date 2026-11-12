@props([
    'inputId',
    'label' => 'Foto',
    'photoUrl' => null,
    'avatarAlt' => 'Pratinjau foto',
])

<div class="photo-picker" data-photo-picker data-upload-property="foto">
    <input id="{{ $inputId }}" type="file" accept="image/jpeg,image/png,image/webp" class="visually-hidden" data-photo-input aria-label="Pilih {{ strtolower($label) }}">

    <div class="photo-picker-row">
        <div class="photo-picker-avatar" data-photo-avatar>
            @if($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $avatarAlt }}" data-photo-preview>
            @else
                <span class="photo-picker-placeholder" aria-hidden="true"><i class="bi bi-person"></i></span>
                <img alt="{{ $avatarAlt }}" data-photo-preview hidden>
            @endif
        </div>
        <div class="photo-picker-controls">
            <label for="{{ $inputId }}" class="photo-picker-label">{{ $label }}</label>
            <button type="button" class="btn-custom btn-custom-light photo-picker-button" data-photo-trigger>
                <i class="bi bi-camera me-2" aria-hidden="true"></i>Pilih Foto
            </button>
            <span class="photo-picker-filename" data-photo-status aria-live="polite">JPG, PNG, atau WEBP, maksimal 2 MB.</span>
            @error('foto') <span class="form-feedback-custom invalid-custom">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="photo-cropper-backdrop" data-photo-cropper hidden>
        <section class="photo-cropper-dialog" role="dialog" aria-modal="true" aria-labelledby="{{ $inputId }}-crop-title" tabindex="-1">
            <header class="photo-cropper-header">
                <div>
                    <h2 id="{{ $inputId }}-crop-title">Atur Foto Profil</h2>
                    <p>Geser foto untuk mengatur posisinya.</p>
                </div>
                <button type="button" class="photo-cropper-close" data-photo-cancel aria-label="Tutup pengaturan foto">&times;</button>
            </header>
            <div class="photo-crop-stage" data-photo-stage tabindex="0" aria-label="Area potong. Seret foto atau gunakan tombol panah pada keyboard.">
                <img alt="" data-photo-source draggable="false">
            </div>
            <div class="photo-cropper-zoom">
                <label for="{{ $inputId }}-zoom">Perbesar foto</label>
                <input id="{{ $inputId }}-zoom" type="range" min="1" max="3" step="0.01" value="1" data-photo-zoom>
            </div>
            <p class="photo-cropper-help">Gunakan mouse, sentuhan, atau tombol panah untuk mengatur posisi.</p>
            <footer class="photo-cropper-actions">
                <button type="button" class="btn-custom btn-custom-light" data-photo-cancel>Batal</button>
                <button type="button" class="btn-custom btn-custom-primary" data-photo-save>
                    <i class="bi bi-check2 me-2" aria-hidden="true"></i>Simpan Foto
                </button>
            </footer>
        </section>
    </div>
</div>
