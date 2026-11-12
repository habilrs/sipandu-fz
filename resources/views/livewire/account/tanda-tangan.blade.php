<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title">TTD Kepala Dinas</h1>
            <p class="page-subtitle">Buat atau unggah tanda tangan yang akan dibubuhkan pada Surat Keputusan Izin.</p>
        </div>
    </div>

    {{-- Pesan Peringatan Format PNG Tanpa Background --}}
    <div class="alert alert-info border-start border-4 border-success shadow-sm mb-4 bg-white" role="alert" style="border-left-color: #072F1F !important;">
        <div class="d-flex align-items-start gap-3">
            <div class="text-success fs-3 lh-1 mt-1">
                <i class="bi bi-info-circle-fill" style="color: #072F1F;"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold text-dark mb-1">Ketentuan Format Gambar Tanda Tangan:</h6>
                <p class="mb-2 text-dark small" style="line-height: 1.5;">
                    Pastikan foto atau gambar tanda tangan berformat <strong>PNG transparan (tanpa background)</strong> agar hasil cetakan dokumen surat izin tampak bersih, rapi, dan menyatu alami dengan kertas surat tanpa ada kotak putih atau latar buram.
                </p>
                <div class="small text-muted d-flex flex-wrap gap-3 pt-1 border-top">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Format Wajib: <strong>PNG (.png)</strong></span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Latar Belakang: <strong>Transparan (Tanpa Background)</strong></span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Ukuran Maksimal: <strong>2 MB</strong></span>
                    <span><i class="bi bi-palette text-primary me-1"></i>Warna Tinta: <strong>Hitam / Biru Tua</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: PRATINJAU TANDA TANGAN AKTIF --}}
        <div class="col-12 col-lg-5">
            <div class="table-card-custom p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-check text-success"></i> Tanda Tangan Aktif
                    </h6>
                    @if($targetUser?->tanda_tangan)
                        <span class="badge bg-success-subtle text-success border border-success small">Tersimpan</span>
                    @else
                        <span class="badge bg-warning-subtle text-warning border border-warning small">Belum Diatur</span>
                    @endif
                </div>

                <div class="text-center py-3">
                    <div class="p-3 rounded border mb-3 position-relative" style="background-color: #fafafa; min-height: 180px; display: flex; align-items: center; justify-content: center; background-image: radial-gradient(#e0e0e0 1px, transparent 1px); background-size: 14px 14px;">
                        @if($signatureDataUri)
                            <img src="{{ $signatureDataUri }}" 
                                 alt="Tanda Tangan {{ $targetUser->name }}" 
                                 class="img-fluid" 
                                 style="max-height: 140px; max-width: 90%; object-fit: contain;">
                        @else
                            <div class="text-muted small py-4">
                                <i class="bi bi-pen fs-1 d-block opacity-25 mb-2"></i>
                                <span>Belum ada tanda tangan yang tersimpan.<br>Unggah PNG atau buat tanda tangan di samping.</span>
                            </div>
                        @endif
                    </div>

                    {{-- Simulasi pada Pengesahan Surat --}}
                    <div class="p-3 bg-white border rounded text-start small mb-3">
                        <div class="text-muted small mb-1">Simulasi pada Surat Keputusan Izin:</div>
                        <div class="fw-bold text-dark text-uppercase" style="font-size: 9pt;">
                            KEPALA DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU
                        </div>
                        <div class="my-2" style="min-height: 60px; display: flex; align-items: center;">
                            @if($signatureDataUri)
                                <img src="{{ $signatureDataUri }}" alt="" style="max-height: 55px; max-width: 160px; object-fit: contain;">
                            @else
                                <span class="text-muted fst-italic" style="font-size: 8.5pt;">(Tanda tangan akan tercetak di sini)</span>
                            @endif
                        </div>
                        <div class="fw-bold text-dark text-decoration-underline text-uppercase" style="font-size: 9.5pt;">
                            {{ $targetUser?->name ?? 'Kepala Dinas DPMPTSP' }}
                        </div>
                        <div class="text-muted" style="font-size: 8.5pt;">
                            NIP. {{ $targetUser?->nik ?? '19750812 200003 1 002' }}
                        </div>
                    </div>

                    @if($targetUser?->tanda_tangan)
                        <div class="d-flex justify-content-end">
                            <button type="button" 
                                    wire:click="deleteSignature" 
                                    wire:confirm="Apakah Anda yakin ingin menghapus tanda tangan ini?" 
                                    class="btn-custom btn-custom-sm btn-custom-danger">
                                <i class="bi bi-trash me-1"></i> Hapus Tanda Tangan
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: UPLOAD & BIKIN TANDA TANGAN (CANVAS) --}}
        <div class="col-12 col-lg-7">
            <div class="table-card-custom p-4">
                {{-- Nav Tabs --}}
                <ul class="nav nav-tabs nav-fill mb-3" id="ttdTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload-pane" type="button" role="tab" aria-controls="upload-pane" aria-selected="true">
                            <i class="bi bi-cloud-arrow-up me-1"></i> 1. Upload File PNG
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="canvas-tab" data-bs-toggle="tab" data-bs-target="#canvas-pane" type="button" role="tab" aria-controls="canvas-pane" aria-selected="false">
                            <i class="bi bi-brush me-1"></i> 2. Bikin Tanda Tangan Langsung
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="ttdTabContent">
                    {{-- TAB 1: UPLOAD FILE PNG --}}
                    <div class="tab-pane fade show active" id="upload-pane" role="tabpanel" aria-labelledby="upload-tab" tabindex="0">
                        <form wire:submit="uploadSignature">
                            <div class="mb-3">
                                <label for="input-file-ttd" class="form-label fw-semibold">Pilih File Tanda Tangan <span class="text-danger">*</span></label>
                                <input type="file" 
                                       id="input-file-ttd" 
                                       wire:model="file_ttd" 
                                       accept="image/png" 
                                       class="form-control-custom w-100">
                                <div class="form-text small mt-1">
                                    Format harus <strong>PNG transparan</strong> (tanpa latar putih/warna). Ukuran file maks. 2 MB.
                                </div>
                                @error('file_ttd') 
                                    <div class="text-danger small mt-1">{{ $message }}</div> 
                                @enderror
                            </div>

                            @if($file_ttd)
                                <div class="p-3 bg-light rounded border mb-3">
                                    <div class="small fw-semibold text-muted mb-2">Pratinjau File yang Dipilih:</div>
                                    <div class="text-center p-3 rounded" style="background-color: #f0f0f0; background-image: radial-gradient(#d0d0d0 1px, transparent 1px); background-size: 10px 10px;">
                                        <img src="{{ $file_ttd->temporaryUrl() }}" alt="Preview TTD" style="max-height: 120px; max-width: 100%; object-fit: contain;">
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <span class="small text-muted" wire:loading wire:target="file_ttd">
                                    <span class="spinner-border spinner-border-sm me-1" role="status"></span> Memproses file...
                                </span>
                                <button type="submit" 
                                        class="btn-custom btn-custom-primary ms-auto" 
                                        wire:loading.attr="disabled" 
                                        wire:target="uploadSignature, file_ttd">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan File Tanda Tangan
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- TAB 2: GORES TANDA TANGAN DI KANVAS --}}
                    <div class="tab-pane fade" id="canvas-pane" role="tabpanel" aria-labelledby="canvas-tab" tabindex="0">
                        <div class="mb-2">
                            <label class="form-label fw-semibold mb-1">Gores Tanda Tangan pada Bidang di Bawah Ini:</label>
                            <p class="small text-muted mb-2">
                                Gunakan mouse, stylus pen, atau jari (pada smartphone/tablet). Tanda tangan akan otomatis tersimpan sebagai <strong>PNG transparan</strong>.
                            </p>
                        </div>

                        <div class="position-relative border rounded overflow-hidden mb-3" style="background-color: #ffffff; background-image: radial-gradient(#e0e0e0 1px, transparent 1px); background-size: 12px 12px; touch-action: none;">
                            <canvas id="signature-canvas" 
                                    style="width: 100%; height: 220px; display: block; cursor: crosshair;" 
                                    width="600" 
                                    height="220"></canvas>
                            <div id="canvas-empty-hint" class="position-absolute top-50 start-50 translate-middle text-muted small pointer-events-none opacity-50" style="pointer-events: none;">
                                <i class="bi bi-pen me-1"></i> Tanda tangani di sini...
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <button type="button" id="btn-clear-canvas" class="btn-custom btn-custom-light btn-custom-sm">
                                <i class="bi bi-eraser me-1"></i> Bersihkan Kanvas
                            </button>
                            <button type="button" id="btn-save-canvas" class="btn-custom btn-custom-primary">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Tanda Tangan Goresan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    (function initSignatureCanvas() {
        const canvas = document.getElementById('signature-canvas');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        const hint = document.getElementById('canvas-empty-hint');
        const clearBtn = document.getElementById('btn-clear-canvas');
        const saveBtn = document.getElementById('btn-save-canvas');

        let isDrawing = false;
        let hasDrawn = false;

        // Styling garis tanda tangan
        ctx.strokeStyle = '#000000';
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        function getCanvasPos(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;

            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;

            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY
            };
        }

        function startDrawing(e) {
            isDrawing = true;
            hasDrawn = true;
            if (hint) hint.style.display = 'none';

            const pos = getCanvasPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }

        function draw(e) {
            if (!isDrawing) return;
            const pos = getCanvasPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            e.preventDefault();
        }

        function stopDrawing(e) {
            if (isDrawing) {
                ctx.closePath();
                isDrawing = false;
            }
        }

        // Mouse events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', stopDrawing);

        // Touch events (mobile & tablet)
        canvas.addEventListener('touchstart', startDrawing, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDrawing);

        // Clear canvas
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasDrawn = false;
                if (hint) hint.style.display = 'block';
            });
        }

        // Save canvas as PNG
        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                if (!hasDrawn) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Kanvas Masih Kosong',
                        text: 'Silakan buat tanda tangan terlebih dahulu pada kanvas sebelum menyimpan.',
                        confirmButtonColor: '#072F1F',
                    });
                    return;
                }

                // Ambil data PNG transparan
                const dataUrl = canvas.toDataURL('image/png');
                @this.saveCanvasSignature(dataUrl);
            });
        }
    })();
</script>
@endscript
