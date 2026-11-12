<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">{{ $opdIdBeingEdited ? 'Edit Data Instansi OPD' : 'Tambah Instansi OPD Baru' }}</h1>
            <p class="page-subtitle">Lengkapi informasi resmi Organisasi Perangkat Daerah.</p>
        </div>
        <a href="{{ route('opd.index') }}" class="btn-custom btn-custom-light"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
    <form wire:submit="save" class="table-card-custom">
                        <div class="p-4">
                            <div class="row g-3">
                                
                                <!-- Nama Instansi OPD (Kepanjangan) -->
                                <div class="col-md-8">
                                    <label class="form-label-custom" for="input-opd-nama">Nama Lengkap Instansi OPD <span class="text-danger">*</span></label>
                                    <input 
                                        type="text" 
                                        id="input-opd-nama"
                                        wire:model="nama" 
                                        class="form-control-custom @error('nama') is-invalid-custom @enderror" 
                                        placeholder="Contoh: Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu"
                                    >
                                    @error('nama') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Singkatan / Akronim OPD -->
                                <div class="col-md-4">
                                    <label class="form-label-custom" for="input-opd-singkatan">Singkatan / Akronim</label>
                                    <input 
                                        type="text" 
                                        id="input-opd-singkatan"
                                        wire:model="singkatan" 
                                        class="form-control-custom @error('singkatan') is-invalid-custom @enderror" 
                                        placeholder="Contoh: DPMPTSP"
                                    >
                                    @error('singkatan') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Email Resmi OPD -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-opd-email">Alamat Email Resmi</label>
                                    <input 
                                        type="email" 
                                        id="input-opd-email"
                                        wire:model="email" 
                                        class="form-control-custom @error('email') is-invalid-custom @enderror" 
                                        placeholder="opd@solokselatankab.go.id"
                                    >
                                    @error('email') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Nomor Telepon / Kontak Kantor -->
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="input-opd-telepon">Nomor Telepon Kantor</label>
                                    <input 
                                        type="text" 
                                        id="input-opd-telepon"
                                        wire:model="telepon" 
                                        class="form-control-custom @error('telepon') is-invalid-custom @enderror" 
                                        placeholder="(0755) xxxxx / 0812xxxxxx"
                                    >
                                    @error('telepon') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                                <!-- Alamat Lengkap Kantor -->
                                <div class="col-12">
                                    <label class="form-label-custom" for="input-opd-alamat">Alamat Lengkap Kantor</label>
                                    <textarea 
                                        id="input-opd-alamat"
                                        wire:model="alamat" 
                                        rows="3" 
                                        class="form-control-custom @error('alamat') is-invalid-custom @enderror" 
                                        placeholder="Masukkan alamat lengkap kantor dinas/instansi..."
                                    ></textarea>
                                    @error('alamat') <div class="form-feedback-custom invalid-custom">{{ $message }}</div> @enderror
                                </div>

                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2 px-4 py-3 border-top">
                            <a href="{{ route('opd.index') }}" class="btn-custom btn-custom-light">
                                Batal
                            </a>
                            <button type="submit" class="btn-custom btn-custom-primary" wire:loading.attr="disabled" id="btn-save-opd">
                                <span wire:loading.remove>
                                    <i class="bi bi-save me-2"></i> {{ $opdIdBeingEdited ? 'Simpan Perubahan' : 'Tambahkan OPD' }}
                                </span>
                                <span wire:loading>
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
</div>


