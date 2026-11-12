<div>
    <!-- Page Header Banner -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Manajemen Jenis Izin</h1>
            <p class="page-subtitle">Kelola daftar layanan perizinan, sektor terkait, penugasan OPD teknis, serta alur rekomendasi dan survei.</p>
        </div>
        <div>
            <a href="{{ route('jenis-izin.create') }}" class="btn-custom btn-custom-secondary" id="btn-add-jenis-izin">
                <i class="bi bi-file-earmark-plus me-2"></i>
                <span>Tambah Jenis Izin Baru</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card Component -->
    <div class="table-card-custom">
        <!-- Table Header Controls (Search & Filters) -->
        <div class="table-header-control table-header-control--filters">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    class="table-search-input" 
                    placeholder="Cari jenis izin, sektor, OPD..."
                    id="search-jenis-izin"
                >
            </div>

            <!-- Filter Controls -->
            <div class="table-filter-group table-filter-group--grid">
                <!-- Filter Sektor -->
                <select wire:model.live="sektorFilter" class="form-select-custom form-control-custom-sm" id="filter-sektor">
                    <option value="">Semua Sektor</option>
                    @foreach($sektors as $sektor)
                        <option value="{{ $sektor->id }}">{{ $sektor->nama }}</option>
                    @endforeach
                </select>

                <!-- Filter OPD -->
                <select wire:model.live="opdFilter" class="form-select-custom form-control-custom-sm" id="filter-opd">
                    <option value="">Semua OPD Teknis</option>
                    @foreach($opds as $opd)
                        <option value="{{ $opd->id }}">{{ $opd->singkatan ?: $opd->nama }}</option>
                    @endforeach
                </select>

                <!-- Filter Status -->
                <select wire:model.live="statusFilter" class="form-select-custom form-control-custom-sm" id="filter-status">
                    <option value="">Semua Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>

                @if($search || $sektorFilter || $opdFilter || $statusFilter !== '')
                    <button type="button" wire:click="$set('search', ''); $set('sektorFilter', ''); $set('opdFilter', ''); $set('statusFilter', '')" class="btn-custom btn-custom-sm btn-custom-light" title="Reset Filter">
                        <i class="bi bi-x-circle me-2"></i> Reset
                    </button>
                @endif
            </div>
        </div>

        <!-- Table List (Fixed Layout: No horizontal stretch, perfectly proportioned) -->
        <div class="table-responsive">
            <table class="table-custom align-middle" style="table-layout: fixed; width: 100%; min-width: 1120px; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="width: 22%; padding: 0.85rem 1rem; white-space: normal;">Layanan Jenis Izin</th>
                        <th style="width: 20%; padding: 0.85rem 1rem; white-space: normal;">OPD Teknis Pengampu</th>
                        <th style="width: 18%; padding: 0.85rem 1rem; white-space: normal;">Alur Rekomendasi & Survey</th>
                        <th style="width: 9%; padding: 0.85rem 1rem; white-space: normal;">Waktu Proses</th>
                        <th class="text-center" style="width: 7%; padding: 0.85rem 0.5rem; white-space: normal;">Status</th>
                        <th class="text-center" style="width: 24%; min-width: 270px; padding: 0.85rem 0.75rem; white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jenisIzins as $izin)
                        <tr>
                            <!-- Jenis Izin & Sektor -->
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="table-user-avatar d-flex align-items-center justify-content-center text-white flex-shrink-0" style="background-color: var(--brand-forest-medium); font-size: 0.95rem; width: 38px; height: 38px; border-radius: var(--radius-md);">
                                        <i class="bi bi-file-earmark-check"></i>
                                    </div>
                                    <div style="line-height: 1.35;">
                                        <div class="table-user-name" style="white-space: normal; font-size: 0.875rem; font-weight: 700; color: var(--text-main);">
                                            {{ $izin->nama }}
                                        </div>
                                        <div class="mt-1 d-flex flex-wrap align-items-center gap-1">
                                            <span class="badge" style="background-color: rgba(7, 47, 31, 0.08); color: var(--brand-forest-dark); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);" title="Sektor Perizinan">
                                                <i class="bi bi-tag me-1"></i> {{ $izin->sektor?->nama ?? 'Umum' }}
                                            </span>
                                            @if($izin->syarat_dokumen_count > 0)
                                                <button 
                                                    type="button" 
                                                    wire:click="showDetail({{ $izin->id }})" 
                                                    class="badge border-0 cursor-pointer text-decoration-none" 
                                                    style="background-color: rgba(180, 241, 5, 0.2); color: #2e5902; font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);" 
                                                    title="Lihat daftar {{ $izin->syarat_dokumen_count }} dokumen syarat"
                                                >
                                                    <i class="bi bi-folder-check me-1"></i> {{ $izin->syarat_dokumen_count }} Syarat
                                                </button>
                                            @else
                                            <span class="badge" style="background-color: rgba(0,0,0,0.05); color: var(--text-muted-green); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);" title="Belum ada dokumen syarat">
                                                    <i class="bi bi-folder me-1"></i> 0 Syarat
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- OPD Teknis Pengampu -->
                            <td style="padding: 0.85rem 1rem; white-space: normal; line-height: 1.35;">
                                @if($izin->opd)
                                    <div>
                                        <span class="d-inline-flex align-items-start font-weight-600" style="color: var(--brand-forest-dark); font-size: 0.825rem;">
                                            <i class="bi bi-building text-success flex-shrink-0 me-2 mt-0.5"></i>
                                            <span>{{ $izin->opd->singkatan ?: $izin->opd->nama }}</span>
                                        </span>
                                        @if($izin->opd->singkatan && $izin->opd->singkatan !== $izin->opd->nama)
                                            <div class="text-muted small text-wrap ms-4" style="font-size: 0.725rem; line-height: 1.25; margin-top: 2px;">
                                                {{ $izin->opd->nama }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge" style="background-color: rgba(11, 19, 15, 0.06); color: var(--text-muted-green); font-size: 0.75rem; padding: 0.35rem 0.55rem; border-radius: var(--radius-sm);">
                                        <i class="bi bi-shield-check me-1"></i> Mandiri DPMPTSP
                                    </span>
                                @endif
                            </td>

                            <!-- Alur Rekomendasi & Survey -->
                            <td style="padding: 0.85rem 1rem; white-space: normal; line-height: 1.4;">
                                <div class="d-flex flex-column gap-1" style="font-size: 0.775rem;">
                                    <div>
                                        @if($izin->butuh_rekomendasi)
                                            <span class="badge" style="background-color: rgba(13, 110, 253, 0.12); color: #0d6efd; font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                <i class="bi bi-patch-check-fill me-1"></i> Rekomendasi Teknis
                                            </span>
                                        @else
                                            <span class="badge text-muted" style="background-color: rgba(0,0,0,0.04); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                <i class="bi bi-dash-circle me-1"></i> Tanpa Rekomendasi
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        @if($izin->butuh_survey)
                                            <span class="badge" style="background-color: rgba(255, 193, 7, 0.2); color: #856404; font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                <i class="bi bi-geo-alt-fill me-1"></i> Survei Lapangan
                                            </span>
                                        @else
                                            <span class="badge text-muted" style="background-color: rgba(0,0,0,0.04); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                <i class="bi bi-dash-circle me-1"></i> Tanpa Survei
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Waktu Proses -->
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                <span class="d-flex align-items-center text-dark" style="font-size: 0.825rem; line-height: 1.4;">
                                    <i class="bi bi-clock text-muted flex-shrink-0 me-2" style="font-size: 0.85rem;"></i>
                                    {{ $izin->estimasi_waktu_label }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="text-center" style="padding: 0.85rem 0.5rem; white-space: nowrap;">
                                <button 
                                    type="button" 
                                    wire:click="toggleActive({{ $izin->id }})" 
                                    class="border-0 bg-transparent p-0 cursor-pointer"
                                    title="Klik untuk ubah status aktif/nonaktif"
                                >
                                    @if($izin->is_active)
                                        <span class="badge-table success">Aktif</span>
                                    @else
                                        <span class="badge-table failed">Nonaktif</span>
                                    @endif
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="text-center" style="min-width: 270px; padding: 0.85rem 0.75rem; white-space: nowrap;">
                                <div class="d-flex flex-nowrap align-items-center justify-content-center gap-2">
                                    <button 
                                        type="button" 
                                        wire:click="showDetail({{ $izin->id }})" 
                                        class="btn-custom btn-custom-sm btn-custom-light flex-shrink-0"
                                        title="Lihat Detail & Syarat Dokumen"
                                        id="btn-detail-izin-{{ $izin->id }}"
                                    >
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </button>

                                    <a
                                        href="{{ route('jenis-izin.edit', ['id' => $izin->id]) }}"
                                        class="btn-custom btn-custom-sm btn-custom-secondary flex-shrink-0"
                                        title="Edit Jenis Izin"
                                        id="btn-edit-izin-{{ $izin->id }}"
                                    >
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>

                                    <button 
                                        type="button" 
                                        wire:click="confirmDelete({{ $izin->id }})" 
                                        class="btn-custom btn-custom-sm btn-custom-danger flex-shrink-0"
                                        title="Hapus Jenis Izin"
                                        id="btn-delete-izin-{{ $izin->id }}"
                                    >
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-x fs-1 d-block mb-2 text-muted opacity-50"></i>
                                Tidak ada data jenis izin yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer Pagination -->
        <div class="table-footer-control">
            <div class="table-pagination-info">
                Menampilkan {{ $jenisIzins->firstItem() ?? 0 }} - {{ $jenisIzins->lastItem() ?? 0 }} dari {{ $jenisIzins->total() }} layanan perizinan
            </div>
            <div>
                {{ $jenisIzins->links() }}
            </div>
        </div>
    </div>

    <!-- ==========================================
         MODAL: Detail / Pratinjau Syarat Dokumen
         ========================================== -->
    @if($isDetailModalOpen && $selectedIzinDetail)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(5, 28, 18, 0.5); backdrop-filter: blur(4px); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="border-radius: var(--radius-xl); border: 1px solid rgba(11, 19, 15, 0.1); box-shadow: var(--shadow-lg);">
                    
                    <div class="modal-header px-4 py-3 border-bottom" style="border-color: rgba(11, 19, 15, 0.08) !important;">
                        <div>
                            <span class="badge mb-1" style="background-color: rgba(7, 47, 31, 0.08); color: var(--brand-forest-dark); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                {{ $selectedIzinDetail->sektor?->nama ?? 'Sektor Umum' }}
                            </span>
                            <h5 class="modal-title font-weight-800 text-main mb-0" style="font-size: 1.15rem;">
                                {{ $selectedIzinDetail->nama }}
                            </h5>
                        </div>
                        <button type="button" wire:click="closeDetailModal" class="btn-close" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        
                        <!-- Metadata Ringkas -->
                        <div class="row g-2 mb-4 p-3 rounded" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.06); font-size: 0.825rem;">
                            <div class="col-md-6">
                                <span class="text-muted d-block small">OPD Teknis:</span>
                                <strong>{{ $selectedIzinDetail->opd ? ($selectedIzinDetail->opd->singkatan ?: $selectedIzinDetail->opd->nama) : 'Mandiri DPMPTSP' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block small">Waktu Proses:</span>
                                <strong>{{ $selectedIzinDetail->estimasi_waktu_label }}</strong>
                            </div>
                        </div>

                        <!-- Daftar Dokumen Syarat -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="font-weight-700 text-main mb-0" style="font-size: 0.95rem;">
                                <i class="bi bi-folder-check text-success me-2"></i> Dokumen Persyaratan yang Harus Diunggah Pemohon ({{ $selectedIzinDetail->syaratDokumen->count() }})
                            </h6>
                        </div>

                        @if($selectedIzinDetail->syaratDokumen->count() > 0)
                            <div class="table-responsive rounded border" style="border-color: rgba(11, 19, 15, 0.08) !important;">
                                <table class="table-custom mb-0 align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 8%;" class="text-center">No</th>
                                            <th style="width: 42%;">Nama Dokumen Syarat</th>
                                            <th style="width: 35%;">Petunjuk / Format Berkas</th>
                                            <th style="width: 15%;" class="text-center">Kewajiban</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($selectedIzinDetail->syaratDokumen as $syarat)
                                            <tr>
                                                <td class="text-center font-weight-700 text-muted" style="font-size: 0.825rem;">
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td>
                                                    <div class="font-weight-700 text-main" style="font-size: 0.85rem;">
                                                        {{ $syarat->nama }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-muted small" style="font-size: 0.8rem;">
                                                        {{ $syarat->keterangan ?: '-' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if($syarat->is_required)
                                                        <span class="badge" style="background-color: rgba(220, 53, 69, 0.12); color: #dc3545; font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                            Wajib
                                                        </span>
                                                    @else
                                                        <span class="badge" style="background-color: rgba(11, 19, 15, 0.06); color: var(--text-muted-green); font-size: 0.725rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);">
                                                            Opsional
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4 rounded text-muted" style="background-color: #FAFCFB; border: 1px dashed rgba(11, 19, 15, 0.15);">
                                <i class="bi bi-file-earmark-x fs-2 text-muted opacity-50 d-block mb-1"></i>
                                Belum ada dokumen persyaratan yang ditentukan untuk jenis izin ini.
                            </div>
                        @endif

                    </div>

                    <div class="modal-footer px-4 py-3 bg-light border-top d-flex justify-content-between" style="border-color: rgba(11, 19, 15, 0.08) !important; border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
                        <button type="button" wire:click="closeDetailModal" class="btn-custom btn-custom-light">
                            Tutup
                        </button>
                        <button 
                            type="button" 
                            wire:click="closeDetailModal; edit({{ $selectedIzinDetail->id }})" 
                            class="btn-custom btn-custom-primary"
                            id="btn-edit-from-detail"
                        >
                            <i class="bi bi-pencil-square me-2"></i> Edit Izin & Syarat Dokumen
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    <!-- ==========================================
         MODAL: Konfirmasi Hapus Jenis Izin (Handled by SweetAlert2, kept hidden for headless testing)
         ========================================== -->
    @if($isDeleteModalOpen)
        <div class="d-none" id="fallback-delete-modal-izin">
            <button type="button" wire:click="closeModal" id="btn-cancel-delete-izin">Batal</button>
            <button type="button" wire:click="delete" id="btn-confirm-delete-izin">Hapus</button>
        </div>
    @endif

</div>

@script
<script>
    $wire.on('swal:confirm-delete', (eventData) => {
        const data = Array.isArray(eventData) ? eventData[0] : eventData;
        Swal.fire({
            title: data.title || 'Hapus Jenis Izin?',
            text: data.text || 'Data layanan perizinan ini akan dihapus dari sistem beserta syarat dokumen yang terkait.',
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
