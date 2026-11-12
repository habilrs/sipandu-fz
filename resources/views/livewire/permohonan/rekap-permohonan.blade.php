<div>
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="page-title">Rekap Data Izin</h1>
            <p class="page-subtitle">Lihat dan ekspor izin yang sudah terbit dan ditandatangani sesuai tanggal terbit.</p>
        </div>
    </div>

    <div class="table-card-custom p-3 mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="report-period" class="form-label small fw-bold">Periode Rekap</label>
                <select id="report-period" wire:model.live="period" class="form-select-custom form-control-custom-sm w-100">
                    <option value="today">Hari Ini</option>
                    <option value="this_month">Bulan Ini</option>
                    <option value="last_3_months">3 Bulan Terakhir</option>
                    <option value="custom">Rentang Tanggal</option>
                </select>
            </div>
            @if($period === 'custom')
                <div class="col-md-3">
                    <label for="report-start" class="form-label small fw-bold">Dari Tanggal</label>
                    <input id="report-start" type="date" wire:model.live="start_date" class="form-control form-control-sm">
                    @error('start_date') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-3">
                    <label for="report-end" class="form-label small fw-bold">Sampai Tanggal</label>
                    <input id="report-end" type="date" wire:model.live="end_date" class="form-control form-control-sm">
                    @error('end_date') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
            @endif
            <div class="col-md-auto ms-md-auto d-flex flex-wrap gap-2">
                @if($canExport)
                    <a href="{{ $this->exportUrl('pdf') }}" class="btn-custom btn-custom-primary">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
                    </a>
                    <a href="{{ $this->exportUrl('docx') }}" class="btn-custom btn-custom-secondary">
                        <i class="bi bi-file-earmark-word me-1"></i> DOCX
                    </a>
                    <a href="{{ $this->exportUrl('csv') }}" class="btn-custom btn-custom-secondary">
                        <i class="bi bi-filetype-csv me-1"></i> CSV
                    </a>
                @else
                    <span class="small text-muted">
                        @if($start_date && $end_date && $end_date < $start_date)
                            Tanggal akhir harus sama atau setelah tanggal mulai.
                        @else
                            Pilih tanggal mulai dan akhir untuk mengekspor.
                        @endif
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
                <div class="small text-muted">Total Izin Terbit</div>
                <div class="fs-3 fw-bold text-dark">{{ $totalIzinTerbit }}</div>
            </div></div>
        </div>
    </div>

    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom align-middle" style="width: 100%; margin-bottom: 0;">
                <thead><tr>
                    <th>No. Registrasi</th><th>Tanggal Pengajuan</th><th>Pemohon</th><th>Nama Usaha</th><th>Jenis Izin</th><th>OPD</th><th>Status</th><th>Tanggal Terbit</th>
                </tr></thead>
                <tbody>
                    @forelse($permohonans as $permohonan)
                        <tr>
                            <td class="font-monospace">{{ $permohonan->no_registrasi }}</td>
                            <td>{{ $permohonan->tanggal_pengajuan?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $permohonan->user?->name ?? '-' }}</td>
                            <td>{{ $permohonan->nama_usaha ?: '-' }}</td>
                            <td>{{ $permohonan->jenisIzin?->nama ?? '-' }}</td>
                            <td>{{ $permohonan->jenisIzin?->opd?->singkatan ?? $permohonan->jenisIzin?->opd?->nama ?? '-' }}</td>
                            <td>{{ $permohonan->status }}</td>
                            <td>{{ $permohonan->izinTerbit?->tanggal_terbit?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada izin yang terbit pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $permohonans->links() }}</div>
    </div>
</div>
