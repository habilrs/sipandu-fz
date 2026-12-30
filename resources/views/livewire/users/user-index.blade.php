<style>
    .user-management-page .page-header {
        background: linear-gradient(135deg, #0F2A4A, #163B63);
        border-color: #0F2A4A;
    }

    .user-management-page .role-badge {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        border: 1px solid transparent;
        font-size: .75rem;
        font-weight: 700;
        line-height: 1.3;
        padding: .35rem .55rem;
        border-radius: var(--radius-sm, 6px);
    }

    .user-management-page .role-badge--navy {
        background: #0F2A4A;
        color: #FFFFFF;
    }

    .user-management-page .role-badge--blue {
        background: #DBEAFE;
        border-color: #93C5FD;
        color: #1E40AF;
    }

    .user-management-page .role-badge--teal {
        background: #CCFBF1;
        border-color: #0D9488;
        color: #115E59;
    }

    .user-management-page .role-badge--neutral {
        background: #F1F5F9;
        border-color: #CBD5E1;
        color: #334155;
    }

    .user-management-page .users-primary-action {
        background: #1D63DC;
        border-color: #1D63DC;
        color: #FFFFFF;
    }

    .user-management-page .users-primary-action:hover {
        background: #1A56C4;
        border-color: #1A56C4;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(29, 99, 220, .22);
    }

    .user-management-page .users-primary-action:focus-visible {
        outline: 3px solid #93C5FD;
        outline-offset: 2px;
    }
</style>

<div class="user-management-page">
    @if (session()->has('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif
    @if (session()->has('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif
    <!-- Page Header Banner -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Manajemen User</h1>
            <p class="page-subtitle">Kelola akun pengguna sistem, pembagian role, dan penugasan instansi OPD teknis.</p>
        </div>
        <div>
            <a href="{{ route('users.create') }}" class="btn-custom btn-custom-secondary users-primary-action" id="btn-add-user">
                <i class="bi bi-person-plus-fill me-2"></i>
                <span>Tambah Pengguna Baru</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card Component -->
    <div class="table-card-custom">
        <!-- Table Header Controls (Search & Filter) -->
        <div class="table-header-control">
            <!-- Search Box -->
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    class="table-search-input" 
                    placeholder="Cari nama, email, NIK, atau telepon..."
                    id="search-user"
                >
            </div>

            <!-- Role & OPD Filters -->
            <div class="table-filter-group">
                <!-- Filter Role -->
                <select wire:model.live="roleFilter" class="form-select-custom form-control-custom-sm" id="filter-role" style="min-width: 150px;">
                    <option value="">Semua Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>

                <!-- Filter OPD -->
                <select wire:model.live="opdFilter" class="form-select-custom form-control-custom-sm" id="filter-opd" style="min-width: 180px;">
                    <option value="">Semua OPD Teknis</option>
                    @foreach($opds as $opd)
                        <option value="{{ $opd->id }}">{{ $opd->singkatan ?: $opd->nama }}</option>
                    @endforeach
                </select>

                @if($search || $roleFilter || $opdFilter)
                    <button type="button" wire:click="$set('search', ''); $set('roleFilter', ''); $set('opdFilter', '')" class="btn-custom btn-custom-sm btn-custom-light" title="Reset Filter">
                        <i class="bi bi-x-circle me-2"></i> Reset
                    </button>
                @endif
            </div>
        </div>

        <!-- Table List (Fixed Layout: No horizontal stretch) -->
        <div class="table-responsive">
            <table class="table-custom align-middle" style="table-layout: fixed; width: 100%; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="width: 22%; padding: 0.85rem 1rem; white-space: normal;">Pengguna</th>
                        <th style="width: 14%; padding: 0.85rem 1rem; white-space: normal;">Role Akses</th>
                        <th style="width: 23%; padding: 0.85rem 1rem; white-space: normal;">Instansi OPD</th>
                        <th style="width: 16%; padding: 0.85rem 1rem; white-space: normal;">NIK & Kontak</th>
                        <th class="text-center" style="width: 6%; padding: 0.85rem 0.5rem; white-space: normal;">Status</th>
                        <th class="text-center" style="width: 19%; padding: 0.85rem 0.75rem; white-space: normal;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <!-- User cell -->
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                <div class="d-flex align-items-center gap-3">
                                    @if($u->foto)
                                        <img src="{{ route('users.photo', $u) }}" alt="Foto {{ $u->name }}" class="flex-shrink-0" style="width: 38px; height: 38px; border-radius: var(--radius-md); object-fit: cover;">
                                    @else
                                        <div class="table-user-avatar d-flex align-items-center justify-content-center text-white font-weight-bold flex-shrink-0" style="background-color: var(--brand-forest-medium); font-size: 0.85rem; width: 38px; height: 38px; border-radius: var(--radius-md);">
                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="text-wrap" style="word-break: break-word; line-height: 1.35;">
                                        <div class="table-user-name" style="font-size: 0.85rem; font-weight: 700; color: var(--text-main);">{{ $u->name }}</div>
                                        <div class="table-user-sub small text-muted text-wrap" style="word-break: break-all;">{{ $u->email }}</div>
                                    </div>
                                </div>

                            </td>

                            <!-- Role Badge -->
                            <td style="padding: 0.85rem 1rem; white-space: normal;">
                                @php
                                    $roleName = $u->role?->name;
                                    $roleBadgeClass = match ($roleName) {
                                        'Super Admin', 'Admin' => 'role-badge--navy',
                                        'Kepala Dinas', 'Kepala Bidang' => 'role-badge--blue',
                                        'Petugas', 'OPD' => 'role-badge--teal',
                                        'Pemohon' => 'role-badge--neutral',
                                        default => 'role-badge--neutral',
                                    };
                                @endphp
                                <span class="badge text-wrap role-badge {{ $roleBadgeClass }}">
                                    {{ $roleName ?? 'Belum Ditentukan' }}
                                </span>
                            </td>

                            <!-- Instansi OPD -->
                            <td style="padding: 0.85rem 1rem; white-space: normal; line-height: 1.35;">
                                @if($u->opd)
                                    <div>
                                        <span class="d-inline-flex align-items-start font-weight-600" style="color: var(--brand-forest-dark); font-size: 0.825rem;">
                                            <i class="bi bi-building text-success flex-shrink-0 me-2 mt-0.5"></i>
                                            <span>{{ $u->opd->singkatan ?: $u->opd->nama }}</span>
                                        </span>
                                        @if($u->opd->singkatan && $u->opd->singkatan !== $u->opd->nama)
                                            <div class="text-muted small text-wrap ms-4" style="font-size: 0.725rem; line-height: 1.25; margin-top: 2px;">
                                                {{ $u->opd->nama }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted" style="font-size: 0.8rem;">-</span>
                                @endif
                            </td>

                            <!-- NIK & Kontak -->
                            <td style="padding: 0.85rem 1rem;">
                                <div style="font-size: 0.825rem; line-height: 1.4;">
                                    <div class="d-flex align-items-center font-monospace text-dark mb-1">
                                        <i class="bi bi-person-vcard text-muted flex-shrink-0 me-2" style="font-size: 0.85rem;"></i>
                                        <span>{{ $u->nik ?? '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-muted small">
                                        <i class="bi bi-telephone text-muted flex-shrink-0 me-2" style="font-size: 0.85rem;"></i>
                                        <span>{{ $u->phone ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="text-center" style="padding: 0.85rem 0.5rem; white-space: nowrap;">
                                <button 
                                    type="button" 
                                    wire:click="toggleActive({{ $u->id }})" 
                                    class="border-0 bg-transparent p-0 cursor-pointer"
                                    title="Klik untuk ubah status aktif/nonaktif"
                                >
                                    @if($u->is_active)
                                        <span class="badge-table success">Aktif</span>
                                    @else
                                        <span class="badge-table failed">Nonaktif</span>
                                    @endif
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="text-center" style="padding: 0.85rem 0.75rem; white-space: nowrap;">
                                <div class="d-inline-flex flex-nowrap align-items-center justify-content-center gap-2">
                                    <a
                                        href="{{ route('users.edit', ['id' => $u->id]) }}"
                                        class="btn-custom btn-custom-sm btn-custom-light users-primary-action"
                                        title="Edit Pengguna"
                                        id="btn-edit-{{ $u->id }}"
                                    >
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>

                                    @if($u->id !== auth()->id())
                                        <button 
                                            type="button" 
                                            wire:click="confirmDelete({{ $u->id }})" 
                                            class="btn-custom btn-custom-sm btn-custom-danger"
                                            title="Hapus Pengguna"
                                            id="btn-delete-{{ $u->id }}"
                                        >
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-muted opacity-50"></i>
                                Tidak ada data pengguna yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer Pagination -->
        <div class="table-footer-control">
            <div class="table-pagination-info">
                Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- ==========================================
         MODAL: Konfirmasi Hapus User (Handled by SweetAlert2, kept hidden for headless testing)
         ========================================== -->
    @if($isDeleteModalOpen)
        <div class="d-none" id="fallback-delete-modal-user">
            <button type="button" wire:click="closeModal" id="btn-cancel-delete">Batal</button>
            <button type="button" wire:click="delete" id="btn-confirm-delete">Hapus</button>
        </div>
    @endif

</div>

@script
<script>
    $wire.on('swal:confirm-delete', (eventData) => {
        const data = Array.isArray(eventData) ? eventData[0] : eventData;
        Swal.fire({
            title: data.title || 'Hapus Pengguna?',
            text: data.text || 'Tindakan ini tidak dapat dibatalkan. Pengguna ini tidak akan dapat mengakses sistem lagi.',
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
