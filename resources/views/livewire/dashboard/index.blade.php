<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Selamat datang, {{ $user->name }}</h1>
            <p class="page-subtitle">{{ $isPemohon ? 'Ringkasan status permohonan izin Anda.' : 'Ringkasan permohonan izin yang tercatat di '.$systemSettings->app_name.'.' }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($isPemohon)
                <a href="{{ route('permohonan.create') }}" class="btn-custom btn-custom-secondary">
                    <i class="bi bi-file-earmark-plus me-2"></i>Ajukan Izin Baru
                </a>
            @endif
            <a href="{{ route('permohonan.index') }}" class="btn-custom {{ $isPemohon ? 'btn-custom-primary' : 'btn-custom-secondary' }}">
                <i class="bi bi-folder2-open me-2"></i>{{ $isPemohon ? 'Riwayat Permohonan' : 'Lihat Permohonan' }}
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-stat h-100">
                <div class="card-header"><span class="stat-label">Total Permohonan</span></div>
                <div class="stat-value">{{ number_format($totalPermohonan, 0, ',', '.') }}</div>
                <div class="text-muted-green small mt-2">Semua permohonan yang tercatat</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-stat h-100">
                <div class="card-header"><span class="stat-label">Menunggu Verifikasi</span></div>
                <div class="stat-value">{{ number_format($menungguVerifikasi, 0, ',', '.') }}</div>
                <div class="text-muted-green small mt-2">Diajukan atau menunggu pemeriksaan</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-stat h-100">
                <div class="card-header"><span class="stat-label">Survei Lapangan</span></div>
                <div class="stat-value">{{ number_format($dalamSurvey, 0, ',', '.') }}</div>
                <div class="text-muted-green small mt-2">Permohonan pada tahap survei</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-stat h-100">
                <div class="card-header"><span class="stat-label">Izin Terbit</span></div>
                <div class="stat-value">{{ number_format($izinTerbit, 0, ',', '.') }}</div>
                <div class="text-muted-green small mt-2">Permohonan yang telah diterbitkan</div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="table-card-custom h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
                    <div>
                        <h2 class="card-title mb-1">Permohonan Terbaru</h2>
                        <p class="text-muted-green small mb-0">{{ $isPemohon ? 'Enam pengajuan terakhir milik Anda.' : 'Enam permohonan terakhir dari data sistem.' }}</p>
                    </div>
                    <a href="{{ route('permohonan.index') }}" class="btn-custom btn-custom-sm btn-custom-light">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Registrasi</th>
                                <th>{{ $isPemohon ? 'Nama Usaha' : 'Pemohon / Usaha' }}</th>
                                <th>Jenis Izin</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentPermohonan as $permohonan)
                                <tr wire:key="dashboard-permohonan-{{ $permohonan->id }}">
                                    <td>{{ $permohonan->no_registrasi }}</td>
                                    <td>
                                        @unless ($isPemohon)
                                            <div class="fw-semibold">{{ $permohonan->user?->name ?? 'Pengguna dihapus' }}</div>
                                        @endunless
                                        <div class="text-muted-green small">{{ $permohonan->nama_usaha }}</div>
                                    </td>
                                    <td>{{ $permohonan->jenisIzin?->nama ?? 'Jenis izin dihapus' }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $permohonan->status }}</span></td>
                                    <td>{{ ($permohonan->tanggal_pengajuan ?? $permohonan->created_at)?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted-green">Belum ada permohonan izin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header mb-3">
                    <div>
                        <h2 class="card-title mb-1">Sebaran Status</h2>
                        <p class="text-muted-green small mb-0">Jumlah permohonan untuk setiap status.</p>
                    </div>
                </div>
                @forelse ($statusBreakdown as $status)
                    @php
                        $percentage = $totalPermohonan > 0 ? round(($status->total / $totalPermohonan) * 100) : 0;
                    @endphp
                    <div class="progress-container">
                        <div class="progress-label-row">
                            <span class="progress-label">{{ $status->status }}</span>
                            <span class="progress-value">{{ number_format($status->total, 0, ',', '.') }} <span class="text-muted-green">({{ $percentage }}%)</span></span>
                        </div>
                        <div class="progress" role="progressbar" aria-label="{{ $status->status }}" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-lime-accent" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted-green py-4 mb-0">Belum ada data status permohonan.</p>
                @endforelse
            </div>
        </div>

        @unless ($isPemohon)
        <div class="col-12">
            <div class="row g-3">
                <div class="col-sm-6 {{ $totalOpd === null ? 'col-xl-6' : 'col-xl-4' }}">
                    <div class="card card-stat h-100">
                        <span class="stat-label">Jenis Izin</span>
                        <div class="stat-value">{{ number_format($totalJenisIzin, 0, ',', '.') }}</div>
                        <div class="text-muted-green small mt-2">{{ $isOpd ? 'Dikelola OPD Anda' : 'Terdaftar di '.$systemSettings->app_name }}</div>
                    </div>
                </div>
                @if ($totalOpd !== null)
                    <div class="col-sm-6 col-xl-4">
                        <div class="card card-stat h-100">
                            <span class="stat-label">OPD</span>
                            <div class="stat-value">{{ number_format($totalOpd, 0, ',', '.') }}</div>
                            <div class="text-muted-green small mt-2">Organisasi perangkat daerah terdaftar</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-4">
                        <div class="card card-stat h-100">
                            <span class="stat-label">Pengguna</span>
                            <div class="stat-value">{{ number_format($totalUsers, 0, ',', '.') }}</div>
                            <div class="text-muted-green small mt-2">Akun pengguna terdaftar</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @endunless
    </div>
</div>
