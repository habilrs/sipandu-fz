<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Template Surat</h1>
            <p class="page-subtitle">Tulis template surat resmi dan pasangkan dengan jenis izin.</p>
        </div>
        <a href="{{ route('template-surat.create') }}" class="btn-custom btn-custom-secondary">
            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Tambah Template
        </a>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon" aria-hidden="true"></i>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    class="table-search-input"
                    placeholder="Cari nama template atau jenis izin..."
                    aria-label="Cari template surat"
                >
            </div>

            @if ($search !== '')
                <button type="button" wire:click="$set('search', '')" class="btn-custom btn-custom-sm btn-custom-light" title="Reset pencarian">
                    <i class="bi bi-x-circle me-2" aria-hidden="true"></i>Reset
                </button>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table-custom align-middle" style="table-layout: fixed; width: 100%; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th scope="col" style="width: 32%; padding: 0.85rem 1rem; white-space: normal;">Nama Template</th>
                        <th scope="col" style="width: 33%; padding: 0.85rem 1rem; white-space: normal;">Jenis Izin</th>
                        <th scope="col" style="width: 17%; padding: 0.85rem 1rem; white-space: normal;">Terakhir Diperbarui</th>
                        <th scope="col" class="text-center" style="width: 18%; padding: 0.85rem 0.75rem; white-space: normal;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr wire:key="template-surat-{{ $template->id }}">
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: rgba(7, 47, 31, 0.08); color: var(--brand-forest-dark); font-size: 0.95rem; width: 38px; height: 38px; border-radius: var(--radius-md);">
                                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                                    </div>
                                    <div class="table-user-name" style="font-size: 0.875rem; font-weight: 700; color: var(--text-main); white-space: normal;">
                                        {{ $template->nama_template }}
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 0.85rem 1rem; white-space: normal; font-size: 0.825rem; line-height: 1.35;">
                                {{ $template->jenisIzin?->nama ?? 'Jenis izin dihapus' }}
                            </td>
                            <td style="padding: 0.85rem 1rem; white-space: normal; font-size: 0.825rem;">
                                {{ $template->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </td>
                            <td class="text-center text-nowrap" style="padding: 0.85rem 0.75rem;">
                                <a href="{{ route('template-surat.edit', $template) }}" class="btn-custom btn-custom-sm btn-custom-light" aria-label="Edit {{ $template->nama_template }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit
                                </a>
                                <button type="button" wire:click="$dispatch('template-delete-confirmation-requested', { id: {{ $template->id }} })" class="btn-custom btn-custom-sm btn-custom-danger">
                                    <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-text d-block fs-3 mb-2" aria-hidden="true"></i>
                                {{ $search !== '' ? 'Template surat tidak ditemukan.' : 'Belum ada template surat. Tambahkan template untuk jenis izin yang akan diterbitkan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $templates->links() }}</div>
    </div>
</div>
