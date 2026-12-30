<div>
    @php
        $rekomendasi = $selectedPermohonan?->rekomendasiTeknis?->last();
        $kadisSigningStatuses = ['Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas'];
    @endphp

    @if(!$isDetailPage)
    <!-- Page Header Banner -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Permohonan Izin</h1>
            <p class="page-subtitle">
                @if(auth()->user()?->isOpd())
                    Daftar permohonan izin teknis yang masuk dan ditugaskan kepada {{ auth()->user()->opd?->nama ?? 'OPD Anda' }}.
                @elseif(auth()->user()?->isPemohon())
                    Pantau status pengajuan izin dan riwayat verifikasi berkas permohonan Anda.
                @elseif(auth()->user()?->isKabid())
                    Periksa dan setujui draf Surat Keputusan Izin sebelum diteruskan kepada Kepala Dinas.
                @elseif(auth()->user()?->isKadis())
                    Periksa dan sesuaikan draf Surat Keputusan Izin sebelum penandatanganan resmi.
                @else
                    Pantau alur verifikasi berkas, koordinasi survei teknis OPD, dan penerbitan izin DPMPTSP.
                @endif
            </p>
        </div>
        <div>
            {{-- HANYA PEMOHON yang dapat mengajukan izin baru (Admin/OPD tidak boleh) --}}
            @if(auth()->user()?->isPemohon())
                <a href="{{ route('permohonan.create') }}" class="btn-custom btn-custom-primary" id="btn-create-permohonan">
                    <i class="bi bi-file-earmark-plus me-2"></i>
                    <span>Ajukan Izin Baru</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="table-card-custom">
        <!-- Table Header Controls (Search & Filters) -->
        <div class="table-header-control table-header-control--filters">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    class="table-search-input" 
                    placeholder="Cari nomor registrasi, nama pemohon, jenis izin, lokasi..."
                    id="search-permohonan"
                >
            </div>

            <!-- Filter Controls -->
            <div class="table-filter-group table-filter-group--grid">
                <!-- Filter Status -->
                <select wire:model.live="statusFilter" class="form-select-custom form-control-custom-sm" id="filter-status" style="min-width: 170px;">
                    <option value="">Semua Status</option>
                    <option value="Diajukan">Diajukan</option>
                    <option value="Perlu Revisi Dokumen">Perlu Revisi Dokumen</option>
                    <option value="Survei Lapangan">Survei Lapangan</option>
                    <option value="Pengecekan Akhir">Pengecekan Akhir</option>
                    <option value="Approval Kabid">Persetujuan Kepala Bidang</option>
                    <option value="Menunggu Tanda Tangan Kepala Dinas">Menunggu Tanda Tangan Kadis</option>
                    <option value="Menunggu TTE Kepala Dinas">Menunggu TTE Kepala Dinas</option>
                    <option value="Izin Terbit">Izin Terbit</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>

                <!-- Filter Jenis Izin -->
                <select wire:model.live="jenisIzinFilter" class="form-select-custom form-control-custom-sm" id="filter-jenis-izin" style="min-width: 200px;">
                    <option value="">Semua Jenis Izin</option>
                    @foreach($jenisIzins as $ji)
                        <option value="{{ $ji->id }}">{{ $ji->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Table Responsive -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No. Registrasi & Tanggal</th>
                        <th>Pemohon & Usaha</th>
                        <th>Jenis Izin & Sektor</th>
                        <th>Lokasi Objek</th>
                        <th class="text-center">Dokumen</th>
                        <th class="text-center" style="min-width: 180px;">Status Tahapan</th>
                        <th class="text-center" style="width: 300px; min-width: 300px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permohonans as $index => $item)
                        <tr>
                            <td class="text-muted fw-semibold">
                                {{ $permohonans->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark font-monospace">{{ $item->no_registrasi }}</div>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->user->name ?? 'Pemohon' }}</div>
                                @if($item->nama_usaha)
                                    <div class="text-muted small">
                                        <i class="bi bi-building me-1"></i>{{ $item->nama_usaha }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-primary">{{ $item->jenisIzin->nama ?? '-' }}</div>
                                <div class="text-muted small">
                                    {{ $item->jenisIzin->sektor->nama ?? 'Sektor Umum' }} &bull; {{ $item->jenisIzin->opd->singkatan ?? $item->jenisIzin->opd->nama ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $item->lokasi_izin }}">
                                    <i class="bi bi-geo-alt text-danger me-1"></i>{{ $item->lokasi_izin ?: '-' }}
                                </div>
                                @if($item->latitude_izin && $item->longitude_izin)
                                    <a href="https://www.google.com/maps?q={{ $item->latitude_izin }},{{ $item->longitude_izin }}" target="_blank" class="small text-decoration-none text-info">
                                        <i class="bi bi-map me-1"></i>Buka Peta
                                    </a>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-light text-dark border">
                                    <i class="bi bi-paperclip me-1"></i>{{ $item->dokumen_permohonan_count }} Berkas
                                </span>
                            </td>
                            <td class="text-center">
                                @php
                                    $badgeClass = match($item->status) {
                                        'Diajukan' => 'status-label--blue',
                                        'Perlu Revisi Dokumen' => 'status-label--revision',
                                        'Verifikasi Administrasi' => 'status-label--verification',
                                        'Survei Lapangan' => 'status-label--teal',
                                        'Pengecekan Akhir', 'Approval Kabid' => 'status-label--blue',
                                        'Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas' => 'status-label--navy',
                                        'Izin Terbit', 'Terbit', 'Selesai' => 'status-label--issued',
                                        'Dibatalkan' => 'status-label--neutral',
                                        default => 'status-label--neutral'
                                    };
                                @endphp
                                <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2 text-wrap lh-sm">
                                    {{ $item->status === 'Approval Kabid' ? 'Persetujuan Kepala Bidang' : $item->status }}
                                </span>
                            </td>
                            <td class="text-center" style="white-space: nowrap; min-width: 300px;">
                                <div class="d-flex flex-nowrap justify-content-center gap-2">
                                    <a
                                        href="{{ route('permohonan.show', ['id' => $item->id]) }}"
                                        class="btn-custom btn-custom-light btn-custom-sm"
                                        title="Lihat Detail Permohonan & Tahapan"
                                    >
                                        <i class="bi bi-eye"></i> Detail
                                    </a>

                                    {{-- Tombol Lihat Surat Rekomendasi Teknis OPD jika sudah terbit rekomendasi --}}
                                    @if($item->rekomendasiTeknis->last()?->file_rekomendasi)
                                        <button 
                                            type="button" 
                                            wire:click="openRekomendasiModal({{ $item->id }})" 
                                            class="btn-custom btn-custom-secondary btn-custom-sm"
                                            title="Lihat Surat Rekomendasi Teknis OPD"
                                        >
                                            <i class="bi bi-file-earmark-check"></i> Rekomendasi
                                        </button>
                                    @endif

                                    @if(auth()->user()?->isPemohon() && $item->izinTerbit?->hasSignature())
                                        <button
                                            type="button"
                                            wire:click="openCetakModal({{ $item->id }})"
                                            class="btn-custom btn-custom-primary btn-custom-sm"
                                            title="Lihat Surat Keputusan Izin"
                                        >
                                            <i class="bi bi-printer"></i> SK Izin
                                        </button>
                                    @endif

                                    {{-- Tombol SK untuk petugas pada tahap penerbitan --}}
                                    @if(auth()->user()?->isPemohon() !== true && ($item->izinTerbit || in_array($item->status, ['Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit'])))
                                        <button 
                                            type="button" 
                                            wire:click="openCetakModal({{ $item->id }})" 
                                            class="btn-custom btn-custom-primary btn-custom-sm"
                                            title="Lihat Surat Keputusan Izin"
                                        >
                                            <i class="bi bi-printer"></i> SK Izin
                                        </button>
                                    @endif

                                    @if(auth()->user()?->isPemohon() && in_array($item->status, ['Diajukan', 'Perlu Revisi Dokumen']))
                                        <button 
                                            type="button" 
                                            wire:click="editPermohonanPemohon({{ $item->id }})" 
                                            class="btn-custom btn-custom-warning btn-custom-sm"
                                            title="Edit Data & Berkas Permohonan"
                                        >
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                        <button 
                                            type="button" 
                                            onclick="confirmBatalkanPermohonan({{ $item->id }})" 
                                            class="btn-custom btn-custom-danger btn-custom-sm"
                                            title="Batalkan Permohonan"
                                        >
                                            <i class="bi bi-x-circle me-1"></i> Batalkan
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div class="mb-3">
                                    <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
                                </div>
                                <h6 class="fw-bold">Belum Ada Permohonan Izin</h6>
                                <p class="small text-muted mb-3">Belum ada pengajuan izin yang sesuai dengan pencarian atau filter Anda.</p>
                                @if(auth()->user()?->isPemohon())
                                    <a href="{{ route('permohonan.create') }}" class="btn-custom btn-custom-primary">
                                        <i class="bi bi-plus-lg me-1"></i>Ajukan Permohonan Pertama
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($permohonans->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Menampilkan {{ $permohonans->firstItem() }} - {{ $permohonans->lastItem() }} dari total {{ $permohonans->total() }} permohonan
                </div>
                <div>
                    {{ $permohonans->links() }}
                </div>
            </div>
        @endif
    </div>

    @endif

    <!-- Detail Permohonan & Tahapan Workflow -->
    @if($isDetailModalOpen && $selectedPermohonan)
        <section class="table-card-custom p-0 overflow-hidden mb-4">
                    <div class="bg-light border-bottom px-4 py-3 d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="modal-title fw-bold text-dark mb-0">Detail Permohonan Izin</h5>
                                <span class="badge bg-primary font-monospace">{{ $selectedPermohonan->no_registrasi }}</span>
                            </div>
                            <small class="text-muted">Diajukan pada {{ $selectedPermohonan->tanggal_pengajuan ? \Carbon\Carbon::parse($selectedPermohonan->tanggal_pengajuan)->translatedFormat('d F Y') : '-' }}</small>
                        </div>
                        <a href="{{ route('permohonan.index') }}" class="btn-custom btn-custom-light">Kembali</a>
                    </div>

                    <div class="p-4">

                        <!-- Interactive Workflow Stepper Bar -->
                        <div class="p-3 rounded mb-4 border" style="background-color: #F8FAFC;">
                            <div class="d-flex justify-content-between text-center align-items-center position-relative">
                                @php
                                    $stepOrder = match($selectedPermohonan->status) {
                                        'Diajukan' => 1,
                                        'Perlu Revisi Dokumen' => 1,
                                        'Survei Lapangan' => 2,
                                        'Pengecekan Akhir' => 3,
                                        'Approval Kabid' => 4,
                                        'Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas' => 5,
                                        'Izin Terbit', 'Terbit', 'Selesai' => 6,
                                        'Dibatalkan' => 0,
                                        default => 1
                                    };
                                    $isWorkflowComplete = in_array($selectedPermohonan->status, ['Izin Terbit', 'Terbit', 'Selesai'], true);
                                    $stepBadgeClass = static function (int $step) use ($stepOrder, $isWorkflowComplete): string {
                                        if ($stepOrder > $step || ($isWorkflowComplete && $stepOrder === $step)) {
                                            return 'step-complete';
                                        }

                                        if ($stepOrder === $step) {
                                            return 'step-active';
                                        }

                                        return 'bg-light text-muted border';
                                    };
                                    $stepLabelClass = static function (int $step) use ($stepOrder, $isWorkflowComplete): string {
                                        if ($stepOrder > $step || ($isWorkflowComplete && $stepOrder === $step)) {
                                            return 'text-teal';
                                        }

                                        return $stepOrder === $step ? 'text-primary' : 'text-muted';
                                    };
                                @endphp

                                <!-- Step 1: Diajukan -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(1) }}">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(1) }}">1. Diajukan</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">Pemohon</span>
                                </div>

                                <i class="bi bi-arrow-right text-muted opacity-50"></i>

                                <!-- Step 2: Survei OPD -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(2) }}">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(2) }}">2. Survei & Rekomendasi</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">OPD Teknis</span>
                                </div>

                                <i class="bi bi-arrow-right text-muted opacity-50"></i>

                                <!-- Step 3: Pengecekan Akhir -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(3) }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(3) }}">3. Pengecekan Akhir</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">Admin DPMPTSP</span>
                                </div>

                                <i class="bi bi-arrow-right text-muted opacity-50"></i>

                                <!-- Step 4: Approval Kabid -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(4) }}">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(4) }}">4. Persetujuan Kabid</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">Kepala Bidang</span>
                                </div>

                                <i class="bi bi-arrow-right text-muted opacity-50"></i>

                                <!-- Step 5: TTD Kadis -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(5) }}">
                                        <i class="bi bi-pen"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(5) }}">5. TTD Kadis</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">Kepala Dinas</span>
                                </div>

                                <i class="bi bi-arrow-right text-muted opacity-50"></i>

                                <!-- Step 6: Izin Terbit -->
                                <div class="flex-grow-1">
                                    <div class="badge rounded-circle p-2 {{ $stepBadgeClass(6) }}">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                    <div class="small fw-bold mt-1 {{ $stepLabelClass(6) }}">6. Terbit Resmi</div>
                                    <span class="d-none d-sm-block text-muted" style="font-size: 11px;">Selesai</span>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================
                             ACTION PANELS PER TAHAPAN DAN PER ROLE
                             ======================================================== -->

                        {{-- PANEL KHUSUS PEMOHON: EDIT DATA SEBELUM DIKONFIRMASI / REVISI / BATALKAN --}}
                        @if(auth()->user()?->isPemohon() && $selectedPermohonan->user_id === auth()->id())
                            @if($isPemohonEditMode)
                                {{-- FORM EDIT DATA & PERBAIKAN BERKAS PEMOHON --}}
                                <div class="card mb-4 shadow-sm" style="border-radius: 12px;">
                                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                            <i class="bi bi-pencil-square text-primary"></i> 
                                            {{ $selectedPermohonan->status === 'Perlu Revisi Dokumen' ? 'Formulir Perbaikan Berkas & Edit Data Permohonan' : 'Edit Data Permohonan Izin' }}
                                        </h6>
                                        <button type="button" wire:click="cancelPemohonEditMode" class="btn-custom btn-custom-light">
                                            <i class="bi bi-x me-1"></i> Batal Edit
                                        </button>
                                    </div>
                                    <div class="card-body p-3">
                                        <p class="text-muted small mb-3">Perubahan identitas memperbarui profil akun pemohon. Anda dapat mengubah seluruh data pengajuan dan mengganti atau melengkapi berkas persyaratan.</p>
                                        @if($selectedPermohonan->status === 'Perlu Revisi Dokumen')
                                            <div class="alert alert-warning py-2 px-3 small mb-3">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                <strong>Catatan Revisi dari Admin DPMPTSP:</strong> {{ $selectedPermohonan->catatan }}
                                            </div>
                                        @endif

                                        <div class="row g-3 mb-3">
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Jenis Izin <span class="text-danger">*</span></label>
                                                <select wire:model.live="pemohon_jenis_izin_id" class="form-select form-select-sm">
                                                    @if(!$jenisIzins->contains('id', $selectedPermohonan->jenis_izin_id))
                                                        <option value="{{ $selectedPermohonan->jenis_izin_id }}">{{ $selectedPermohonan->jenisIzin->nama }} (tidak aktif)</option>
                                                    @endif
                                                    @foreach($jenisIzins as $jenisIzin)
                                                        <option value="{{ $jenisIzin->id }}">{{ $jenisIzin->nama }}</option>
                                                    @endforeach
                                                </select>
                                                @error('pemohon_jenis_izin_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                                @if((int) $pemohon_jenis_izin_id !== (int) $selectedPermohonan->jenis_izin_id)
                                                    <div class="text-warning small mt-1">Jenis izin berubah. Unggah seluruh berkas wajib untuk jenis izin yang baru; berkas lama akan dilepas saat disimpan.</div>
                                                @endif
                                            </div>
                                            <div class="col-12"><h6 class="small fw-bold text-navy mb-0">Identitas Pemohon</h6></div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                                <input type="text" wire:model="pemohon_nama" class="form-control form-control-sm">
                                                @error('pemohon_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">NIK</label>
                                                <input type="text" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="pemohon_nik" maxlength="16" class="form-control form-control-sm">
                                                @error('pemohon_nik') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                                <input type="tel" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="pemohon_telepon" class="form-control form-control-sm">
                                                @error('pemohon_telepon') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
                                                <input type="email" wire:model="pemohon_email" class="form-control form-control-sm">
                                                @error('pemohon_email') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Alamat Pemohon</label>
                                                <textarea wire:model="pemohon_alamat" rows="2" class="form-control form-control-sm"></textarea>
                                                @error('pemohon_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Data Usaha / Objek Izin</h6></div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Nama Usaha / Objek Izin <span class="text-danger">*</span></label>
                                                <input type="text" wire:model="pemohon_nama_usaha" class="form-control form-control-sm">
                                                @error('pemohon_nama_usaha') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Alamat Usaha <span class="text-danger">*</span></label>
                                                <textarea wire:model="pemohon_alamat_usaha" rows="2" class="form-control form-control-sm"></textarea>
                                                @error('pemohon_alamat_usaha') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Lokasi Izin</h6></div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Detail Alamat Lokasi Objek Izin <span class="text-danger">*</span></label>
                                                <input type="text" wire:model="pemohon_lokasi_izin" class="form-control form-control-sm">
                                                @error('pemohon_lokasi_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Latitude <span class="text-danger">*</span></label>
                                                <input type="number" step="any" min="-90" max="90" wire:model="pemohon_latitude_izin" class="form-control form-control-sm">
                                                @error('pemohon_latitude_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Longitude <span class="text-danger">*</span></label>
                                                <input type="number" step="any" min="-180" max="180" wire:model="pemohon_longitude_izin" class="form-control form-control-sm">
                                                @error('pemohon_longitude_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Catatan / Keterangan Tambahan Lokasi (Opsional)</label>
                                                <textarea wire:model="pemohon_catatan_lokasi" rows="2" class="form-control form-control-sm"></textarea>
                                                @error('pemohon_catatan_lokasi') <span class="text-danger small">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        @if($jenisIzinEdit?->field_definitions)
                                            <div class="border rounded p-3 mb-3">
                                                <h6 class="fw-bold small text-dark mb-3">Data tambahan {{ $jenisIzinEdit->nama }}</h6>
                                                <div class="row g-3">
                                                    @foreach($jenisIzinEdit->field_definitions as $field)
                                                        @php
                                                            $fieldId = (string) ($field['id'] ?? '');
                                                        @endphp
                                                        <div class="col-md-6" wire:key="pemohon-custom-input-{{ $fieldId }}">
                                                            <label class="form-label small fw-bold">{{ $field['label'] }} @if($field['is_required'] ?? false)<span class="text-danger">*</span>@else<span class="text-muted">(Opsional)</span>@endif</label>
                                                            @if(($field['type'] ?? 'text') === 'textarea')
                                                                <textarea wire:model="pemohon_data_input.{{ $fieldId }}" rows="2" class="form-control form-control-sm"></textarea>
                                                            @else
                                                                <input type="{{ in_array($field['type'] ?? 'text', ['text', 'number', 'date', 'email'], true) ? $field['type'] : 'text' }}" wire:model="pemohon_data_input.{{ $fieldId }}" class="form-control form-control-sm">
                                                            @endif
                                                            @error('pemohon_data_input.'.$fieldId) <span class="text-danger small">{{ $message }}</span> @enderror
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Unggah Ulang / Ganti Berkas Persyaratan -->
                                        <div class="border rounded p-3 bg-light mb-3">
                                            <h6 class="fw-bold small text-dark mb-1 d-flex align-items-center gap-2">
                                                <i class="bi bi-cloud-arrow-up text-teal"></i> Dokumen Berkas Persyaratan (Unggah Perbaikan / Ganti Berkas)
                                            </h6>
                                            <p class="text-muted small mb-3">
                                                Pilih file baru (format PDF, JPG, PNG maks 10MB) jika ingin mengganti atau melengkapi berkas. Berkas lama tetap digunakan selama jenis izin tidak berubah.
                                            </p>
                                            <div class="row g-3">
                                                @foreach($jenisIzinEdit?->syaratDokumen ?? $selectedPermohonan->jenisIzin->syaratDokumen as $syarat)
                                                    @php
                                                        $existingDoc = $selectedPermohonan->dokumenPermohonan->firstWhere('syarat_dokumen_id', $syarat->id);
                                                    @endphp
                                                    <div class="col-md-6">
                                                        <div class="p-2 border rounded bg-white h-100">
                                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                                <span class="fw-semibold small text-dark">{{ $syarat->nama }}</span>
                                                                @if($syarat->is_required)
                                                                    <span class="badge bg-danger-subtle text-danger" style="font-size: 10px;">Wajib</span>
                                                                @endif
                                                            </div>
                                                            @if($existingDoc)
                                                                <div class="text-muted small mb-2 d-flex align-items-center gap-1" style="font-size: 11px;">
                                                                    <i class="bi bi-file-earmark-check text-teal"></i> File saat ini: 
                                                                    <span class="text-truncate d-inline-block text-dark fw-medium" style="max-width: 140px;">
                                                                        {{ $existingDoc->nama_file }}
                                                                    </span>
                                                                </div>
                                                            @else
                                                                <div class="text-danger small mb-2" style="font-size: 11px;">
                                                                    <i class="bi bi-exclamation-circle"></i> Belum ada berkas terunggah
                                                                </div>
                                                            @endif
                                                            <input type="file" wire:model="pemohon_files.{{ $syarat->id }}" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                                            <div wire:loading wire:target="pemohon_files.{{ $syarat->id }}" class="text-primary small mt-1" style="font-size: 11px;">
                                                                <i class="spinner-border spinner-border-sm me-1"></i> Sedang mengunggah berkas...
                                                            </div>
                                                            @error("pemohon_files.{$syarat->id}")
                                                                <span class="text-danger small">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" wire:click="cancelPemohonEditMode" class="btn-custom btn-custom-light">
                                                Batal
                                            </button>
                                            <button type="button" wire:click="savePemohonEdit({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-700" wire:loading.attr="disabled">
                                                <i class="bi bi-send-check me-1"></i> 
                                                {{ $selectedPermohonan->status === 'Perlu Revisi Dokumen' ? 'Simpan & Ajukan Ulang Berkas' : 'Simpan Perubahan Data' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- KONDISI 1: PERLU REVISI DOKUMEN --}}
                                @if($selectedPermohonan->status === 'Perlu Revisi Dokumen')
                                    <div class="card border-danger mb-4 shadow-sm" style="background-color: #FFF8F8; border-left: 4px solid #dc3545;">
                                        <div class="card-body p-3">
                                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold text-danger mb-1 d-flex align-items-center gap-2">
                                                        <i class="bi bi-exclamation-triangle-fill"></i> Perlu Revisi / Perbaikan Dokumen
                                                    </h6>
                                                    <p class="text-dark small mb-1 fw-semibold">
                                                        Catatan Revisi dari Petugas Admin DPMPTSP:
                                                    </p>
                                                    <div class="p-2 bg-white border border-danger-subtle rounded small text-dark mb-2">
                                                        {{ $selectedPermohonan->catatan ?: 'Terdapat berkas yang belum memenuhi persyaratan. Silakan periksa kembali dan unggah perbaikan berkas.' }}
                                                    </div>
                                                    <p class="text-muted small mb-0">
                                                        Klik tombol <strong>Edit & Perbaiki Berkas</strong> untuk mengunggah berkas yang diminta, atau batalkan permohonan jika tidak ingin melanjutkan.
                                                    </p>
                                                </div>
                                                <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                                                    <button type="button" wire:click="editPermohonanPemohon({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-warning font-weight-700">
                                                        <i class="bi bi-pencil-square me-1"></i> Edit & Perbaiki Berkas
                                                    </button>
                                                    <button type="button" onclick="confirmBatalkanPermohonan({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-danger">
                                                        <i class="bi bi-x-circle me-1"></i> Batalkan Izin
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                {{-- KONDISI 2: DIAJUKAN (SEBELUM DIKONFIRMASI ADMIN) --}}
                                @elseif($selectedPermohonan->status === 'Diajukan')
                                    <div class="card mb-4" style="background-color: #F8FAFC;">
                                        <div class="card-body p-3">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                                    <i class="bi bi-info-circle-fill text-teal"></i> Menunggu Verifikasi Administrasi
                                                    </h6>
                                                    <p class="text-muted small mb-0">
                                                        Permohonan Anda dalam antrean verifikasi berkas oleh Admin DPMPTSP. Anda masih dapat mengoreksi data atau membatalkan permohonan sebelum diverifikasi.
                                                    </p>
                                                </div>
                                                <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                                                    <button type="button" wire:click="editPermohonanPemohon({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600">
                                                        <i class="bi bi-pencil me-1"></i> Edit Data
                                                    </button>
                                                    <button type="button" onclick="confirmBatalkanPermohonan({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-danger">
                                                        <i class="bi bi-x-circle me-1"></i> Batalkan Permohonan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                {{-- KONDISI 3: DIBATALKAN --}}
                                @elseif($selectedPermohonan->status === 'Dibatalkan')
                                    <div class="card border-secondary mb-4" style="background-color: #F8F9FA; border-left: 4px solid #6c757d;">
                                        <div class="card-body p-3">
                                            <h6 class="fw-bold text-secondary mb-1 d-flex align-items-center gap-2">
                                                <i class="bi bi-x-circle-fill text-danger"></i> Permohonan Izin Dibatalkan
                                            </h6>
                                            <p class="text-muted small mb-0">
                                                Permohonan izin ini telah dibatalkan oleh pemohon. {{ $selectedPermohonan->catatan ? 'Keterangan: '.$selectedPermohonan->catatan : '' }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endif

                        {{-- TAHAP 1: VERIFIKASI ADMINISTRASI OLEH ADMIN DPMPTSP --}}
                        @if(($selectedPermohonan->status === 'Diajukan' || $selectedPermohonan->status === 'Perlu Revisi Dokumen') && (auth()->user()?->isSuperAdmin() || auth()->user()?->isAdmin()))
                            <div class="card mb-4" style="background-color: #F8FAFC;">
                                <div class="card-body p-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                                <i class="bi bi-shield-check text-primary"></i> Tindakan Verifikasi Administrasi (Admin DPMPTSP)
                                            </h6>
                                            <p class="text-muted small mb-0">
                                                Periksa berkas pemohon di bawah ini. Klik tombol konfirmasi untuk menentukan kelengkapan berkas: <strong>Sudah Lengkap</strong> (lanjut ke OPD) atau <strong>Perlu Revisi</strong>.
                                            </p>
                                        </div>
                                        <button type="button" onclick="confirmVerifikasiAdmin({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600">
                                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi Berkas Pemohon
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- TAHAP 2: INPUT HASIL SURVEI OLEH OPD TERKAIT --}}
                        @if(($selectedPermohonan->status === 'Survei Lapangan' || ($selectedPermohonan->status === 'Pengecekan Akhir' && !$rekomendasi?->file_rekomendasi)) && auth()->user()?->isOpd() && auth()->user()->opd_id !== null && $selectedPermohonan->jenisIzin?->opd_id !== null && (int) auth()->user()->opd_id === (int) $selectedPermohonan->jenisIzin->opd_id)
                            <div class="card mb-4" style="background-color: #F8FAFC;">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-arrow-up text-primary"></i> Unggah Surat Rekomendasi OPD
                                    </h6>
                                    <p class="text-muted small mb-3">
                                        Unggah surat rekomendasi dalam format PDF dan isi nomor surat. Setelah dikirim, permohonan diteruskan ke Admin DPMPTSP.
                                    </p>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nomor Surat Rekomendasi Teknis <span class="text-danger">*</span></label>
                                            <input type="text" wire:model="nomor_rekomendasi" class="form-control form-control-sm" placeholder="Contoh: 503/REK-OPD/202610/0001">
                                            @error('nomor_rekomendasi') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">File Surat Rekomendasi (PDF) <span class="text-danger">*</span></label>
                                            <input type="file" wire:model="file_rekomendasi" accept="application/pdf,.pdf" class="form-control form-control-sm">
                                            @error('file_rekomendasi') <span class="text-danger small">{{ $message }}</span> @enderror
                                            <div wire:loading wire:target="file_rekomendasi" class="small text-muted mt-1">Mengunggah file...</div>
                                        </div>
                                    </div>

                                    <button type="button" wire:click="unggahSuratRekomendasi({{ $selectedPermohonan->id }})" wire:loading.attr="disabled" wire:target="unggahSuratRekomendasi,file_rekomendasi" class="btn-custom btn-custom-primary font-weight-700">
                                        <i class="bi bi-file-earmark-arrow-up me-1"></i> Unggah & Konfirmasi Surat Rekomendasi
                                    </button>
                                </div>
                            </div>
                        @endif

                        {{-- TAHAP 3-5: PEMERIKSAAN, PERSETUJUAN, DAN EDIT DATA SURAT --}}
                        @if(($selectedPermohonan->status === 'Pengecekan Akhir' && (auth()->user()?->isSuperAdmin() || auth()->user()?->isAdmin()) && $isEditMode) || ($selectedPermohonan->status === 'Approval Kabid' && auth()->user()?->isKabid() && $isEditMode) || (in_array($selectedPermohonan->status, $kadisSigningStatuses, true) && auth()->user()?->isKadis() && $isEditMode))
                            <div class="card mb-4" style="background-color: #F8FAFC;">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                            {{ $selectedPermohonan->status === 'Approval Kabid' ? 'Edit Data Surat (Kepala Bidang)' : (in_array($selectedPermohonan->status, $kadisSigningStatuses, true) ? 'Edit Data Surat (Kepala Dinas)' : 'Pengecekan Akhir & Edit Data (Admin DPMPTSP)') }}
                                        </h6>
                                        @if(!$isEditMode)
                                            <button type="button" wire:click="enableEditMode" class="btn-custom btn-custom-primary">
                                                <i class="bi bi-pencil me-1"></i> Edit Data Permohonan
                                            </button>
                                        @endif
                                    </div>

                                    @if($isEditMode)
                                        <div class="p-3 bg-white border rounded mb-3">
                                            <h6 class="small fw-bold text-primary mb-2">Edit Data Izin Pemohon Sebelum Terbit:</h6>
                                            <p class="text-muted small mb-3">Perubahan identitas di bawah ini juga memperbarui profil akun pemohon.</p>
                                            <div class="row g-2">
                                                <div class="col-12"><h6 class="small fw-bold text-navy mb-0">Identitas Pemohon</h6></div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                                    <input type="text" wire:model="edit_nama_pemohon" class="form-control form-control-sm">
                                                    @error('edit_nama_pemohon') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">NIK</label>
                                                    <input type="text" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="edit_nik_pemohon" maxlength="16" class="form-control form-control-sm">
                                                    @error('edit_nik_pemohon') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                                    <input type="tel" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model="edit_telepon_pemohon" class="form-control form-control-sm">
                                                    @error('edit_telepon_pemohon') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Email <span class="text-danger">*</span></label>
                                                    <input type="email" wire:model="edit_email_pemohon" class="form-control form-control-sm">
                                                    @error('edit_email_pemohon') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-12">
                                                    <label class="small fw-bold">Alamat Pemohon</label>
                                                    <textarea wire:model="edit_alamat_pemohon" rows="2" class="form-control form-control-sm"></textarea>
                                                    @error('edit_alamat_pemohon') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Data Usaha / Objek Izin</h6></div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Nama Usaha / Kegiatan <span class="text-danger">*</span></label>
                                                    <input type="text" wire:model="edit_nama_usaha" class="form-control form-control-sm">
                                                    @error('edit_nama_usaha') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Alamat Usaha <span class="text-danger">*</span></label>
                                                    <textarea wire:model="edit_alamat_usaha" rows="2" class="form-control form-control-sm"></textarea>
                                                    @error('edit_alamat_usaha') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Lokasi Izin</h6></div>
                                                <div class="col-12">
                                                    <label class="small fw-bold">Lokasi Objek Izin <span class="text-danger">*</span></label>
                                                    <input type="text" wire:model="edit_lokasi_izin" class="form-control form-control-sm">
                                                    @error('edit_lokasi_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Latitude <span class="text-danger">*</span></label>
                                                    <input type="number" step="any" min="-90" max="90" wire:model="edit_latitude_izin" class="form-control form-control-sm">
                                                    @error('edit_latitude_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="small fw-bold">Longitude <span class="text-danger">*</span></label>
                                                    <input type="number" step="any" min="-180" max="180" wire:model="edit_longitude_izin" class="form-control form-control-sm">
                                                    @error('edit_longitude_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="col-12">
                                                    <label class="small fw-bold">Catatan / Keterangan Tambahan Lokasi</label>
                                                    <textarea wire:model="edit_catatan_lokasi" rows="2" class="form-control form-control-sm"></textarea>
                                                    @error('edit_catatan_lokasi') <span class="text-danger small">{{ $message }}</span> @enderror
                                                </div>
                                                @if($selectedPermohonan->jenisIzin->field_definitions)
                                                    <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Data Tambahan {{ $selectedPermohonan->jenisIzin->nama }}</h6></div>
                                                    @foreach($selectedPermohonan->jenisIzin->field_definitions as $field)
                                                        @php
                                                            $fieldId = (string) ($field['id'] ?? '');
                                                        @endphp
                                                        <div class="col-md-6" wire:key="admin-custom-input-{{ $fieldId }}">
                                                            <label class="small fw-bold">{{ $field['label'] }} @if($field['is_required'] ?? false)<span class="text-danger">*</span>@else<span class="text-muted">(Opsional)</span>@endif</label>
                                                            @if(($field['type'] ?? 'text') === 'textarea')
                                                                <textarea wire:model="edit_data_input.{{ $fieldId }}" rows="2" class="form-control form-control-sm"></textarea>
                                                            @else
                                                                <input type="{{ in_array($field['type'] ?? 'text', ['text', 'number', 'date', 'email'], true) ? $field['type'] : 'text' }}" wire:model="edit_data_input.{{ $fieldId }}" class="form-control form-control-sm">
                                                            @endif
                                                            @error('edit_data_input.'.$fieldId) <span class="text-danger small">{{ $message }}</span> @enderror
                                                        </div>
                                                    @endforeach
                                                @endif
                                                <div class="col-12">
                                                    <label class="small fw-bold">Catatan Administratif Tambahan</label>
                                                    <textarea wire:model="edit_catatan" rows="2" class="form-control form-control-sm"></textarea>
                                                </div>
                                                @if($selectedPermohonan->izinTerbit)
                                                    <div class="col-12 mt-2"><h6 class="small fw-bold text-navy mb-0">Data Surat Keputusan</h6></div>
                                                    <div class="col-md-6">
                                                        <label class="small fw-bold">Nomor Surat Keputusan <span class="text-danger">*</span></label>
                                                        <input type="text" wire:model="edit_nomor_izin" class="form-control form-control-sm">
                                                        @error('edit_nomor_izin') <span class="text-danger small">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="small fw-bold">Tanggal Terbit <span class="text-danger">*</span></label>
                                                        <input type="date" wire:model="edit_tanggal_terbit" class="form-control form-control-sm">
                                                        @error('edit_tanggal_terbit') <span class="text-danger small">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="small fw-bold">Masa Berlaku</label>
                                                        <div class="form-control form-control-sm bg-light" aria-readonly="true">
                                                            {{ $selectedPermohonan->jenisIzin?->masa_berlaku_label ?? 'Tidak ditentukan' }}
                                                            <span class="d-block text-muted" style="font-size: .72rem;">Tanggal berakhir dihitung otomatis.</span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mt-3 d-flex gap-2">
                                                <button type="button" wire:click="saveEditData" class="btn-custom btn-custom-primary">
                                                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan Data
                                                </button>
                                                <button type="button" wire:click="cancelEditMode" class="btn-custom btn-custom-light">
                                                    Batal
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted small mb-3">Edit data surat sesuai kewenangan Anda pada tahap ini.</p>
                                        <div class="d-flex flex-wrap gap-2">
                                            @if($selectedPermohonan->rekomendasiTeknis->last()?->file_rekomendasi)
                                                <button type="button" wire:click="openRekomendasiModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-secondary font-weight-600">
                                                    <i class="bi bi-file-earmark-text me-1"></i> Periksa Surat Rekomendasi OPD
                                                </button>
                                            @endif
                                            <button type="button" wire:click="cancelEditMode" class="btn-custom btn-custom-light">Tutup Form Edit</button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($selectedPermohonan->status === 'Pengecekan Akhir' && (auth()->user()?->isSuperAdmin() || auth()->user()?->isAdmin()) && !$isEditMode)
                            <div class="card mb-4" style="background-color: #F8FAFC;">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-2">Pengecekan Akhir (Admin DPMPTSP)</h6>
                                    <p class="text-muted small mb-3">Pastikan data dan rekomendasi teknis lengkap. Draf SK akan diperiksa Kepala Bidang sebelum diteruskan kepada Kepala Dinas.</p>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        @if($selectedPermohonan->rekomendasiTeknis->last()?->file_rekomendasi)
                                            <button type="button" wire:click="openRekomendasiModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-sm btn-custom-secondary text-nowrap">
                                                <i class="bi bi-file-earmark-text me-1"></i> Periksa Surat Rekomendasi OPD
                                            </button>
                                        @endif
                                        <button type="button" wire:click="enableEditMode" class="btn-custom btn-custom-sm btn-custom-secondary text-nowrap">
                                            <i class="bi bi-pencil-square me-1"></i> Edit Data Permohonan
                                        </button>
                                        <button type="button" onclick="confirmDrafSk({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-sm btn-custom-primary font-weight-600 text-nowrap">
                                            <i class="bi bi-file-earmark-diff-fill me-1"></i> Terbitkan Draf SK untuk Pemeriksaan Kabid
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($selectedPermohonan->status === 'Approval Kabid' && auth()->user()?->isKabid() && !$isEditMode)
                            <div class="card mb-4" style="background-color: #F8FAFC;">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-1">Pemeriksaan & Persetujuan Draf SK (Kepala Bidang)</h6>
                                    <p class="text-muted small mb-3">Periksa isi dan data pada draf SK. Anda dapat memperbaiki data surat sebelum menyetujui dan meneruskan draf ke Kepala Dinas.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" wire:click="openCetakModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-secondary">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> Pratinjau Draf SK
                                        </button>
                                        <button type="button" wire:click="enableEditMode" class="btn-custom btn-custom-secondary">
                                            <i class="bi bi-pencil-square me-1"></i> Edit Data Surat
                                        </button>
                                        <button type="button" onclick="confirmPersetujuanKabid({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600">
                                            <i class="bi bi-check-circle me-1"></i> Setujui & Teruskan ke Kadis
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- TAHAP 5: PENANDATANGANAN TTD OLEH KEPALA DINAS (KADIS) --}}
                        @if(in_array($selectedPermohonan->status, $kadisSigningStatuses, true) && !$isEditMode)
                            @if(auth()->user()?->isKadis())
                                <div class="card mb-4" style="background-color: #F8FAFC;">
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                            <i class="bi bi-pen-fill text-teal"></i> Penandatanganan Surat Keputusan Izin (Kepala Dinas DPMPTSP)
                                        </h6>
                                        <p class="text-muted small mb-3">
                                            Draf Surat Keputusan Izin telah disetujui. Silakan periksa rincian izin dan bubuhkan tanda tangan agar surat izin resmi diterbitkan kepada pemohon.
                                        </p>

                                        @if(empty(auth()->user()?->tanda_tangan))
                                            <div class="alert alert-warning py-2 px-3 small d-flex align-items-center justify-content-between mb-3">
                                                <span><i class="bi bi-exclamation-triangle-fill me-1"></i> Anda belum mengatur tanda tangan resmi.</span>
                                                <a href="{{ route('tanda-tangan') }}" class="btn-custom btn-custom-sm btn-custom-light">Atur TTD Sekarang</a>
                                            </div>
                                        @endif

                                        @if($selectedPermohonan->izinTerbit)
                                            <div class="p-2 bg-white rounded border mb-3 small">
                                                <span class="fw-bold font-monospace">Nomor Draf SK: {{ $selectedPermohonan->izinTerbit->nomor_izin }}</span> | Tanggal Draf: {{ $selectedPermohonan->izinTerbit->tanggal_terbit?->translatedFormat('d F Y') }}
                                            </div>
                                        @endif

                                        <div class="d-flex flex-wrap gap-2">
                                            @if($selectedPermohonan->rekomendasiTeknis->last()?->file_rekomendasi)
                                                <button type="button" wire:click="openRekomendasiModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-secondary font-weight-600">
                                                    <i class="bi bi-file-earmark-text me-1"></i> Lihat Surat Rekomendasi OPD
                                                </button>
                                            @endif
                                            <button type="button" wire:click="openCetakModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> Pratinjau Draf SK Izin
                                            </button>
                                            @if(!$isEditMode)
                                                <button type="button" wire:click="enableEditMode" class="btn-custom btn-custom-secondary">
                                                    <i class="bi bi-pencil-square me-1"></i> Edit Data Surat
                                                </button>
                                            @endif
                                            <button type="button" onclick="confirmTtdKadis({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-700">
                                                <i class="bi bi-pen-fill me-1"></i> Tandatangani Surat Izin (Kepala Dinas)
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @elseif(auth()->user()?->isSuperAdmin() || auth()->user()?->isAdmin())
                                <div class="card mb-4" style="background-color: #F8FAFC;">
                                    <div class="card-body p-3">
                                            <h6 class="fw-bold text-dark mb-1">Menunggu Penandatanganan Kepala Dinas</h6>
                                            <p class="text-muted small mb-2">Draf Surat Keputusan Izin telah disetujui dan menunggu tanda tangan Kepala Dinas.</p>
                                            @if($selectedPermohonan->izinTerbit)
                                                <div class="p-2 bg-white rounded border mb-3 small d-inline-block">
                                                    <span class="fw-bold font-monospace">Nomor Draf SK: {{ $selectedPermohonan->izinTerbit->nomor_izin }}</span>
                                                </div>
                                            @endif
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" wire:click="openCetakModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary">
                                                    <i class="bi bi-file-earmark-pdf me-1"></i> Pratinjau Draf SK Izin
                                                </button>
                                                <span class="badge bg-secondary-subtle text-secondary py-2 px-3 small">
                                                    <i class="bi bi-lock-fill me-1"></i> Tombol tanda tangan hanya aktif untuk akun Kepala Dinas
                                                </span>
                                            </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        {{-- TAHAP 6: IZIN TELAH TERBIT RESMI KE PEMOHON --}}
                        @if($selectedPermohonan->status === 'Izin Terbit' || $selectedPermohonan->status === 'Terbit')
                            <div class="alert alert-success d-flex flex-wrap align-items-center justify-content-between p-3 mb-4 rounded border-success">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-patch-check-fill fs-2 text-success"></i>
                                    <div>
                                        <strong class="d-block text-dark fs-6">Surat Keputusan Izin Resmi Telah Terbit!</strong>
                                        <div class="small text-muted font-monospace">
                                            No. SK: <strong>{{ $selectedPermohonan->izinTerbit?->nomor_izin ?? '-' }}</strong> &bull; Ditandatangani Kepala Dinas DPMPTSP
                                        </div>
                                    </div>
                                </div>
                                <button type="button" wire:click="openCetakModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600 mt-2 mt-sm-0">
                                    <i class="bi bi-printer-fill me-1"></i> Lihat & Cetak Surat Izin Resmi
                                </button>
                            </div>
                        @endif

                        <!-- ========================================================
                             DETAIL CONTENT: DATA PEMOHON, LOKASI, DOKUMEN, TIMELINE
                             ======================================================== -->
                        <div class="row g-4">
                            <!-- Left Column: Data Permohonan -->
                            <div class="col-lg-7">
                                <div class="card border mb-3">
                                    <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center gap-2">
                                        <i class="bi bi-file-text text-primary"></i> Data Izin & Pemohon
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2">
                                            <div class="col-sm-4 text-muted small">Jenis Izin</div>
                                            <div class="col-sm-8 fw-semibold text-dark">{{ $selectedPermohonan->jenisIzin->nama ?? '-' }}</div>

                                            <div class="col-sm-4 text-muted small">Sektor / OPD</div>
                                            <div class="col-sm-8 text-dark">{{ $selectedPermohonan->jenisIzin->sektor->nama ?? '-' }} ({{ $selectedPermohonan->jenisIzin->opd->nama ?? '-' }})</div>

                                            <div class="col-sm-4 text-muted small">Pemohon</div>
                                            <div class="col-sm-8 fw-semibold text-dark">{{ $selectedPermohonan->user->name ?? '-' }} ({{ $selectedPermohonan->user->email ?? '-' }})</div>

                                            <div class="col-sm-4 text-muted small">NIK / No. HP</div>
                                            <div class="col-sm-8 text-dark">{{ $selectedPermohonan->user->nik ?? '-' }} / {{ $selectedPermohonan->user->phone ?? '-' }}</div>

                                            <div class="col-sm-4 text-muted small">Nama Usaha</div>
                                            <div class="col-sm-8 fw-semibold text-dark">{{ $selectedPermohonan->nama_usaha ?? '-' }}</div>

                                            <div class="col-sm-4 text-muted small">Alamat Usaha</div>
                                            <div class="col-sm-8 text-dark">{{ $selectedPermohonan->alamat_usaha ?? '-' }}</div>

                                            @foreach($selectedPermohonan->data_input ?? [] as $field)
                                                <div class="col-sm-4 text-muted small">{{ $field['label'] ?? 'Data tambahan' }}</div>
                                                <div class="col-sm-8 text-dark">{{ filled($field['value'] ?? null) ? $field['value'] : '-' }}</div>
                                            @endforeach

                                            @if($selectedPermohonan->catatan_lokasi)
                                                <div class="col-sm-4 text-muted small">Catatan Lokasi</div>
                                                <div class="col-sm-8 text-dark small">{{ $selectedPermohonan->catatan_lokasi }}</div>
                                            @endif
                                            @if($selectedPermohonan->catatan && $selectedPermohonan->catatan !== $selectedPermohonan->catatan_lokasi)
                                                <div class="col-sm-4 text-muted small">Catatan Status</div>
                                                <div class="col-sm-8 text-dark small">{{ $selectedPermohonan->catatan }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="card border mb-3">
                                    <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center gap-2">
                                        <i class="bi bi-geo-alt text-danger"></i> Lokasi Izin & Peta
                                    </div>
                                    <div class="card-body p-3">
                                        <p class="mb-2 text-dark">{{ $selectedPermohonan->lokasi_izin }}</p>
                                        @if($selectedPermohonan->latitude_izin && $selectedPermohonan->longitude_izin)
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span class="badge bg-light text-dark border font-monospace">
                                                    Lat: {{ $selectedPermohonan->latitude_izin }}, Lng: {{ $selectedPermohonan->longitude_izin }}
                                                </span>
                                                <a href="https://www.google.com/maps?q={{ $selectedPermohonan->latitude_izin }},{{ $selectedPermohonan->longitude_izin }}" target="_blank" rel="noopener noreferrer" class="btn-custom btn-custom-light">
                                                    <i class="bi bi-google me-1"></i>Buka di Google Maps
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Dokumen Persyaratan -->
                                <div class="card border">
                                    <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center gap-2">
                                        <i class="bi bi-paperclip text-teal"></i> Dokumen Berkas Persyaratan ({{ $selectedPermohonan->dokumenPermohonan->count() }})
                                    </div>
                                    <div class="card-body p-3">
                                        @if($selectedPermohonan->dokumenPermohonan->isNotEmpty())
                                            <div class="list-group list-group-flush">
                                                @foreach($selectedPermohonan->dokumenPermohonan as $doc)
                                                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0 py-2">
                                                        <div class="min-w-0">
                                                            <div class="fw-semibold text-dark">{{ $doc->syaratDokumen->nama ?? 'Dokumen' }}</div>
                                                            <div class="text-muted small text-break">
                                                                <i class="bi {{ strtolower(pathinfo($doc->file_path ?? '', PATHINFO_EXTENSION)) === 'pdf' ? 'bi-file-earmark-pdf' : 'bi-file-earmark-image' }} me-1"></i>{{ $doc->nama_file }}
                                                            </div>
                                                        </div>
                                                        @if($doc->file_path)
                                                            <button type="button" wire:click="openDokumenPreview({{ $doc->id }})" class="btn-custom btn-custom-primary flex-shrink-0">
                                                                <i class="bi bi-eye me-1"></i>Pratinjau
                                                            </button>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted small mb-0">Belum ada dokumen yang terlampir.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Status, Hasil Survei, Rekomendasi OPD & Timeline -->
                            <div class="col-lg-5">
                                <!-- Status Card -->
                                <div class="card border mb-3">
                                    <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center gap-2">
                                        <i class="bi bi-arrow-repeat text-teal"></i> Status Permohonan
                                    </div>
                                    <div class="card-body p-3">
                                        @php
                                            $modalBadgeClass = match($selectedPermohonan->status) {
                                                'Diajukan' => 'status-label--blue',
                                                'Verifikasi Administrasi' => 'status-label--verification',
                                                'Perlu Revisi Dokumen' => 'status-label--revision',
                                                'Survei Lapangan' => 'status-label--teal',
                                                'Pengecekan Akhir', 'Approval Kabid' => 'status-label--blue',
                                                'Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas' => 'status-label--navy',
                                                'Izin Terbit', 'Terbit', 'Selesai' => 'status-label--issued',
                                                'Dibatalkan' => 'status-label--neutral',
                                                default => 'status-label--neutral'
                                            };
                                        @endphp
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <span class="text-muted small">Tahap saat ini</span>
                                            <span class="badge rounded-pill {{ $modalBadgeClass }} px-3 py-2 text-wrap lh-sm">
                                                {{ $selectedPermohonan->status === 'Approval Kabid' ? 'Persetujuan Kepala Bidang' : $selectedPermohonan->status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Surat Rekomendasi OPD (jika ada) -->
                                @if($selectedPermohonan->rekomendasiTeknis->isNotEmpty() || $selectedPermohonan->surveyLapangan->isNotEmpty())
                                    <div class="card border mb-3">
                                        <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center">
                                            <span class="d-flex align-items-center gap-2">
                                                <i class="bi bi-file-earmark-check text-primary"></i> Surat Rekomendasi OPD
                                            </span>
                                        </div>
                                        <div class="card-body p-3">
                                            @foreach($selectedPermohonan->rekomendasiTeknis as $rek)
                                                <div class="mb-2">
                                                    <span class="text-muted small d-block">Nomor Rekomendasi:</span>
                                                    <strong class="font-monospace text-dark">{{ $rek->nomor_rekomendasi }}</strong>
                                                    <div class="small text-muted">Tanggal: {{ $rek->tanggal_rekomendasi?->format('d M Y') }} &bull; OPD: {{ $rek->opd->nama ?? '-' }}</div>
                                                    <div class="small mt-1 text-dark bg-light p-2 rounded">{{ $rek->catatan }}</div>
                                                </div>
                                            @endforeach
                                            @if($selectedPermohonan->rekomendasiTeknis->last()?->file_rekomendasi)
                                                <button type="button" wire:click="openRekomendasiModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-secondary w-100 mt-2 font-weight-600">
                                                    <i class="bi bi-file-earmark-text me-1"></i> Buka Surat Rekomendasi Resmi OPD
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Riwayat & Timeline -->
                                <div class="card border">
                                    <div class="card-header bg-white py-2 fw-bold text-dark d-flex justify-content-start align-items-center gap-2">
                                        <i class="bi bi-clock-history text-secondary"></i> Riwayat & Timeline
                                    </div>
                                    <div class="card-body p-3" style="max-height: 380px; overflow-y: auto;">
                                        @if($selectedPermohonan->riwayatPermohonan->isNotEmpty())
                                            <div class="timeline-simple">
                                                @foreach($selectedPermohonan->riwayatPermohonan as $history)
                                                    <div class="timeline-entry d-flex mb-3">
                                                        <div class="timeline-marker me-3 text-center" style="width: 24px;">
                                                            <i class="bi bi-circle-fill text-primary"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="fw-bold text-dark small">{{ $history->status }}</span>
                                                                <span class="text-muted" style="font-size: 11px;">
                                                                    {{ \Carbon\Carbon::parse($history->created_at)->translatedFormat('d M H:i') }}
                                                                </span>
                                                            </div>
                                                            <p class="text-muted small mb-0">{{ $history->catatan ?? '-' }}</p>
                                                            @if($history->user)
                                                                <small class="text-secondary" style="font-size: 11px;">Oleh: {{ $history->user->name }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted small mb-0">Belum ada riwayat aktivitas.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap gap-2">
                            @if(auth()->user()?->isPemohon() && $selectedPermohonan->izinTerbit?->hasSignature())
                                <a href="{{ route('permohonan.sk.download', $selectedPermohonan) }}" class="btn-custom btn-custom-primary">
                                    <i class="bi bi-download me-1"></i> Unduh Surat Keputusan Izin
                                </a>
                            @endif
                            @if(auth()->user()?->isPemohon() !== true && ($selectedPermohonan->izinTerbit || in_array($selectedPermohonan->status, ['Menunggu Tanda Tangan Kepala Dinas', 'Izin Terbit', 'Terbit'])))
                                <button type="button" wire:click="openCetakModal({{ $selectedPermohonan->id }})" class="btn-custom btn-custom-primary font-weight-600">
                                    <i class="bi bi-printer me-1"></i> Lihat Surat Keputusan Izin
                                </button>
                            @endif
                        </div>
                        <a href="{{ route('permohonan.index') }}" class="btn-custom btn-custom-light">Kembali ke Daftar</a>
                    </div>
        </section>
    @endif

    <!-- Preview Document Requirement -->
    @if($isDokumenPreviewOpen && $selectedPermohonan)
        @php($previewDocument = $selectedPermohonan->dokumenPermohonan->firstWhere('id', $previewDokumenId))
        @if($previewDocument)
            @php($previewExtension = strtolower(pathinfo($previewDocument->file_path, PATHINFO_EXTENSION)))
            <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="dokumen-preview-title" style="z-index: 1080; background-color: rgba(15, 23, 42, 0.78);">
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document" style="max-width: 1100px; height: calc(100% - 2rem); margin-top: 1rem; margin-bottom: 1rem;">
                    <div class="modal-content shadow-lg border-0" style="height: 100%; border-radius: 16px;">
                        <div class="modal-header bg-light border-0 px-4 py-3">
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-1" id="dokumen-preview-title">Pratinjau Dokumen Persyaratan</h5>
                                <div class="text-muted small">{{ $previewDocument->syaratDokumen->nama ?? 'Dokumen' }} &middot; {{ $previewDocument->nama_file }}</div>
                            </div>
                            <button type="button" class="btn-close" wire:click="closeDokumenPreview" aria-label="Tutup pratinjau"></button>
                        </div>
                        <div class="modal-body p-0 bg-light" style="min-height: 0; flex: 1 1 auto;">
                            @if($previewExtension === 'pdf')
                                <iframe src="{{ route('permohonan.dokumen.preview', $previewDocument) }}" title="Pratinjau {{ $previewDocument->nama_file }}" style="width: 100%; height: 100%; min-height: 60vh; border: 0;"></iframe>
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 p-3" style="min-height: 60vh; overflow: auto;">
                                    <img src="{{ route('permohonan.dokumen.preview', $previewDocument) }}" alt="Pratinjau {{ $previewDocument->nama_file }}" class="img-fluid" style="max-height: 75vh; object-fit: contain;">
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer bg-white border-0 px-4 py-3">
                            <a href="{{ route('permohonan.dokumen.preview', ['dokumen' => $previewDocument, 'download' => 1]) }}" class="btn-custom btn-custom-primary">
                                <i class="bi bi-download me-1"></i> Unduh Dokumen
                            </a>
                            <button type="button" class="btn-custom btn-custom-light" wire:click="closeDokumenPreview">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Pratinjau Surat Keputusan Izin -->
    @if($isCetakModalOpen && $selectedPermohonan)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(15, 23, 42, 0.75); backdrop-filter: blur(5px); overflow-y: auto;" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document" style="height: calc(100% - 2rem); max-height: calc(100vh - 2rem); margin-top: 1rem; margin-bottom: 1rem;">
                <div class="modal-content shadow-lg border-0" style="height: 100%; max-height: 100%; border-radius: 16px;">
                    <div class="modal-header bg-light border-0 px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="flex-shrink: 0;">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="modal-title fw-bold text-dark mb-0">Surat Keputusan Izin Resmi</h5>
                                <span class="badge status-label--issued font-monospace small">
                                    <i class="bi bi-file-earmark-check me-1"></i>{{ $selectedPermohonan->izinTerbit?->hasSignature() ? 'SK Telah Ditandatangani' : 'Pratinjau Draf SK' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-close ms-2" wire:click="closeCetakModal" aria-label="Close"></button>
                        </div>
                    </div>

                    <div class="modal-body p-4 bg-white position-relative" id="surat-izin-printable" style="min-height: 0; flex: 1 1 auto; overflow-y: auto; overscroll-behavior: contain; font-family: 'Times New Roman', Times, serif; color: #000;">
                        <div style="position: relative;">
                            <div style="position: absolute; top: 50%; left: 50%; width: 260px; max-width: 42%; transform: translate(-50%, -50%); opacity: 0.06; pointer-events: none; z-index: 0; text-align: center;">
                                <img src="{{ asset('images/logo-solok-selatan.png') }}" alt="" style="display: block; width: 100%; height: auto; filter: grayscale(100%);">
                            </div>

                            <div style="position: relative; z-index: 1;">
                                <x-surat-izin.kop />

                                @if($selectedPermohonan->kategori_template === 'kesehatan')
                                    <x-surat-izin.kesehatan :selectedPermohonan="$selectedPermohonan" :kadisUser="$kadisUser ?? null" />
                                @elseif($selectedPermohonan->izinTerbit?->isi_surat_terbit)
                                    <div class="surat-template-content">{!! $selectedPermohonan->izinTerbit->isi_surat_terbit !!}</div>
                                @elseif($selectedPermohonan->jenisIzin?->templateSurat)
                                    <div class="surat-template-content">{!! $selectedPermohonan->jenisIzin->templateSurat->renderFor($selectedPermohonan) !!}</div>
                                @else
                                    <div class="surat-template-content">
                                        <div class="text-center mb-4">
                                            <h5 class="fw-bold mb-1">SURAT KEPUTUSAN KEPALA DINAS</h5>
                                            <div>Nomor: {{ $selectedPermohonan->izinTerbit?->nomor_izin ?? $selectedPermohonan->no_registrasi }}</div>
                                        </div>
                                        <p>Memberikan izin kepada:</p>
                                        <table class="table table-bordered">
                                            <tr><td style="width: 200px;">Nama Pemohon</td><td>{{ $selectedPermohonan->user?->name ?? '-' }}</td></tr>
                                            <tr><td>Nama Usaha / Kegiatan</td><td>{{ $selectedPermohonan->nama_usaha }}</td></tr>
                                            <tr><td>Lokasi Usaha</td><td>{{ $selectedPermohonan->lokasi_izin ?? $selectedPermohonan->alamat_usaha }}</td></tr>
                                            <tr><td>Jenis Izin</td><td>{{ $selectedPermohonan->jenisIzin?->nama }}</td></tr>
                                        </table>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-0 px-4 py-3 d-flex justify-content-end" style="flex-shrink: 0;">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn-custom btn-custom-light" wire:click="closeCetakModal">Tutup</button>
                            <button type="button" onclick="printElement('surat-izin-printable')" class="btn-custom btn-custom-primary font-weight-600">
                                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Surat Rekomendasi Teknis OPD -->
    @if($isRekomendasiModalOpen && $selectedPermohonan)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(15, 23, 42, 0.75); backdrop-filter: blur(5px);" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content shadow-lg border-0" style="border-radius: 16px;">
                    <div class="modal-header bg-light border-0 px-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-check fs-5 text-info"></i>
                            <h5 class="modal-title fw-bold text-dark mb-0">Surat Rekomendasi Teknis OPD</h5>
                        </div>
                        <button type="button" class="btn-close" wire:click="closeRekomendasiModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 bg-white">
                        @if($rekomendasi)
                            <div class="card bg-light border-0 mb-3 p-3 rounded-3">
                                <div class="row g-2 small">
                                    <div class="col-sm-6">
                                        <span class="text-muted d-block">Nomor Rekomendasi:</span>
                                        <strong class="text-dark">{{ $rekomendasi->nomor_rekomendasi ?: '-' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted d-block">Nama Usaha:</span>
                                        <strong class="text-dark">{{ $selectedPermohonan->nama_usaha }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted d-block">Status Rekomendasi:</span>
                                        <span class="badge status-label--teal">{{ $rekomendasi->status }}</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted d-block">Tanggal:</span>
                                        <span>{{ $rekomendasi->tanggal_rekomendasi ? $rekomendasi->tanggal_rekomendasi->translatedFormat('d F Y') : '-' }}</span>
                                    </div>
                                    @if($rekomendasi->catatan)
                                        <div class="col-12 mt-2">
                                            <span class="text-muted d-block">Catatan Teknis:</span>
                                            <p class="mb-0 text-secondary">{{ $rekomendasi->catatan }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($rekomendasi?->file_rekomendasi)
                            <iframe
                                src="{{ route('permohonan.rekomendasi.preview', $selectedPermohonan) }}"
                                title="Pratinjau surat rekomendasi OPD"
                                class="w-100 border rounded"
                                style="height: 70vh; min-height: 480px;"
                            ></iframe>
                        @elseif(! $rekomendasi)
                            <div class="alert alert-light border mb-0">Surat rekomendasi belum diterbitkan oleh OPD terkait.</div>
                        @endif
                    </div>
                    <div class="modal-footer bg-light border-0 px-4 py-3 d-flex justify-content-between">
                        <button type="button" class="btn-custom btn-custom-light" wire:click="closeRekomendasiModal">Tutup</button>
                        @if($rekomendasi?->file_rekomendasi)
                            <a href="{{ route('permohonan.rekomendasi.preview', $selectedPermohonan) }}" target="_blank" rel="noopener" class="btn-custom btn-custom-primary">
                                <i class="bi bi-download me-1"></i> Buka / Unduh PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- SweetAlert Action Script Handlers -->
<script>
    // SweetAlert Konfirmasi Berkas Administrasi (2 Pilihan: Sudah Lengkap / Perlu Revisi)
    function confirmVerifikasiAdmin(id) {
        Swal.fire({
            title: 'Verifikasi Berkas Administrasi',
            text: 'Tentukan hasil verifikasi administrasi berkas permohonan ini:',
            icon: 'question',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-check-circle-fill me-1"></i> Sudah Lengkap',
            denyButtonText: '<i class="bi bi-exclamation-triangle-fill me-1"></i> Perlu Revisi',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#1D63DC',
            denyButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            focusConfirm: true,
            reverseButtons: false,
        }).then((result) => {
            if (result.isConfirmed) {
                @this.konfirmasiBerkas(id, 'lengkap');
            } else if (result.isDenied) {
                Swal.fire({
                    title: 'Catatan Revisi Dokumen',
                    input: 'textarea',
                    inputLabel: 'Tuliskan catatan kekurangan atau berkas yang perlu diperbaiki oleh pemohon:',
                    inputPlaceholder: 'Contoh: Berkas KTP buram, silakan unggah ulang scan KTP asli yang jelas...',
                    inputValidator: (value) => {
                        if (!value || !value.trim()) {
                            return 'Catatan perbaikan wajib diisi!';
                        }
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Kirim Catatan Revisi',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                }).then((revResult) => {
                    if (revResult.isConfirmed) {
                        @this.konfirmasiBerkas(id, 'revisi', revResult.value);
                    }
                });
            }
        });
    }

    // SweetAlert Konfirmasi Draf SK Izin oleh Admin DPMPTSP
    function confirmDrafSk(id) {
        Swal.fire({
            title: 'Terbitkan Draf SK Izin?',
            text: 'Pastikan data permohonan dan rekomendasi telah sesuai. Draf SK akan diteruskan ke Kepala Bidang untuk diperiksa.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-file-earmark-check me-1"></i> Ya, Terbitkan Draf SK!',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#1D63DC',
            cancelButtonColor: '#6c757d',
        }).then((result) => {
            if (result.isConfirmed) {
                @this.konfirmasiDrafSk(id);
            }
        });
    }

    function confirmPersetujuanKabid(id) {
        Swal.fire({
            title: 'Setujui draf Surat Keputusan?',
            text: 'Draf SK akan diteruskan kepada Kepala Dinas untuk penandatanganan surat izin.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, setujui',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#1D63DC',
            cancelButtonColor: '#6c757d',
        }).then((result) => {
            if (result.isConfirmed) {
                @this.konfirmasiPersetujuanKabid(id);
            }
        });
    }

    // SweetAlert Penandatanganan Surat Izin oleh Kadis
    function confirmTtdKadis(id) {
        Swal.fire({
            title: 'Penandatanganan Surat Izin',
            text: 'Apakah Anda yakin ingin menandatangani Surat Keputusan Izin ini? Tanda tangan Anda akan dibubuhkan dan izin langsung diterbitkan kepada pemohon.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-pen-fill me-1"></i> Ya, Tandatangani Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#1D63DC',
            cancelButtonColor: '#6c757d',
        }).then((result) => {
            if (result.isConfirmed) {
                @this.tandatanganiSurat(id);
            }
        });
    }

    // SweetAlert Pembatalan Permohonan oleh Pemohon
    function confirmBatalkanPermohonan(id) {
        Swal.fire({
            title: 'Batalkan Permohonan Izin?',
            text: 'Apakah Anda yakin ingin membatalkan permohonan ini? Permohonan yang dibatalkan tidak dapat diproses lebih lanjut.',
            icon: 'warning',
            input: 'textarea',
            inputPlaceholder: 'Tuliskan alasan pembatalan (opsional)...',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-x-circle me-1"></i> Ya, Batalkan Permohonan',
            cancelButtonText: 'Tidak, Tetap Lanjutkan',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                @this.batalkanPermohonan(id, result.value);
            }
        });
    }

    // Helper Cetak Khusus Elemen Dokumen Resmi (Aman & Tanpa Kebocoran Tag HTML)
    function printElement(elementId) {
        var content = document.getElementById(elementId);
        if (!content) {
            window.print();
            return;
        }

        var printFrame = document.createElement('iframe');
        printFrame.style.position = 'fixed';
        printFrame.style.right = '0';
        printFrame.style.bottom = '0';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        document.body.appendChild(printFrame);

        var doc = printFrame.contentWindow.document;
        doc.open();
        doc.write('<!DOCTYPE html><html><head><title>Surat Keputusan Izin Resmi - DPMPTSP Solok Selatan<\/title>');
        doc.write('<link href="{{ asset('template/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">');
        doc.write('<link rel="stylesheet" href="{{ asset('template/libs/bootstrap-icons/bootstrap-icons.css') }}">');
        doc.write('<style>.surat-template-content hr{height:0;margin:.8rem 0;border:0;border-top:3px double #000;background:transparent;}<\\/style>');
        doc.write('<style>@page{size:A4 portrait;margin:1.2cm 1.5cm;}body{margin:0;padding:0;font-family:\'Times New Roman\',Times,serif;color:#000;-webkit-print-color-adjust:exact;print-color-adjust:exact;}table{border-collapse:collapse;}.surat-template-content{font-family:\'Times New Roman\',Times,serif;font-size:12pt;line-height:1.5;}.surat-template-content table{width:100%;margin:1rem 0;border-collapse:collapse;}.surat-template-content td,.surat-template-content th{padding:.25rem .4rem;border:1px solid #b9b9b9;vertical-align:top;}.no-print{display:none !important;}<\/style>');
        doc.write('<\/head><body>');
        doc.write(content.innerHTML);
        doc.write('<\/body><\/html>');
        doc.close();

        setTimeout(function() {
            printFrame.contentWindow.focus();
            printFrame.contentWindow.print();
            setTimeout(function() {
                if (document.body.contains(printFrame)) {
                    document.body.removeChild(printFrame);
                }
            }, 1000);
        }, 500);
    }
</script>
