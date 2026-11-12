<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">{{ $templateId ? 'Edit Template Surat' : 'Tulis Template Surat' }}</h1>
            <p class="page-subtitle">Gunakan editor seperti pengolah kata. Klik query di samping untuk menyisipkannya.</p>
        </div>
        <a href="{{ route('template-surat.index') }}" class="btn-custom btn-custom-light">
            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali
        </a>
    </div>

    <form wire:submit="save" class="table-card-custom p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="jenis-izin-template" class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                <select id="jenis-izin-template" wire:model.live="jenisIzinId" class="form-select">
                    <option value="">Pilih jenis izin</option>
                    @foreach ($jenisIzinOptions as $jenisIzin)
                        <option value="{{ $jenisIzin->id }}">{{ $jenisIzin->nama }}</option>
                    @endforeach
                </select>
                @error('jenisIzinId') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="nama-template" class="form-label">Nama Template <span class="text-danger">*</span></label>
                <input id="nama-template" type="text" wire:model="namaTemplate" class="form-control" placeholder="Contoh: Template Surat Izin">
                @error('namaTemplate') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <label class="form-label mb-0" for="template-editor">Isi Surat <span class="text-danger">*</span></label>
            <button type="button" class="btn-custom btn-custom-sm btn-custom-light" data-toggle-template-queries aria-controls="template-query-panel" aria-expanded="true">
                <i class="bi bi-eye-slash me-1" data-query-toggle-icon aria-hidden="true"></i>
                <span data-query-toggle-label>Sembunyikan Query</span>
            </button>
        </div>

        <div class="row g-4 align-items-start" data-template-editor-layout>
            <div class="col-12 col-lg-8" data-template-editor-column>
                <div class="template-editor-workspace">
                    <div class="template-editor-windowbar">
                        <div class="d-flex align-items-center gap-2">
                            <span class="template-editor-mark" aria-hidden="true"><i class="bi bi-file-earmark-word-fill"></i></span>
                            <div>
                                <strong>Editor Surat</strong>
                                <span class="template-editor-window-subtitle">Pengolah dokumen SIPANDU</span>
                            </div>
                        </div>
                        <div class="template-editor-document-state">
                            <span data-template-word-count>0 kata</span>
                            <span class="template-editor-state-divider" aria-hidden="true"></span>
                            <span>A4 · potret</span>
                        </div>
                    </div>
                    <div class="template-editor-shell" wire:ignore>
                        <div data-template-editor-status class="small text-muted px-3 py-2" role="status" aria-live="polite">Memuat editor surat...</div>
                        <div id="template-editor" data-template-editor>{!! $isiTemplate !!}</div>
                    </div>
                </div>
                <textarea id="template-editor-value" wire:model="isiTemplate" class="d-none" aria-hidden="true" tabindex="-1"></textarea>
                @error('isiTemplate') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            </div>

            <aside id="template-query-panel" class="col-12 col-lg-4" data-template-query-panel aria-labelledby="template-queries-title">
                <div class="template-query-panel">
                    <h2 id="template-queries-title" class="h6 mb-1">Query Surat</h2>
                    <p class="small text-muted mb-3">Query umum selalu tersedia. Query tambahan mengikuti jenis izin yang dipilih.</p>
                    <div class="template-query-list">
                        @foreach ($queryGroups as $groupLabel => $queries)
                            <div class="small fw-semibold text-muted mt-2 mb-1">{{ $groupLabel }}</div>
                            @foreach ($queries as $query => $label)
                                <div class="template-query-item" data-template-query-token="[[{{ $query }}]]">
                                    <div>
                                        <span class="d-block small fw-semibold">{{ $label }}</span>
                                        <code>[[{{ $query }}]]</code>
                                        <span class="template-query-used" data-template-query-used hidden>Sudah dipakai</span>
                                    </div>
                                    <button type="button" class="btn-custom btn-custom-sm btn-custom-light" data-insert-template-query="[[{{ $query }}]]" aria-label="Sisipkan query {{ $label }}">Sisipkan</button>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('template-surat.index') }}" class="btn-custom btn-custom-light">Batal</a>
            <button type="submit" class="btn-custom btn-custom-secondary" wire:loading.attr="disabled">
                <i class="bi bi-check2 me-2" aria-hidden="true"></i>Simpan Template
            </button>
        </div>
    </form>
</div>

@script
<script>
    window.mountSipanduTemplateEditor?.();
</script>
@endscript
