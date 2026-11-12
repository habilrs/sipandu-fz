<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">{{ $jenisIzinIdBeingEdited ? 'Edit Jenis Izin' : 'Tambah Jenis Izin Baru' }}</h1>
            <p class="page-subtitle">Atur informasi layanan, dokumen persyaratan, dan input khusus pada surat izin.</p>
        </div>
        <a href="{{ route('jenis-izin.index') }}" class="btn-custom btn-custom-light"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
    <div class="table-card-custom overflow-hidden">
            <!-- Navigation Tabs: Data layanan, syarat berkas, dan input surat -->
                    <div class="px-4 pt-3 pb-0 border-bottom" style="background-color: #FAFCFB; border-color: rgba(11, 19, 15, 0.08) !important;">
                        <ul class="nav nav-pills gap-2 pb-3" role="tablist">
                            <li class="nav-item">
                                <button 
                                    type="button" 
                                    wire:click="$set('activeModalTab', 'info')" 
                                    class="btn-custom btn-custom-sm {{ $activeModalTab === 'info' ? 'btn-custom-primary' : 'btn-custom-light' }}"
                                    style="border-radius: var(--radius-md);"
                                    id="tab-info-layanan"
                                >
                                    <i class="bi bi-info-circle me-1"></i> 1. Informasi Layanan & Alur
                                </button>
                            </li>
                            <li class="nav-item">
                                <button 
                                    type="button" 
                                    wire:click="$set('activeModalTab', 'syarat')" 
                                    class="btn-custom btn-custom-sm {{ $activeModalTab === 'syarat' ? 'btn-custom-primary' : 'btn-custom-light' }}"
                                    style="border-radius: var(--radius-md);"
                                    id="tab-dokumen-syarat"
                                >
                                    <i class="bi bi-folder-check me-1"></i> 2. Dokumen Syarat Pemohon
                                    <span class="badge ms-1" style="{{ $activeModalTab === 'syarat' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: rgba(7,47,31,0.1); color: var(--brand-forest-dark);' }}">
                                        {{ count($syaratList) }}
                                    </span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button
                                    type="button"
                                    wire:click="$set('activeModalTab', 'input')"
                                    class="btn-custom btn-custom-sm {{ $activeModalTab === 'input' ? 'btn-custom-primary' : 'btn-custom-light' }}"
                                    style="border-radius: var(--radius-md);"
                                    id="tab-input-surat"
                                >
                                    <i class="bi bi-braces me-1"></i> 3. Input & Query Surat
                                    <span class="badge ms-1" style="{{ $activeModalTab === 'input' ? 'background: rgba(255,255,255,0.25); color: #fff;' : 'background: rgba(7,47,31,0.1); color: var(--brand-forest-dark);' }}">
                                        {{ count($fieldDefinitions) }}
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    
        <form wire:submit="save">
                        <div class="p-4">
                            
                            <!-- TAB 1: INFORMASI UMUM & ALUR PERIZINAN -->
                            @if($activeModalTab === 'info')
                                <div class="row g-3">
                                    
                                    <!-- Nama Layanan Jenis Izin -->
                                    <div class="col-md-12">
                                        <label class="form-label-custom" for="input-izin-nama">Nama Layanan Jenis Izin <span class="text-danger">*</span></label>
                                        <input 
                                            type="text" 
                                            id="input-izin-nama"
                                            wire:model="nama" 
                                            class="form-control-custom @error('nama') is-invalid-custom @enderror" 
                                            placeholder="Contoh: Persetujuan Bangunan Gedung (PBG)"
                                        >
                                        @error('nama') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Instansi OPD Teknis Pengampu -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom" for="select-izin-opd">
                                            <i class="bi bi-building text-success me-2"></i> Instansi OPD Teknis Pengampu
                                        </label>
                                        <select wire:model="opd_id" id="select-izin-opd" class="form-select-custom @error('opd_id') is-invalid-custom @enderror">
                                            <option value="">-- Tanpa OPD (Izin Mandiri DPMPTSP) --</option>
                                            @foreach($opds as $opd)
                                                <option value="{{ $opd->id }}">{{ $opd->singkatan ? $opd->singkatan . ' - ' . $opd->nama : $opd->nama }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                            Pilih OPD teknis yang berwenang memvalidasi dan menerbitkan rekomendasi teknis.
                                        </small>
                                        @error('opd_id') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                    </div>

                                    <!-- Estimasi Waktu Penyelesaian -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Estimasi Waktu Penyelesaian</label>
                                        <div class="row g-2">
                                            <div class="col-7">
                                                <input type="number" min="1" step="1" inputmode="numeric" wire:model="estimasi_waktu_jumlah" class="form-control-custom @error('estimasi_waktu_jumlah') is-invalid-custom @enderror" placeholder="Masukkan angka">
                                            </div>
                                            <div class="col-5">
                                                <select wire:model="estimasi_waktu_satuan" class="form-select-custom @error('estimasi_waktu_satuan') is-invalid-custom @enderror" aria-label="Satuan estimasi waktu">
                                                    <option value="hari">Hari</option>
                                                    <option value="bulan">Bulan</option>
                                                    <option value="tahun">Tahun</option>
                                                </select>
                                            </div>
                                        </div>
                                        @error('estimasi_waktu_jumlah') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                        @error('estimasi_waktu_satuan') <div class="form-feedback-custom invalid-custom">Pilih hari, bulan, atau tahun.</div> @enderror
                                    </div>

                                    <!-- Masa Berlaku Izin -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Masa Berlaku Izin</label>
                                        <div class="row g-2">
                                            <div class="col-7">
                                                <input type="number" min="1" step="1" inputmode="numeric" wire:model="masa_berlaku_jumlah" @disabled($masaBerlakuTanpaBatas) class="form-control-custom @error('masa_berlaku_jumlah') is-invalid-custom @enderror" placeholder="Masukkan angka">
                                            </div>
                                            <div class="col-5">
                                                <select wire:model="masa_berlaku_satuan" @disabled($masaBerlakuTanpaBatas) class="form-select-custom @error('masa_berlaku_satuan') is-invalid-custom @enderror" aria-label="Satuan masa berlaku">
                                                    <option value="hari">Hari</option>
                                                    <option value="bulan">Bulan</option>
                                                    <option value="tahun">Tahun</option>
                                                </select>
                                            </div>
                                        </div>
                                        @error('masa_berlaku_jumlah') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                        @error('masa_berlaku_satuan') <div class="form-feedback-custom invalid-custom">Pilih hari, bulan, atau tahun.</div> @enderror
                                        <label class="form-switch-custom cursor-pointer mt-2 mb-0">
                                            <input class="form-switch-input-custom" type="checkbox" wire:model.live="masaBerlakuTanpaBatas">
                                            <span class="font-weight-600 text-main ms-2" style="font-size: 0.85rem;">Berlaku tanpa batas</span>
                                        </label>
                                    </div>

                                    <!-- Workflow Toggles & Active Switch -->
                                    <div class="col-12 py-2">
                                        <div class="row g-3 p-3 rounded" style="background-color: rgba(7, 47, 31, 0.04); border: 1px dashed rgba(7, 47, 31, 0.15);">
                                            
                                            <!-- Butuh Rekomendasi Teknis -->
                                            <div class="col-md-4">
                                                <label class="form-switch-custom cursor-pointer mb-0">
                                                    <input 
                                                        class="form-switch-input-custom" 
                                                        type="checkbox" 
                                                        id="butuhRekomendasiSwitch" 
                                                        wire:model="butuh_rekomendasi"
                                                    >
                                                    <span class="font-weight-600 text-main ms-2" style="font-size: 0.85rem;">
                                                        Rekomendasi Teknis OPD
                                                    </span>
                                                </label>
                                                <small class="text-muted d-block mt-1 ms-4" style="font-size: 0.725rem;">
                                                    Memerlukan telaah teknis dari OPD terkait sebelum izin diproses.
                                                </small>
                                            </div>

                                            <!-- Butuh Survei Lapangan -->
                                            <div class="col-md-4">
                                                <label class="form-switch-custom cursor-pointer mb-0">
                                                    <input 
                                                        class="form-switch-input-custom" 
                                                        type="checkbox" 
                                                        id="butuhSurveySwitch" 
                                                        wire:model="butuh_survey"
                                                    >
                                                    <span class="font-weight-600 text-main ms-2" style="font-size: 0.85rem;">
                                                        Survei Lapangan
                                                    </span>
                                                </label>
                                                <small class="text-muted d-block mt-1 ms-4" style="font-size: 0.725rem;">
                                                    Memerlukan tinjauan lokasi langsung oleh tim teknis.
                                                </small>
                                            </div>

                                            <!-- Status Aktif Layanan -->
                                            <div class="col-md-4">
                                                <label class="form-switch-custom cursor-pointer mb-0">
                                                    <input 
                                                        class="form-switch-input-custom" 
                                                        type="checkbox" 
                                                        id="isActiveIzinSwitch" 
                                                        wire:model="is_active"
                                                    >
                                                    <span class="font-weight-600 text-main ms-2" style="font-size: 0.85rem;">
                                                        Status Layanan Aktif
                                                    </span>
                                                </label>
                                                <small class="text-muted d-block mt-1 ms-4" style="font-size: 0.725rem;">
                                                    Dapat diajukan permohonan izinnya oleh masyarakat.
                                                </small>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Keterangan / Deskripsi Layanan -->
                                    <div class="col-12">
                                        <label class="form-label-custom" for="input-izin-keterangan">Keterangan / Deskripsi Layanan</label>
                                        <textarea 
                                            id="input-izin-keterangan"
                                            wire:model="keterangan" 
                                            rows="3" 
                                            class="form-control-custom @error('keterangan') is-invalid-custom @enderror" 
                                            placeholder="Masukkan penjelasan mengenai persyaratan, regulasi dasar hukum, atau cakupan izin ini..."
                                        ></textarea>
                                        @error('keterangan') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                    </div>

                                </div>
                            @endif

                            <!-- TAB 2: DOKUMEN SYARAT PEMOHON -->
                            @if($activeModalTab === 'syarat')
                                <div>
                                    <!-- Info Box -->
                                    <div class="p-3 mb-3 rounded d-flex align-items-start gap-3" style="background-color: rgba(7, 47, 31, 0.04); border: 1px solid rgba(7, 47, 31, 0.1);">
                                        <i class="bi bi-info-circle-fill text-success fs-5 mt-0.5 flex-shrink-0"></i>
                                        <div style="font-size: 0.85rem; line-height: 1.45;">
                                            <strong class="d-block text-main mb-1">Daftar Dokumen Syarat yang Wajib / Opsional Diunggah Pemohon</strong>
                                            Pemohon izin wajib mengunggah file (format PDF atau gambar) untuk setiap dokumen yang Anda tentukan di bawah ini saat mengajukan permohonan. Anda dapat menambahkan, mengubah nama syarat, petunjuk berkas, kewajiban unggah, serta mengatur urutan dokumen.
                                        </div>
                                    </div>

                                    <!-- Quick Suggestions / Chips -->
                                    <div class="mb-3 d-flex flex-wrap align-items-center gap-2 p-2 rounded" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.06);">
                                        <span class="text-muted small font-weight-600 me-1" style="font-size: 0.775rem;">
                                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Tambah Dokumen Cepat:
                                        </span>
                                        <button type="button" wire:click="addSyarat('KTP Pemohon / Penanggung Jawab', 'Scan KTP asli berwarna yang masih berlaku.', true)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + KTP
                                        </button>
                                        <button type="button" wire:click="addSyarat('NPWP Pemohon / Perusahaan', 'Scan kartu NPWP yang masih aktif.', true)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + NPWP
                                        </button>
                                        <button type="button" wire:click="addSyarat('Nomor Induk Berusaha (NIB)', 'Dokumen NIB dari OSS yang masih berlaku.', true)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + NIB
                                        </button>
                                        <button type="button" wire:click="addSyarat('Sertifikat Tanah / Bukti Hak Milik', 'Sertifikat hak milik atau surat perjanjian sewa menyewa.', true)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + Bukti Hak Tanah
                                        </button>
                                        <button type="button" wire:click="addSyarat('Gambar Denah / Rencana Bangunan', 'Dokumen gambar rencana arsitektur dalam format PDF.', true)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + Gambar / Denah
                                        </button>
                                        <button type="button" wire:click="addSyarat('Surat Pernyataan Pemohon', 'Surat pernyataan keabsahan dokumen bermaterai.', false)" class="btn-custom btn-custom-sm btn-custom-light" style="font-size: 0.75rem; padding: 0.2rem 0.6rem;">
                                            + Surat Pernyataan
                                        </button>
                                    </div>

                                    <!-- Syarat Dokumen List Repeater -->
                                    <div class="d-flex flex-column gap-2 mb-3" id="syarat-dokumen-repeater">
                                        @forelse($syaratList as $index => $item)
                                            <div class="p-3 rounded" style="background-color: #FFFFFF; border: 1px solid rgba(11, 19, 15, 0.12); box-shadow: 0 1px 3px rgba(0,0,0,0.03);" wire:key="syarat-item-{{ $index }}">
                                                <div class="row g-2 align-items-center">
                                                    
                                                    <!-- Urutan Badge & Reorder -->
                                                    <div class="col-auto d-flex flex-column align-items-center justify-content-center" style="min-width: 48px;">
                                                        <span class="badge mb-1" style="background-color: var(--brand-forest-dark); color: #fff; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm);" title="Nomor Urut Syarat">
                                                            #{{ $index + 1 }}
                                                        </span>
                                                        <div class="d-flex gap-1">
                                                            <button 
                                                                type="button" 
                                                                wire:click="moveSyaratUp({{ $index }})" 
                                                                class="btn-custom btn-custom-sm btn-custom-light p-0 d-flex align-items-center justify-content-center {{ $loop->first ? 'disabled opacity-25' : '' }}" 
                                                                style="width: 22px; height: 20px; font-size: 0.65rem;" 
                                                                title="Pindahkan ke atas"
                                                                @disabled($loop->first)
                                                            >
                                                                <i class="bi bi-chevron-up"></i>
                                                            </button>
                                                            <button 
                                                                type="button" 
                                                                wire:click="moveSyaratDown({{ $index }})" 
                                                                class="btn-custom btn-custom-sm btn-custom-light p-0 d-flex align-items-center justify-content-center {{ $loop->last ? 'disabled opacity-25' : '' }}" 
                                                                style="width: 22px; height: 20px; font-size: 0.65rem;" 
                                                                title="Pindahkan ke bawah"
                                                                @disabled($loop->last)
                                                            >
                                                                <i class="bi bi-chevron-down"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Nama Dokumen Syarat -->
                                                    <div class="col-md-5">
                                                        <label class="form-label-custom mb-1" style="font-size: 0.775rem;">
                                                            Nama Dokumen Syarat <span class="text-danger">*</span>
                                                        </label>
                                                        <input 
                                                            type="text" 
                                                            wire:model="syaratList.{{ $index }}.nama" 
                                                            class="form-control-custom form-control-custom-sm @error('syaratList.'.$index.'.nama') is-invalid-custom @enderror"
                                                            placeholder="Contoh: KTP Pemohon / NPWP / Ijazah"
                                                            id="input-syarat-nama-{{ $index }}"
                                                        >
                                                        @error('syaratList.'.$index.'.nama')
                                                            <div class="form-feedback-custom invalid-custom" style="font-size: 0.725rem;">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Petunjuk / Keterangan Dokumen -->
                                                    <div class="col-md-4">
                                                        <label class="form-label-custom mb-1" style="font-size: 0.775rem;">
                                                            Petunjuk / Format Berkas <span class="text-muted">(Opsional)</span>
                                                        </label>
                                                        <input 
                                                            type="text" 
                                                            wire:model="syaratList.{{ $index }}.keterangan" 
                                                            class="form-control-custom form-control-custom-sm @error('syaratList.'.$index.'.keterangan') is-invalid-custom @enderror"
                                                            placeholder="Contoh: Format PDF / JPG, maks. 2MB"
                                                            id="input-syarat-keterangan-{{ $index }}"
                                                        >
                                                        @error('syaratList.'.$index.'.keterangan')
                                                            <div class="form-feedback-custom invalid-custom" style="font-size: 0.725rem;">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Wajib Upload Switch -->
                                                    <div class="col-md-2 d-flex flex-column pt-3">
                                                        <label class="form-switch-custom cursor-pointer mb-0">
                                                            <input 
                                                                class="form-switch-input-custom" 
                                                                type="checkbox" 
                                                                wire:model="syaratList.{{ $index }}.is_required"
                                                                id="switch-required-{{ $index }}"
                                                            >
                                                            <span class="ms-2 font-weight-600" style="font-size: 0.775rem; color: {{ ($syaratList[$index]['is_required'] ?? true) ? '#d9534f' : 'var(--text-muted-green)' }};">
                                                                {{ ($syaratList[$index]['is_required'] ?? true) ? 'Wajib Upload' : 'Opsional' }}
                                                            </span>
                                                        </label>
                                                    </div>

                                                    <!-- Tombol Hapus Baris -->
                                                    <div class="col-auto d-flex align-items-center pt-3">
                                                        <button 
                                                            type="button" 
                                                            wire:click="removeSyarat({{ $index }})" 
                                                            class="btn-custom btn-custom-sm btn-custom-outline-danger p-0 d-flex align-items-center justify-content-center" 
                                                            style="width: 32px; height: 32px; border-radius: var(--radius-md);"
                                                            title="Hapus Syarat Ini"
                                                            id="btn-remove-syarat-{{ $index }}"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center py-5 rounded" style="background-color: #FAFCFB; border: 2px dashed rgba(11, 19, 15, 0.15);">
                                                <i class="bi bi-folder2-open text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                                <h6 class="font-weight-700 text-main mt-2 mb-1">Belum Ada Dokumen Syarat</h6>
                                                <p class="text-muted small mb-3">Klik tombol di bawah ini atau pilih salah satu tombol template cepat di atas untuk menambahkan berkas persyaratan.</p>
                                                <button type="button" wire:click="addSyarat" class="btn-custom btn-custom-sm btn-custom-secondary" id="btn-add-first-syarat">
                                                    <i class="bi bi-plus-circle me-1"></i> Tambah Dokumen Syarat Pertama
                                                </button>
                                            </div>
                                        @endforelse
                                    </div>

                                    <!-- Add New Row Button -->
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                                        <button type="button" wire:click="addSyarat" class="btn-custom btn-custom-sm btn-custom-secondary" id="btn-add-syarat-row">
                                            <i class="bi bi-plus-lg me-1"></i> Tambah Dokumen Syarat Baru
                                        </button>
                                        <div class="text-muted small" style="font-size: 0.8rem;">
                                            Total: <strong class="text-dark">{{ count($syaratList) }}</strong> dokumen persyaratan pemohon
                                        </div>
                                    </div>

                                </div>
                            @endif

                            @if($activeModalTab === 'input')
                                <section aria-labelledby="custom-input-title">
                                    <div class="p-3 mb-3 rounded" style="background-color: rgba(7, 47, 31, 0.04); border: 1px solid rgba(7, 47, 31, 0.1);">
                                        <h6 id="custom-input-title" class="font-weight-700 text-main mb-1">Data tambahan yang diminta dari pemohon</h6>
                                        <p class="text-muted small mb-0">Data profil pemohon seperti nama dan NIK sudah tersedia sebagai query umum. Tambahkan kolom khusus untuk jenis izin ini; query-nya bisa disisipkan saat membuat template surat.</p>
                                    </div>

                                    <div class="d-flex flex-column gap-3">
                                        @forelse($fieldDefinitions as $index => $field)
                                            <div class="p-3 rounded" style="background-color: #FFFFFF; border: 1px solid rgba(11, 19, 15, 0.12);" wire:key="field-definition-{{ $field['id'] }}">
                                                <div class="row g-3 align-items-end">
                                                    <div class="col-md-4">
                                                        <label for="field-label-{{ $index }}" class="form-label-custom">Nama input <span class="text-danger">*</span></label>
                                                        <input id="field-label-{{ $index }}" type="text" wire:model="fieldDefinitions.{{ $index }}.label" class="form-control-custom @error('fieldDefinitions.'.$index.'.label') is-invalid-custom @enderror" placeholder="Contoh: Nomor STR">
                                                        @error('fieldDefinitions.'.$index.'.label') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="field-query-{{ $index }}" class="form-label-custom">Query surat <span class="text-danger">*</span></label>
                                                        <input id="field-query-{{ $index }}" type="text" wire:model="fieldDefinitions.{{ $index }}.query" class="form-control-custom font-monospace @error('fieldDefinitions.'.$index.'.query') is-invalid-custom @enderror" placeholder="nomor_str">
                                                        <small class="text-muted"><code>[[{{ $field['query'] ?: 'query_anda' }}]]</code></small>
                                                        @error('fieldDefinitions.'.$index.'.query') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="field-type-{{ $index }}" class="form-label-custom">Jenis input <span class="text-danger">*</span></label>
                                                        <select id="field-type-{{ $index }}" wire:model="fieldDefinitions.{{ $index }}.type" class="form-select-custom w-100 @error('fieldDefinitions.'.$index.'.type') is-invalid-custom @enderror">
                                                            <option value="text">Teks singkat</option>
                                                            <option value="textarea">Teks panjang</option>
                                                            <option value="number">Angka</option>
                                                            <option value="date">Tanggal</option>
                                                            <option value="email">Email</option>
                                                        </select>
                                                        @error('fieldDefinitions.'.$index.'.type') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                        <label class="form-switch-custom cursor-pointer mb-0" for="field-required-{{ $index }}">
                                                            <input id="field-required-{{ $index }}" type="checkbox" wire:model="fieldDefinitions.{{ $index }}.is_required">
                                                            <span class="form-switch-slider"></span>
                                                            <span class="ms-2 small">Wajib</span>
                                                        </label>
                                                        <button type="button" wire:click="removeFieldDefinition({{ $index }})" class="btn-custom btn-custom-sm btn-custom-danger" aria-label="Hapus input {{ $field['label'] ?: 'baru' }}" title="Hapus input">
                                                            <i class="bi bi-trash me-1" aria-hidden="true"></i> Hapus
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center py-4 rounded" style="background-color: #FAFCFB; border: 1px dashed rgba(11, 19, 15, 0.2);">
                                                <i class="bi bi-input-cursor-text text-muted" style="font-size: 1.8rem;" aria-hidden="true"></i>
                                                <p class="text-muted small mt-2 mb-0">Belum ada data tambahan untuk jenis izin ini.</p>
                                            </div>
                                        @endforelse
                                    </div>

                                    @error('fieldDefinitions') <div class="form-feedback-custom invalid-custom mt-2">{{ $message }}</div> @enderror
                                    <button type="button" wire:click="addFieldDefinition" class="btn-custom btn-custom-sm btn-custom-secondary mt-3" id="btn-add-input-field">
                                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Input Pemohon
                                    </button>
                                </section>
                            @endif

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-4 py-3 border-top bg-light">
                            <a href="{{ route('jenis-izin.index') }}" class="btn-custom btn-custom-light">
                                Batal
                            </a>

                            @if($activeModalTab === 'info')
                                <button type="button" wire:click="$set('activeModalTab', 'syarat')" class="btn-custom btn-custom-primary" id="btn-next-jenis-izin">
                                    <span>Lanjut ke Syarat Dokumen</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            @elseif($activeModalTab === 'syarat')
                                <button type="button" wire:click="$set('activeModalTab', 'input')" class="btn-custom btn-custom-primary" id="btn-next-jenis-izin">
                                    <span>Lanjut ke Input & Query Surat</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            @else
                                <button type="submit" class="btn-custom btn-custom-primary" wire:loading.attr="disabled" id="btn-save-jenis-izin">
                                    <span wire:loading.remove>
                                        <i class="bi bi-save me-2"></i> {{ $jenisIzinIdBeingEdited ? 'Simpan Perubahan' : 'Tambahkan Jenis Izin' }}
                                    </span>
                                    <span wire:loading>
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span> Menyimpan...
                                    </span>
                                </button>
                            @endif
                        </div>
                    </form>
    </div>
</div>

