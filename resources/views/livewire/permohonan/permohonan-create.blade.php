<div>
    <!-- Page Header Banner -->
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title">Pengajuan Permohonan Izin Baru</h1>
            <p class="page-subtitle">Lengkapi formulir bertahap untuk mengajukan perizinan, tentukan lokasi objek izin pada peta, dan unggah dokumen persyaratan.</p>
        </div>
        <div>
            <a href="{{ route('permohonan.index') }}" class="btn-custom btn-custom-light">
                <i class="bi bi-arrow-left me-2"></i>
                <span>Kembali ke Daftar Permohonan</span>
            </a>
        </div>
    </div>

    <!-- Step Progress Wizard Bar -->
    <div class="table-card-custom mb-4 p-4" style="background: #FFFFFF;">
        <div class="row align-items-center position-relative">
            
            <!-- Step 1 Indicator -->
            <div class="col-3 text-center position-relative" style="z-index: 2;">
                <button 
                    type="button" 
                    wire:click="goToStep(1)" 
                    class="btn p-0 border-0 bg-transparent cursor-pointer d-flex flex-column align-items-center mx-auto"
                >
                    <div 
                        class="d-flex align-items-center justify-content-center mb-2 font-weight-700 transition-all"
                        style="width: 44px; height: 44px; border-radius: 50%; font-size: 1.1rem;
                        {{ $currentStep === 1 
                            ? 'background-color: var(--brand-forest-medium); color: #fff; box-shadow: 0 0 0 4px rgba(14, 77, 52, 0.2);' 
                            : ($currentStep > 1 
                                ? 'background-color: var(--brand-forest-dark); color: #fff;' 
                                : 'background-color: #E2E8F0; color: #64748B;') }}"
                    >
                        @if($currentStep > 1)
                            <i class="bi bi-check-lg fs-5"></i>
                        @else
                            1
                        @endif
                    </div>
                    <span class="font-weight-600 d-none d-md-block" style="font-size: 0.825rem; color: {{ $currentStep === 1 ? 'var(--brand-forest-dark)' : ($currentStep > 1 ? 'var(--brand-forest-medium)' : '#64748B') }};">
                        1. Pilih Izin & Data
                    </span>
                </button>
            </div>

            <!-- Step 2 Indicator -->
            <div class="col-3 text-center position-relative" style="z-index: 2;">
                <button 
                    type="button" 
                    wire:click="goToStep(2)" 
                    class="btn p-0 border-0 bg-transparent cursor-pointer d-flex flex-column align-items-center mx-auto"
                >
                    <div 
                        class="d-flex align-items-center justify-content-center mb-2 font-weight-700 transition-all"
                        style="width: 44px; height: 44px; border-radius: 50%; font-size: 1.1rem;
                        {{ $currentStep === 2 
                            ? 'background-color: var(--brand-forest-medium); color: #fff; box-shadow: 0 0 0 4px rgba(14, 77, 52, 0.2);' 
                            : ($currentStep > 2 
                                ? 'background-color: var(--brand-forest-dark); color: #fff;' 
                                : 'background-color: #E2E8F0; color: #64748B;') }}"
                    >
                        @if($currentStep > 2)
                            <i class="bi bi-check-lg fs-5"></i>
                        @else
                            2
                        @endif
                    </div>
                    <span class="font-weight-600 d-none d-md-block" style="font-size: 0.825rem; color: {{ $currentStep === 2 ? 'var(--brand-forest-dark)' : ($currentStep > 2 ? 'var(--brand-forest-medium)' : '#64748B') }};">
                        2. Lokasi & Peta
                    </span>
                </button>
            </div>

            <!-- Step 3 Indicator -->
            <div class="col-3 text-center position-relative" style="z-index: 2;">
                <button 
                    type="button" 
                    wire:click="goToStep(3)" 
                    class="btn p-0 border-0 bg-transparent cursor-pointer d-flex flex-column align-items-center mx-auto"
                >
                    <div 
                        class="d-flex align-items-center justify-content-center mb-2 font-weight-700 transition-all"
                        style="width: 44px; height: 44px; border-radius: 50%; font-size: 1.1rem;
                        {{ $currentStep === 3 
                            ? 'background-color: var(--brand-forest-medium); color: #fff; box-shadow: 0 0 0 4px rgba(14, 77, 52, 0.2);' 
                            : ($currentStep > 3 
                                ? 'background-color: var(--brand-forest-dark); color: #fff;' 
                                : 'background-color: #E2E8F0; color: #64748B;') }}"
                    >
                        @if($currentStep > 3)
                            <i class="bi bi-check-lg fs-5"></i>
                        @else
                            3
                        @endif
                    </div>
                    <span class="font-weight-600 d-none d-md-block" style="font-size: 0.825rem; color: {{ $currentStep === 3 ? 'var(--brand-forest-dark)' : ($currentStep > 3 ? 'var(--brand-forest-medium)' : '#64748B') }};">
                        3. Upload Dokumen
                    </span>
                </button>
            </div>

            <!-- Step 4 Indicator -->
            <div class="col-3 text-center position-relative" style="z-index: 2;">
                <button 
                    type="button" 
                    wire:click="goToStep(4)" 
                    class="btn p-0 border-0 bg-transparent cursor-pointer d-flex flex-column align-items-center mx-auto"
                >
                    <div 
                        class="d-flex align-items-center justify-content-center mb-2 font-weight-700 transition-all"
                        style="width: 44px; height: 44px; border-radius: 50%; font-size: 1.1rem;
                        {{ $currentStep === 4 
                            ? 'background-color: var(--brand-forest-medium); color: #fff; box-shadow: 0 0 0 4px rgba(14, 77, 52, 0.2);' 
                            : 'background-color: #E2E8F0; color: #64748B;' }}"
                    >
                        4
                    </div>
                    <span class="font-weight-600 d-none d-md-block" style="font-size: 0.825rem; color: {{ $currentStep === 4 ? 'var(--brand-forest-dark)' : '#64748B' }};">
                        4. Konfirmasi & Kirim
                    </span>
                </button>
            </div>

        </div>
    </div>

    <!-- Main Wizard Form Container -->
    <div class="table-card-custom mb-4" style="background: #FFFFFF;">
        
        <!-- ==============================================================
             STEP 1: PILIH JENIS IZIN & DATA PEMOHON / USAHA
             ============================================================== -->
        @if($currentStep === 1)
            <div class="p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; border-radius: 50%; background-color: var(--brand-forest-medium);">
                        <i class="bi bi-file-earmark-check"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-800 text-main mb-0" style="font-size: 1.1rem;">Langkah 1: Pilih Jenis Izin & Informasi Usaha</h5>
                        <p class="text-muted small mb-0">Tentukan layanan perizinan yang akan diajukan dan lengkapi data pemohon serta profil usaha.</p>
                    </div>
                </div>

                <div class="row g-3">
                    
                    <!-- Pilih Jenis Izin -->
                    <div class="col-12">
                        <label class="form-label-custom" for="select-jenis-izin">
                            Layanan Jenis Izin yang Diajukan <span class="text-danger">*</span>
                        </label>
                        <select 
                            wire:model.live="jenis_izin_id" 
                            id="select-jenis-izin" 
                            class="form-select-custom @error('jenis_izin_id') is-invalid-custom @enderror"
                            style="font-size: 0.95rem; font-weight: 600;"
                        >
                            <option value="">-- Pilih Layanan Jenis Izin --</option>
                            @foreach($jenisIzins as $izin)
                                <option value="{{ $izin->id }}">
                                    {{ $izin->nama }} (Sektor: {{ $izin->sektor?->nama ?? 'Umum' }} - {{ $izin->syarat_dokumen_count }} Dokumen Syarat)
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_izin_id') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Highlight Card Informasi Izin Terpilih -->
                    @if($selectedJenisIzin)
                        <div class="col-12">
                            <div class="p-3 rounded" style="background-color: #F8FAF9; border: 1px solid rgba(7, 47, 31, 0.12);">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-3">
                                        <span class="text-muted small d-block">Sektor Terkait:</span>
                                        <strong class="text-dark">{{ $selectedJenisIzin->sektor?->nama ?? 'Umum' }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted small d-block">OPD Teknis:</span>
                                        <strong class="text-dark">{{ $selectedJenisIzin->opd ? ($selectedJenisIzin->opd->singkatan ?: $selectedJenisIzin->opd->nama) : 'Mandiri DPMPTSP' }}</strong>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-muted small d-block">Estimasi Waktu:</span>
                                        <strong class="text-dark">{{ $selectedJenisIzin->estimasi_waktu_label }}</strong>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-muted small d-block">Syarat Dokumen:</span>
                                        <span class="badge" style="background-color: rgba(180, 241, 5, 0.2); color: #2e5902;">
                                            <i class="bi bi-files me-1"></i> {{ $selectedJenisIzin->syaratDokumen->count() }} Berkas
                                        </span>
                                    </div>
                                </div>
                                @if($selectedJenisIzin->keterangan)
                                    <div class="mt-2 pt-2 border-top text-muted small" style="font-size: 0.775rem;">
                                        <i class="bi bi-info-circle me-1"></i> {{ $selectedJenisIzin->keterangan }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Sub-heading: Data Pemohon -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-700 text-main mb-1" style="font-size: 0.95rem;">
                            <i class="bi bi-person-badge text-success me-2"></i> Identitas Pemohon
                        </h6>
                        <hr class="mt-1 mb-3 opacity-25">
                    </div>

                    <!-- Nama Pemohon -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-nama-pemohon">Nama Lengkap Pemohon <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            inputmode="numeric"
                            pattern="[0-9]*"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            id="input-nama-pemohon" 
                            wire:model="nama_pemohon" 
                            class="form-control-custom @error('nama_pemohon') is-invalid-custom @enderror"
                            placeholder="Masukkan nama lengkap pemohon..."
                        >
                        @error('nama_pemohon') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- NIK Pemohon -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-nik-pemohon">NIK Pemohon (KTP)</label>
                        <input 
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            id="input-nik-pemohon" 
                            wire:model="nik_pemohon" 
                            maxlength="16"
                            class="form-control-custom @error('nik_pemohon') is-invalid-custom @enderror"
                            placeholder="16 digit NIK KTP..."
                        >
                        @error('nik_pemohon') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Telepon / WhatsApp -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-telepon-pemohon">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <input 
                            type="tel"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            id="input-telepon-pemohon" 
                            wire:model="telepon_pemohon" 
                            class="form-control-custom @error('telepon_pemohon') is-invalid-custom @enderror"
                            placeholder="0812xxxxxxxx"
                        >
                        <small class="text-muted d-block mt-1" style="font-size: 0.725rem;">Digunakan untuk pengiriman notifikasi status perizinan.</small>
                        @error('telepon_pemohon') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Email Pemohon -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-email-pemohon">Alamat Email</label>
                        <input 
                            type="email" 
                            id="input-email-pemohon" 
                            wire:model="email_pemohon" 
                            class="form-control-custom @error('email_pemohon') is-invalid-custom @enderror"
                            placeholder="nama@email.com"
                        >
                        @error('email_pemohon') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Sub-heading: Data Objek Usaha / Bangunan -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-700 text-main mb-1" style="font-size: 0.95rem;">
                            <i class="bi bi-briefcase text-success me-2"></i> Data Usaha / Objek Perizinan
                        </h6>
                        <hr class="mt-1 mb-3 opacity-25">
                    </div>

                    <!-- Nama Usaha / Kegiatan -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-nama-usaha">Nama Usaha / Bangunan / Kegiatan <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            id="input-nama-usaha" 
                            wire:model="nama_usaha" 
                            class="form-control-custom @error('nama_usaha') is-invalid-custom @enderror"
                            placeholder="Contoh: Apotek Sehat Bersama / Pembangunan Ruko 2 Lantai"
                        >
                        @error('nama_usaha') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Alamat Usaha -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-alamat-usaha">Alamat Domisili Tempat Usaha <span class="text-danger">*</span></label>
                        <textarea 
                            id="input-alamat-usaha" 
                            wire:model="alamat_usaha" 
                            rows="2"
                            class="form-control-custom @error('alamat_usaha') is-invalid-custom @enderror"
                            placeholder="Alamat lengkap domisili kantor / tempat usaha..."
                        ></textarea>
                        @error('alamat_usaha') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    @if($selectedJenisIzin?->field_definitions)
                        <div class="col-12 mt-3">
                            <h6 class="font-weight-700 text-main mb-1" style="font-size: 0.95rem;">
                                <i class="bi bi-card-list text-success me-2" aria-hidden="true"></i> Data Tambahan {{ $selectedJenisIzin->nama }}
                            </h6>
                            <hr class="mt-1 mb-3 opacity-25">
                        </div>
                        @foreach($selectedJenisIzin->field_definitions as $field)
                            @php
                                $fieldId = (string) ($field['id'] ?? '');
                                $fieldType = $field['type'] ?? 'text';
                            @endphp
                            @continue($fieldId === '')
                            <div class="col-md-6" wire:key="application-field-{{ $fieldId }}">
                                <label class="form-label-custom" for="application-field-{{ $fieldId }}">
                                    {{ $field['label'] }}
                                    @if($field['is_required'] ?? true)<span class="text-danger">*</span>@else <span class="text-muted small">(Opsional)</span>@endif
                                </label>
                                @if($fieldType === 'textarea')
                                    <textarea id="application-field-{{ $fieldId }}" wire:model="dataInput.{{ $fieldId }}" rows="3" class="form-control-custom @error('dataInput.'.$fieldId) is-invalid-custom @enderror"></textarea>
                                @else
                                    <input id="application-field-{{ $fieldId }}" type="{{ in_array($fieldType, ['number', 'date', 'email'], true) ? $fieldType : 'text' }}" wire:model="dataInput.{{ $fieldId }}" @if($fieldType === 'number') step="any" @endif class="form-control-custom @error('dataInput.'.$fieldId) is-invalid-custom @enderror">
                                @endif
                                @error('dataInput.'.$fieldId) <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        @endif

        <!-- ==============================================================
             STEP 2: LOKASI OBJEK IZIN & PETA INTERAKTIF
             ============================================================== -->
        @if($currentStep === 2)
            <div class="p-4" wire:key="step-2-location-map">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; border-radius: 50%; background-color: var(--brand-forest-medium);">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-800 text-main mb-0" style="font-size: 1.1rem;">Langkah 2: Tentukan Titik Lokasi Objek Izin pada Peta</h5>
                        <p class="text-muted small mb-0">Tentukan alamat lokasi objek izin secara presisi. Anda dapat mengklik peta, menggeser pin, atau menggunakan fitur deteksi GPS gratis.</p>
                    </div>
                </div>

                <div class="row g-3">
                    
                    <!-- Alamat Lengkap Lokasi Objek Izin (Otomatis menyesuaikan dengan maps) -->
                    <div class="col-12">
                        <label class="form-label-custom mb-1" for="input-lokasi-izin">
                            Alamat Lengkap Lokasi Objek Izin <span class="text-danger">*</span>
                        </label>
                        <textarea 
                            id="input-lokasi-izin" 
                            wire:model="lokasi_izin" 
                            rows="2"
                            class="form-control-custom @error('lokasi_izin') is-invalid-custom @enderror"
                            placeholder="Alamat akan terisi otomatis mengikuti titik lokasi yang Anda pilih pada peta..."
                        ></textarea>
                        <div class="text-muted small mt-1" style="font-size: 0.775rem;">
                            <i class="bi bi-geo-alt-fill text-success me-1"></i> <strong>Otomatis:</strong> Alamat otomatis menyesuaikan setiap kali Anda memilih/mengklik titik pada peta, menggeser pin lokasi, atau menggunakan deteksi GPS. Anda tetap dapat mengedit teks alamat ini jika diperlukan.
                        </div>
                        @error('lokasi_izin') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Map Actions Toolbar -->
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-2 rounded" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.08);">
                            
                            <div class="d-flex align-items-center gap-2">
                                <!-- Tombol Lokasi Saya Sekarang (GPS - 100% Gratis) -->
                                <button 
                                    type="button" 
                                    id="btn-get-current-location" 
                                    onclick="detectCurrentLocation()" 
                                    class="btn-custom btn-custom-sm btn-custom-secondary"
                                    title="Dapatkan koordinat lokasi Anda saat ini secara otomatis"
                                >
                                    <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi Saya Sekarang (GPS)
                                </button>

                                <!-- Tautan Buka di Google Maps jika ingin melihat satelit -->
                                <a 
                                    href="https://www.google.com/maps?q={{ $latitude_izin }},{{ $longitude_izin }}" 
                                    target="_blank" 
                                    class="btn-custom btn-custom-sm btn-custom-light text-decoration-none"
                                    id="btn-open-google-maps"
                                    title="Buka titik koordinat saat ini di Google Maps"
                                >
                                    <i class="bi bi-google me-1 text-danger"></i> Buka di Google Maps <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </div>

                            <div class="text-muted small" style="font-size: 0.775rem;">
                                <i class="bi bi-info-circle me-1 text-success"></i> Klik pada peta atau geser pin merah untuk menandai titik lokasi izin.
                            </div>

                        </div>
                    </div>

                    <!-- Interactive Map Container (Leaflet.js + OpenStreetMap - 100% Free) -->
                    <div class="col-12" wire:ignore>
                        <div 
                            id="leaflet-picker-map" 
                            style="height: 380px; width: 100%; border-radius: var(--radius-lg); border: 2px solid rgba(7, 47, 31, 0.15); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); z-index: 1;"
                        ></div>
                    </div>

                    <!-- Input Koordinat Latitude & Longitude (2-way sync) -->
                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-latitude">
                            Titik Koordinat Latitude <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted" style="border-radius: var(--radius-md) 0 0 var(--radius-md);"><i class="bi bi-compass"></i></span>
                            <input 
                                type="text" 
                                id="input-latitude" 
                                wire:model.live="latitude_izin" 
                                class="form-control-custom @error('latitude_izin') is-invalid-custom @enderror"
                                placeholder="-1.5833000"
                                style="border-radius: 0 var(--radius-md) var(--radius-md) 0;"
                            >
                        </div>
                        @error('latitude_izin') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-custom" for="input-longitude">
                            Titik Koordinat Longitude <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted" style="border-radius: var(--radius-md) 0 0 var(--radius-md);"><i class="bi bi-compass"></i></span>
                            <input 
                                type="text" 
                                id="input-longitude" 
                                wire:model.live="longitude_izin" 
                                class="form-control-custom @error('longitude_izin') is-invalid-custom @enderror"
                                placeholder="101.2500000"
                                style="border-radius: 0 var(--radius-md) var(--radius-md) 0;"
                            >
                        </div>
                        @error('longitude_izin') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                    </div>

                    <!-- Catatan Tambahan Pemohon -->
                    <div class="col-12 mt-2">
                        <label class="form-label-custom" for="input-catatan">Catatan / Keterangan Tambahan Lokasi <span class="text-muted">(Opsional)</span></label>
                        <textarea 
                            id="input-catatan" 
                            wire:model="catatan" 
                            rows="2"
                            class="form-control-custom"
                            placeholder="Patokan lokasi, tanda bangunan di sekitar, atau catatan khusus untuk tim survei lapangan..."
                        ></textarea>
                    </div>

                </div>
            </div>
        @endif

        <!-- ==============================================================
             STEP 3: UPLOAD DOKUMEN PERSYARATAN
             ============================================================== -->
        @if($currentStep === 3)
            <div class="p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; border-radius: 50%; background-color: var(--brand-forest-medium);">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-800 text-main mb-0" style="font-size: 1.1rem;">Langkah 3: Unggah Dokumen Persyaratan</h5>
                        <p class="text-muted small mb-0">Unggah berkas dokumen persyaratan yang ditentukan untuk layanan izin: <strong>{{ $selectedJenisIzin?->nama }}</strong>.</p>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="p-3 mb-4 rounded d-flex align-items-start gap-3" style="background-color: rgba(7, 47, 31, 0.04); border: 1px solid rgba(7, 47, 31, 0.1);">
                    <i class="bi bi-info-circle-fill text-success fs-5 mt-0.5 flex-shrink-0"></i>
                    <div style="font-size: 0.85rem; line-height: 1.45;">
                        <strong class="d-block text-main mb-1">Panduan Pengunggahan Berkas:</strong>
                        Unggah dokumen asli yang jelas dan terbaca. Format file yang didukung: <strong>PDF, JPG, JPEG, PNG</strong> dengan ukuran maksimal <strong>10 MB</strong> per dokumen. Dokumen bertanda <span class="badge bg-danger">Wajib</span> harus diunggah agar permohonan dapat diproses.
                    </div>
                </div>

                @if($selectedJenisIzin && $selectedJenisIzin->syaratDokumen->count() > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($selectedJenisIzin->syaratDokumen as $syarat)
                            <div 
                                class="p-3 rounded transition-all" 
                                style="background-color: #FFFFFF; border: 1px solid {{ isset($uploadedFiles[$syarat->id]) ? 'rgba(14, 77, 52, 0.3)' : 'rgba(11, 19, 15, 0.12)' }}; box-shadow: 0 1px 3px rgba(0,0,0,0.03);"
                                wire:key="syarat-upload-card-{{ $syarat->id }}"
                            >
                                <div class="row g-3 align-items-center">
                                    
                                    <!-- Syarat Info -->
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start gap-2">
                                            <span class="badge" style="background-color: var(--brand-forest-dark); color: #fff; font-size: 0.725rem; border-radius: var(--radius-sm); padding: 0.25rem 0.5rem;">
                                                #{{ $loop->iteration }}
                                            </span>
                                            <div>
                                                <div class="font-weight-700 text-main" style="font-size: 0.9rem;">
                                                    {{ $syarat->nama }}
                                                    @if($syarat->is_required)
                                                        <span class="badge" style="background-color: rgba(220, 53, 69, 0.12); color: #dc3545; font-size: 0.7rem; margin-left: 4px;">
                                                            Wajib
                                                        </span>
                                                    @else
                                                        <span class="badge" style="background-color: rgba(11, 19, 15, 0.06); color: var(--text-muted-green); font-size: 0.7rem; margin-left: 4px;">
                                                            Opsional
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-muted small mt-1" style="font-size: 0.775rem;">
                                                    {{ $syarat->keterangan ?: 'Format PDF/JPG/PNG, maksimal 10 MB' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Upload Control / File Status -->
                                    <div class="col-md-6 text-md-end">
                                        @if(isset($uploadedFiles[$syarat->id]))
                                            <div class="d-inline-flex flex-wrap align-items-center gap-2 p-2 rounded" style="background-color: rgba(14, 77, 52, 0.06); border: 1px dashed var(--brand-forest-medium);">
                                                <i class="bi bi-file-earmark-check text-success fs-5"></i>
                                                <div class="text-start" style="line-height: 1.25;">
                                                    <strong class="d-block text-dark text-truncate" style="max-width: 220px; font-size: 0.8rem;">
                                                        {{ $uploadedFiles[$syarat->id]->getClientOriginalName() }}
                                                    </strong>
                                                    <span class="text-muted small" style="font-size: 0.7rem;">
                                                        {{ number_format($uploadedFiles[$syarat->id]->getSize() / 1024, 0) }} KB
                                                    </span>
                                                </div>
                                                <button 
                                                    type="button" 
                                                    wire:click="removeUploadedFile({{ $syarat->id }})" 
                                                    data-remove-upload-preview="{{ $syarat->id }}"
                                                    class="btn btn-sm btn-link text-danger p-0 ms-2 text-decoration-none"
                                                    title="Hapus / ganti file ini"
                                                >
                                                    <i class="bi bi-x-circle fs-5"></i>
                                                </button>
                                            </div>
                                        @else
                                            <div>
                                                <label 
                                                    for="file-upload-{{ $syarat->id }}" 
                                                    class="btn-custom btn-custom-sm btn-custom-light cursor-pointer mb-0"
                                                >
                                                    <i class="bi bi-cloud-arrow-up me-1 text-success"></i> Pilih & Unggah Berkas
                                                </label>
                                                <input 
                                                    type="file" 
                                                    id="file-upload-{{ $syarat->id }}" 
                                                    data-upload-preview-id="{{ $syarat->id }}"
                                                    wire:model="uploadedFiles.{{ $syarat->id }}" 
                                                    class="d-none"
                                                    accept=".pdf,.jpg,.jpeg,.png"
                                                >
                                            </div>
                                        @endif

                                        <!-- Upload progress spinner -->
                                        <div wire:loading wire:target="uploadedFiles.{{ $syarat->id }}" class="mt-1">
                                            <span class="spinner-border spinner-border-sm text-success me-1" role="status"></span>
                                            <span class="small text-muted" style="font-size: 0.75rem;">Mengunggah berkas...</span>
                                        </div>

                                        <!-- Validation error -->
                                        @error('uploadedFiles.'.$syarat->id)
                                            <div class="form-feedback-custom invalid-custom text-start text-md-end mt-1" style="font-size: 0.75rem;">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 rounded" style="background-color: #FAFCFB; border: 2px dashed rgba(11, 19, 15, 0.12);">
                        <i class="bi bi-file-earmark-check text-muted opacity-50" style="font-size: 2.5rem;"></i>
                        <h6 class="font-weight-700 text-main mt-2 mb-1">Tidak Ada Dokumen Persyaratan Wajib</h6>
                        <p class="text-muted small mb-0">Jenis izin ini tidak menetapkan berkas persyaratan khusus. Anda dapat langsung melanjutkan ke tahap konfirmasi.</p>
                    </div>
                @endif

            </div>
        @endif

        <!-- ==============================================================
             STEP 4: REVIEW & PERNYATAAN TANGGUNG JAWAB
             ============================================================== -->
        @if($currentStep === 4)
            <div class="p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; border-radius: 50%; background-color: var(--brand-forest-medium);">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-800 text-main mb-0" style="font-size: 1.1rem;">Langkah 4: Konfirmasi Permohonan & Surat Pernyataan Tanggung Jawab</h5>
                        <p class="text-muted small mb-0">Tinjau kembali seluruh data dan berkas sebelum mengirim permohonan ke sistem DPMPTSP.</p>
                    </div>
                </div>

                <!-- Ringkasan Informasi Permohonan -->
                <div class="row g-3 mb-4">
                    <div class="col-lg-5">
                        <section class="p-3 rounded h-100" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.08);">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-file-earmark-text text-success"></i>
                                <h6 class="font-weight-800 text-main mb-0">Informasi Jenis Izin</h6>
                            </div>
                            <span class="badge mb-2" style="background-color: rgba(7, 47, 31, 0.08); color: var(--brand-forest-dark);">
                                {{ $selectedJenisIzin?->sektor?->nama ?? 'Sektor Umum' }}
                            </span>
                            <h6 class="font-weight-800 text-main mb-3">{{ $selectedJenisIzin?->nama ?? '-' }}</h6>
                            <dl class="row small mb-0">
                                <dt class="col-5 text-muted fw-normal">OPD Pengampu</dt>
                                <dd class="col-7 text-dark">{{ $selectedJenisIzin?->opd ? ($selectedJenisIzin->opd->singkatan ?: $selectedJenisIzin->opd->nama) : 'Mandiri DPMPTSP' }}</dd>
                                <dt class="col-5 text-muted fw-normal mb-0">Estimasi Proses</dt>
                                <dd class="col-7 text-dark mb-0">{{ $selectedJenisIzin?->estimasi_waktu_label ?? 'Sesuai SOP' }}</dd>
                            </dl>
                        </section>
                    </div>

                    <div class="col-lg-7">
                        <section class="p-3 rounded h-100" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.08);">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-person-circle text-success"></i>
                                <h6 class="font-weight-800 text-main mb-0">Informasi Pemohon & Usaha</h6>
                            </div>
                            <div class="row g-2 small">
                                <div class="col-sm-6"><span class="text-muted d-block">Nama Pemohon</span><strong class="text-dark">{{ $nama_pemohon ?: '-' }}</strong></div>
                                <div class="col-sm-6"><span class="text-muted d-block">NIK</span><strong class="text-dark">{{ $nik_pemohon ?: '-' }}</strong></div>
                                <div class="col-sm-6"><span class="text-muted d-block">Nomor HP / WhatsApp</span><strong class="text-dark">{{ $telepon_pemohon ?: '-' }}</strong></div>
                                <div class="col-sm-6"><span class="text-muted d-block">Email</span><strong class="text-dark text-break">{{ $email_pemohon ?: '-' }}</strong></div>
                                <div class="col-12"><span class="text-muted d-block">Alamat Pemohon</span><strong class="text-dark">{{ $alamat_pemohon ?: '-' }}</strong></div>
                                <div class="col-sm-6"><span class="text-muted d-block">Nama Usaha / Objek</span><strong class="text-dark">{{ $nama_usaha ?: '-' }}</strong></div>
                                <div class="col-sm-6"><span class="text-muted d-block">Alamat Usaha</span><strong class="text-dark">{{ $alamat_usaha ?: '-' }}</strong></div>
                                @foreach($selectedJenisIzin?->field_definitions ?? [] as $field)
                                    @php($fieldId = (string) ($field['id'] ?? ''))
                                    @if($fieldId !== '')
                                        <div class="col-sm-6"><span class="text-muted d-block">{{ $field['label'] }}</span><strong class="text-dark" style="white-space: pre-line;">{{ $dataInput[$fieldId] ?? '-' }}</strong></div>
                                    @endif
                                @endforeach
                            </div>
                        </section>
                    </div>

                    <div class="{{ trim((string) $catatan) !== '' ? 'col-lg-7' : 'col-12' }}">
                        <section class="p-3 rounded h-100" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.08);">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-geo-alt text-danger"></i>
                                <h6 class="font-weight-800 text-main mb-0">Lokasi Izin</h6>
                            </div>
                            <p class="text-dark mb-2">{{ $lokasi_izin ?: '-' }}</p>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge bg-white text-dark border font-monospace">Lat: {{ $latitude_izin }}, Lng: {{ $longitude_izin }}</span>
                                @if($latitude_izin !== null && $latitude_izin !== '' && $longitude_izin !== null && $longitude_izin !== '')
                                    <a href="https://www.google.com/maps?q={{ $latitude_izin }},{{ $longitude_izin }}" target="_blank" rel="noopener noreferrer" class="btn-custom btn-custom-light btn-custom-sm text-decoration-none">
                                        <i class="bi bi-map me-1"></i> Lihat Peta
                                    </a>
                                @endif
                            </div>
                        </section>
                    </div>

                    @if(trim((string) $catatan) !== '')
                        <div class="col-lg-5">
                            <section class="p-3 rounded h-100" style="background-color: #FFFDF5; border: 1px solid rgba(11, 19, 15, 0.12);">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-chat-left-text text-warning"></i>
                                    <h6 class="font-weight-800 text-main mb-0">Catatan / Keterangan Tambahan Lokasi (Opsional)</h6>
                                </div>
                                <p class="text-dark mb-0" style="white-space: pre-line;">{{ $catatan }}</p>
                            </section>
                        </div>
                    @endif

                    <div class="col-12">
                        <section class="p-3 rounded" style="background-color: #FFFFFF; border: 1px solid rgba(11, 19, 15, 0.08);">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-paperclip text-success"></i>
                                    <h6 class="font-weight-800 text-main mb-0">Berkas Persyaratan</h6>
                                </div>
                                <span class="badge bg-light text-dark border">{{ count($uploadedFiles) }} berkas</span>
                            </div>
                            @if(count($uploadedFiles))
                                <div class="d-flex flex-column gap-2">
                                    @foreach($uploadedFiles as $syaratId => $file)
                                        @php($syaratDokumen = $selectedJenisIzin?->syaratDokumen->firstWhere('id', $syaratId))
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded" style="background-color: #F8FAF9; border: 1px solid rgba(11, 19, 15, 0.08);">
                                            <div class="d-flex align-items-start gap-2 min-w-0">
                                                <i class="bi {{ strtolower($file->guessExtension() ?? '') === 'pdf' ? 'bi-file-earmark-pdf' : 'bi-file-earmark-image' }} text-success mt-1"></i>
                                                <div class="min-w-0">
                                                    <div class="fw-semibold text-dark">{{ $syaratDokumen?->nama ?? 'Dokumen persyaratan' }}</div>
                                                    <div class="text-muted small text-break">{{ $file->getClientOriginalName() }}</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">{{ number_format($file->getSize() / 1024, 0) }} KB</div>
                                                </div>
                                            </div>
                                            <button type="button" class="btn-custom btn-custom-primary btn-custom-sm flex-shrink-0" data-preview-uploaded-file="{{ $syaratId }}" data-preview-uploaded-name="{{ $file->getClientOriginalName() }}">
                                                <i class="bi bi-eye me-1"></i> Pratinjau
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted small mb-0">Belum ada berkas yang dilampirkan.</p>
                            @endif
                        </section>
                    </div>
                </div>

                <!-- ==============================================================
                     KOTAK PERNYATAAN TANGGUNG JAWAB MUTLAK (CENTANG)
                     ============================================================== -->
                <div class="p-4 rounded mb-4" style="background-color: rgba(7, 47, 31, 0.04); border: 2px solid rgba(7, 47, 31, 0.18);">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center text-success flex-shrink-0" style="width: 44px; height: 44px; background: #fff; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
                            <i class="bi bi-shield-lock-fill fs-3"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-800 text-main mb-1" style="font-size: 1rem;">
                                Surat Pernyataan Keabsahan Data & Tanggung Jawab Mutlak Pemohon
                            </h6>
                            <p class="text-muted small mb-3" style="font-size: 0.85rem; line-height: 1.55;">
                                "Dengan ini saya menyatakan dengan sesungguhnya bahwa seluruh data, informasi, titik koordinat lokasi, dan dokumen persyaratan yang saya lampirkan adalah <strong>benar, sah, mutakhir, dan dapat dipertanggungjawabkan secara hukum</strong>. Apabila di kemudian hari ditemukan ketidakbenaran data, pemalsuan dokumen, atau penyalahgunaan izin, saya bersedia menerima pembatalan izin secara sepihak dan menanggung segala konsekuensi sanksi hukum sesuai ketentuan peraturan perundang-undangan yang berlaku."
                            </p>

                            <!-- Checkbox Tanggung Jawab -->
                            <div class="form-check p-0">
                                <label class="d-flex align-items-start gap-2 cursor-pointer" for="check-pernyataan-tanggung-jawab">
                                    <input 
                                        type="checkbox" 
                                        id="check-pernyataan-tanggung-jawab" 
                                        wire:model.live="pernyataan_tanggung_jawab"
                                        class="form-check-input mt-1 flex-shrink-0"
                                        style="width: 20px; height: 20px; border-color: var(--brand-forest-medium); cursor: pointer;"
                                    >
                                    <span class="font-weight-700 text-main" style="font-size: 0.9rem;">
                                        Saya menyetujui pernyataan tanggung jawab di atas dan menyatakan bahwa seluruh data permohonan ini sudah benar dan siap diajukan. <span class="text-danger">*</span>
                                    </span>
                                </label>
                            </div>
                            @error('pernyataan_tanggung_jawab')
                                <div class="form-feedback-custom invalid-custom mt-2" style="font-size: 0.8rem;">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>
        @endif

        <!-- Wizard Navigation Controls (Footer) -->
        <div class="p-4 bg-light border-top d-flex justify-content-between align-items-center" style="border-radius: 0 0 var(--radius-xl) var(--radius-xl);">
            
            <!-- Tombol Kembali -->
            <div>
                @if($currentStep > 1)
                    <button type="button" wire:click="previousStep" class="btn-custom btn-custom-light" id="btn-wizard-prev">
                        <i class="bi bi-arrow-left me-2"></i>
                        <span>Kembali ke Tahap {{ $currentStep - 1 }}</span>
                    </button>
                @else
                    <a href="{{ route('permohonan.index') }}" class="btn-custom btn-custom-light">
                        Batal
                    </a>
                @endif
            </div>

            <!-- Tombol Lanjut / Kirim -->
            <div>
                @if($currentStep < $totalSteps)
                    <button type="button" wire:click="nextStep" class="btn-custom btn-custom-primary" id="btn-wizard-next">
                        <span>Lanjut ke Tahap {{ $currentStep + 1 }}</span>
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                @else
                    <!-- Step 4: Submit Button -->
                    <button 
                        type="button" 
                        onclick="confirmSubmission()" 
                        class="btn-custom btn-custom-secondary px-4 py-2" 
                        id="btn-submit-permohonan"
                        @disabled(!$pernyataan_tanggung_jawab)
                    >
                        <span wire:loading.remove wire:target="submit">
                            <i class="bi bi-send-check-fill me-2"></i> Kirim Permohonan Izin Sekarang
                        </span>
                        <span wire:loading wire:target="submit">
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span> Memproses Permohonan...
                        </span>
                    </button>
                @endif
            </div>

        </div>

    </div>

    <div wire:ignore class="modal fade" id="uploaded-file-preview-modal" tabindex="-1" aria-labelledby="uploaded-file-preview-title" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1100px; height: calc(100% - 2rem); margin-top: 1rem; margin-bottom: 1rem;">
            <div class="modal-content border-0 shadow-lg" style="height: 100%; border-radius: 16px;">
                <div class="modal-header bg-light border-0 px-4 py-3">
                    <div class="min-w-0">
                        <h5 class="modal-title fw-bold text-dark mb-1" id="uploaded-file-preview-title">Pratinjau Berkas Persyaratan</h5>
                        <div class="text-muted small text-break" id="uploaded-file-preview-name"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau"></button>
                </div>
                <div class="modal-body p-0 bg-light d-flex align-items-center justify-content-center" style="min-height: 0; flex: 1 1 auto;">
                    <iframe id="uploaded-file-preview-pdf" title="Pratinjau PDF" class="w-100 h-100" style="min-height: 60vh; border: 0; display: none;"></iframe>
                    <img id="uploaded-file-preview-image" alt="Pratinjau berkas persyaratan" class="img-fluid p-3" style="max-width: 100%; max-height: 75vh; object-fit: contain; display: none;">
                </div>
                <div class="modal-footer bg-white border-0 px-4 py-3">
                    <a href="#" id="uploaded-file-preview-download" class="btn-custom btn-custom-primary" download>
                        <i class="bi bi-download me-1"></i> Unduh Berkas
                    </a>
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Leaflet Map Controller & Location Scripts -->
@script
<script>
    let map = null;
    let marker = null;
    window.sipanduUploadPreviewUrls = window.sipanduUploadPreviewUrls || new Map();

    document.addEventListener('change', (event) => {
        const input = event.target.closest('[data-upload-preview-id]');
        const file = input?.files?.[0];

        if (!file) {
            return;
        }

        const previousPreview = window.sipanduUploadPreviewUrls.get(input.dataset.uploadPreviewId);
        if (previousPreview) {
            URL.revokeObjectURL(previousPreview.url);
        }

        window.sipanduUploadPreviewUrls.set(input.dataset.uploadPreviewId, {
            url: URL.createObjectURL(file),
            name: file.name,
            type: file.type,
        });
    });

    document.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-upload-preview]');
        if (removeButton) {
            const preview = window.sipanduUploadPreviewUrls.get(removeButton.dataset.removeUploadPreview);
            if (preview) {
                URL.revokeObjectURL(preview.url);
                window.sipanduUploadPreviewUrls.delete(removeButton.dataset.removeUploadPreview);
            }

            return;
        }

        const previewButton = event.target.closest('[data-preview-uploaded-file]');
        if (!previewButton) {
            return;
        }

        const preview = window.sipanduUploadPreviewUrls.get(previewButton.dataset.previewUploadedFile);
        if (!preview) {
            Swal.fire({
                icon: 'warning',
                title: 'Pratinjau Tidak Tersedia',
                text: 'Pilih ulang berkas pada tahap Unggah Dokumen, lalu buka pratinjau kembali.',
                confirmButtonColor: '#072F1F',
            });

            return;
        }

        const fileName = previewButton.dataset.previewUploadedName || preview.name;
        const isPdf = preview.type === 'application/pdf' || fileName.toLowerCase().endsWith('.pdf');
        const pdfFrame = document.getElementById('uploaded-file-preview-pdf');
        const imagePreview = document.getElementById('uploaded-file-preview-image');
        const downloadLink = document.getElementById('uploaded-file-preview-download');
        const previewModal = document.getElementById('uploaded-file-preview-modal');

        document.getElementById('uploaded-file-preview-name').textContent = fileName;
        downloadLink.href = preview.url;
        downloadLink.download = fileName;
        pdfFrame.style.display = isPdf ? 'block' : 'none';
        imagePreview.style.display = isPdf ? 'none' : 'block';

        if (isPdf) {
            pdfFrame.src = preview.url;
        } else {
            imagePreview.src = preview.url;
            imagePreview.alt = `Pratinjau ${fileName}`;
        }

        bootstrap.Modal.getOrCreateInstance(previewModal).show();
    });

    document.getElementById('uploaded-file-preview-modal').addEventListener('hidden.bs.modal', () => {
        document.getElementById('uploaded-file-preview-pdf').src = 'about:blank';
        document.getElementById('uploaded-file-preview-image').removeAttribute('src');
    });

    window.addEventListener('beforeunload', () => {
        window.sipanduUploadPreviewUrls.forEach((preview) => URL.revokeObjectURL(preview.url));
    });

    function initMap() {
        const mapContainer = document.getElementById('leaflet-picker-map');
        if (!mapContainer) return;

        // If map already initialized, invalidate size and return
        if (map !== null) {
            setTimeout(() => { map.invalidateSize(); }, 250);
            return;
        }

        const initialLat = parseFloat($wire.latitude_izin) || -1.5833;
        const initialLng = parseFloat($wire.longitude_izin) || 101.2500;

        map = L.map('leaflet-picker-map').setView([initialLat, initialLng], 14);

        // OpenStreetMap free tile layer (100% free, no credit card or token)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Marker draggable
        marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        marker.bindPopup("<strong>Lokasi Objek Izin</strong><br>Geser pin ini ke lokasi yang tepat.").openPopup();

        // Drag marker event
        marker.on('dragend', function (e) {
            const position = marker.getLatLng();
            $wire.call('setCoordinates', position.lat, position.lng);
            updateGoogleMapsLink(position.lat, position.lng);
            reverseGeocode(position.lat, position.lng);
        });

        // Click on map event
        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            $wire.call('setCoordinates', e.latlng.lat, e.latlng.lng);
            updateGoogleMapsLink(e.latlng.lat, e.latlng.lng);
            reverseGeocode(e.latlng.lat, e.latlng.lng);
        });

        setTimeout(() => { 
            map.invalidateSize(); 
        }, 300);
    }

    function updateGoogleMapsLink(lat, lng) {
        const link = document.getElementById('btn-open-google-maps');
        if (link) {
            link.href = `https://www.google.com/maps?q=${lat},${lng}`;
        }
    }

    // Reverse Geocoding (Convert Coordinates to Address - 100% Free OpenStreetMap)
    async function reverseGeocode(lat, lng) {
        const inputLokasi = document.getElementById('input-lokasi-izin');

        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'Accept-Language': 'id-ID,id;q=0.9,en;q=0.8'
                }
            });

            if (res.ok) {
                const data = await res.json();
                if (data && data.display_name) {
                    const formattedAddress = data.display_name;
                    $wire.set('lokasi_izin', formattedAddress);
                    if (inputLokasi) {
                        inputLokasi.value = formattedAddress;
                    }

                    if (marker) {
                        marker.bindPopup(`<strong>Lokasi Objek Izin</strong><br><small class="text-muted">${formattedAddress}</small>`).openPopup();
                    }
                    return;
                }
            }
            throw new Error('Nominatim lookup empty or error');
        } catch (e) {
            console.warn('Client reverse geocoding fallback to server:', e);
            $wire.call('reverseGeocodeLocation', lat, lng);
        }
    }

    // Geolocation API (100% Free browser GPS)
    window.detectCurrentLocation = function () {
        if (!navigator.geolocation) {
            Swal.fire({
                icon: 'warning',
                title: 'GPS Tidak Didukung',
                text: 'Perangkat atau peramban Anda tidak mendukung deteksi lokasi otomatis.',
                confirmButtonColor: '#072F1F'
            });
            return;
        }

        const btn = document.getElementById('btn-get-current-location');
        const originalText = btn ? btn.innerHTML : '';
        if (btn) btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Mendeteksi lokasi GPS...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                if (map && marker) {
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);
                    marker.bindPopup("<strong>Lokasi Anda Saat Ini</strong>").openPopup();
                }

                $wire.call('setCoordinates', lat, lng);
                updateGoogleMapsLink(lat, lng);
                reverseGeocode(lat, lng);

                if (btn) btn.innerHTML = originalText;
            },
            function (error) {
                if (btn) btn.innerHTML = originalText;
                let errorMsg = 'Gagal mendeteksi lokasi GPS Anda.';
                if (error.code === error.PERMISSION_DENIED) {
                    errorMsg = 'Akses lokasi ditolak. Silakan izinkan akses lokasi (GPS) pada peramban Anda.';
                } else if (error.code === error.POSITION_UNAVAILABLE) {
                    errorMsg = 'Informasi lokasi tidak tersedia saat ini.';
                } else if (error.code === error.TIMEOUT) {
                    errorMsg = 'Waktu permintaan lokasi telah habis (timeout).';
                }

                Swal.fire({
                    icon: 'warning',
                    title: 'Deteksi Lokasi Terkendala',
                    text: errorMsg + ' Anda tetap dapat memilih lokasi secara manual dengan mengklik peta.',
                    confirmButtonColor: '#072F1F'
                });
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    };

    // SweetAlert confirmation before submission
    window.confirmSubmission = function () {
        Swal.fire({
            title: 'Kirim Permohonan Izin?',
            text: 'Pastikan seluruh data, titik lokasi, dan dokumen yang Anda lampirkan sudah benar dan lengkap.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-send-check-fill me-1"></i> Ya, Kirim Sekarang!',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#072F1F',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                popup: 'swal2-modal',
                confirmButton: 'btn-custom btn-custom-secondary',
                cancelButton: 'btn-custom btn-custom-light me-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.submit();
            }
        });
    };

    // Watch for step changes to initialize map when reaching step 2
    $wire.on('step-changed', (data) => {
        const step = data.step || (Array.isArray(data) ? data[0].step : 1);
        if (step === 2) {
            setTimeout(initMap, 200);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        if ($wire.currentStep === 2) {
            setTimeout(initMap, 200);
        }
    });
</script>
@endscript
