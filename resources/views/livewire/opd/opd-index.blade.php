<div>
    <!-- Page Header Banner -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Manajemen OPD</h1>
            <p class="page-subtitle">Kelola data Organisasi Perangkat Daerah (OPD) teknis yang terhubung ke sistem perizinan.</p>
        </div>
        <div>
            <a href="{{ route('opd.create') }}" class="btn-custom btn-custom-secondary" id="btn-add-opd">
                <i class="bi bi-building-add me-2"></i>
                <span>Tambah OPD Baru</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card Component -->
    <div class="table-card-custom">
        <!-- Table Header Controls (Search) -->
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    class="table-search-input" 
                    placeholder="Cari nama OPD, email, telepon, alamat..."
                    id="search-opd"
                >
            </div>

            @if($search)
                <button type="button" wire:click="$set('search', '')" class="btn-custom btn-custom-sm btn-custom-light" title="Reset Pencarian">
                    <i class="bi bi-x-circle me-2"></i> Reset
                </button>
            @endif
        </div>

        <!-- Table List (Fixed Layout: No horizontal stretch, perfectly proportioned) -->
        <div class="table-responsive">
            <table class="table-custom align-middle" style="table-layout: fixed; width: 100%; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="width: 28%; padding: 0.85rem 1rem; white-space: normal;">Instansi OPD</th>
                        <th style="width: 20%; padding: 0.85rem 1rem; white-space: normal;">Kontak & Email</th>
                        <th style="width: 20%; padding: 0.85rem 1rem; white-space: normal;">Alamat Kantor</th>
                        <th class="text-center" style="width: 7%; padding: 0.85rem 0.5rem; white-space: normal;">Akun</th>
                        <th class="text-center" style="width: 7%; padding: 0.85rem 0.5rem; white-space: normal;">Izin</th>
                        <th class="text-center" style="width: 18%; padding: 0.85rem 0.75rem; white-space: normal;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($opds as $opd)
                        <tr>
                            <!-- OPD Name Cell (Singkatan on top, Kepanjangan below) -->
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center text-white flex-shrink-0" style="background-color: var(--brand-forest-medium); font-size: 0.95rem; width: 38px; height: 38px; border-radius: var(--radius-md);">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div style="line-height: 1.35;">
                                        <div class="table-user-name" style="white-space: normal; font-size: 0.875rem; font-weight: 700; color: var(--text-main);">
                                            {{ $opd->singkatan ?: $opd->nama }}
                                        </div>
                                        @if($opd->singkatan && $opd->singkatan !== $opd->nama)
                                            <div class="text-muted small text-wrap" style="font-size: 0.75rem; line-height: 1.25; margin-top: 3px;">
                                                {{ $opd->nama }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Kontak & Email (Wraps to 2 lines) -->
                            <td style="padding: 0.85rem 1rem; white-space: normal; word-break: break-word;">
                                <div style="font-size: 0.825rem; line-height: 1.4;">
                                    <div class="d-flex align-items-center mb-1 text-dark">
                                        <i class="bi bi-telephone text-muted flex-shrink-0 me-2" style="font-size: 0.85rem;"></i>
                                        <span>{{ $opd->telepon ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-start text-muted small" style="word-break: break-all;">
                                        <i class="bi bi-envelope text-muted flex-shrink-0 me-2 mt-0.5" style="font-size: 0.85rem;"></i>
                                        <span style="white-space: normal;">{{ $opd->email ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Alamat Kantor (Wraps to 2 lines) -->
                            <td style="padding: 0.85rem 1rem; white-space: normal; font-size: 0.825rem; line-height: 1.35; color: var(--text-muted-green);">
                                {{ $opd->alamat ?? '-' }}
                            </td>

                            <!-- Pengguna OPD -->
                            <td class="text-center" style="padding: 0.85rem 0.5rem; white-space: nowrap;">
                                <span class="badge d-inline-flex align-items-center" style="background-color: rgba(7, 47, 31, 0.08); color: var(--brand-forest-dark); font-size: 0.75rem; padding: 0.35rem 0.6rem; border-radius: var(--radius-sm);" title="{{ $opd->users_count }} Akun Pengguna Terkait">
                                    <i class="bi bi-people me-2"></i> {{ $opd->users_count }}
                                </span>
                            </td>

                            <!-- Jenis Izin Diampu -->
                            <td class="text-center" style="padding: 0.85rem 0.5rem; white-space: nowrap;">
                                <span class="badge d-inline-flex align-items-center" style="background-color: rgba(180, 241, 5, 0.15); color: #2e5902; font-size: 0.75rem; padding: 0.35rem 0.6rem; border-radius: var(--radius-sm);" title="{{ $opd->jenis_izin_count }} Jenis Izin Diampu">
                                    <i class="bi bi-file-earmark-check me-2"></i> {{ $opd->jenis_izin_count }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-center" style="padding: 0.85rem 0.75rem; white-space: nowrap;">
                                <div class="d-inline-flex flex-nowrap align-items-center justify-content-center gap-2">
                                    <a
                                        href="{{ route('opd.edit', ['id' => $opd->id]) }}"
                                        class="btn-custom btn-custom-sm btn-custom-light"
                                        title="Edit OPD"
                                        id="btn-edit-opd-{{ $opd->id }}"
                                    >
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>

                                    <button 
                                        type="button" 
                                        wire:click="confirmDelete({{ $opd->id }})" 
                                        class="btn-custom btn-custom-sm btn-custom-danger"
                                        title="Hapus OPD"
                                        id="btn-delete-opd-{{ $opd->id }}"
                                    >
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-building-slash fs-1 d-block mb-2 text-muted opacity-50"></i>
                                Tidak ada data OPD yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer Pagination -->
        <div class="table-footer-control">
            <div class="table-pagination-info">
                Menampilkan {{ $opds->firstItem() ?? 0 }} - {{ $opds->lastItem() ?? 0 }} dari {{ $opds->total() }} instansi OPD
            </div>
            <div>
                {{ $opds->links() }}
            </div>
        </div>
    </div>

    <!-- ==========================================
         MODAL: Konfirmasi Hapus OPD (Handled by SweetAlert2, kept hidden for headless testing)
         ========================================== -->
    @if($isDeleteModalOpen)
        <div class="d-none" id="fallback-delete-modal-opd">
            <button type="button" wire:click="closeModal" id="btn-cancel-delete-opd">Batal</button>
            <button type="button" wire:click="delete" id="btn-confirm-delete-opd">Hapus</button>
        </div>
    @endif

</div>

@script
<script>
    $wire.on('swal:confirm-delete', (eventData) => {
        const data = Array.isArray(eventData) ? eventData[0] : eventData;
        Swal.fire({
            title: data.title || 'Hapus Instansi OPD?',
            text: data.text || 'Data instansi ini akan dihapus dari sistem. Akun pengguna terkait OPD ini akan dilepas penugasannya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: data.confirmButtonText || '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
            cancelButtonText: data.cancelButtonText || 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'swal2-modal',
                confirmButton: 'btn-custom btn-custom-danger',
                cancelButton: 'btn-custom btn-custom-light me-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.delete();
            } else {
                $wire.closeModal();
            }
        });
    });
</script>
@endscript
