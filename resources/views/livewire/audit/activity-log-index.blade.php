<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Log Aktivitas</h1>
            <p class="page-subtitle">Catatan login, logout, registrasi, serta perubahan data di {{ $systemSettings->app_name }}.</p>
        </div>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control table-header-control--filters">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="search" wire:model.live.debounce.300ms="search" class="table-search-input" placeholder="Cari aktivitas, pengguna, atau alamat IP...">
            </div>
            <div class="table-filter-group">
                <select wire:model.live="actionFilter" class="form-select-custom form-control-custom-sm">
                    <option value="">Semua Aktivitas</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                    <option value="register">Registrasi</option>
                    <option value="create">Tambah Data</option>
                    <option value="update">Ubah Data</option>
                    <option value="delete">Hapus Data</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom align-middle" style="width: 100%; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Rincian Perubahan</th>
                        <th>IP (HMAC-SHA256)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td>{{ app(\App\Support\AuditPrivacy::class)->maskEmails($log->user?->name ?? 'Sistem / akun dihapus') }}</td>
                            <td>{{ $log->description }}</td>
                            <td class="text-muted small">
                                @if($log->changes)
                                    {{ implode(', ', array_keys($log->changes)) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="font-monospace small">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $logs->links() }}</div>
    </div>
</div>
