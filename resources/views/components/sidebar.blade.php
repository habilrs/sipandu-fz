<!-- ==========================================
START: Sidebar Component
Highly polished, dark-green sticky navigation
Role-based navigation:
- Super Admin: Dashboard, User, OPD, Jenis Izin, Template Surat, and Permohonan
- Admin: Dashboard, OPD, Jenis Izin, Template Surat, and Permohonan
- OPD: Dashboard and assigned Permohonan
- Pemohon: Dashboard and own Permohonan history
========================================== -->
@php
    $user = auth()->user();
    $isSuperAdmin = $user?->isSuperAdmin() ?? false;
    $isAdmin = $user?->isAdmin() ?? false;
    $isOpd = $user?->isOpd() ?? false;
    $isKadis = $user?->isKadis() ?? false;
    $isPemohon = $user?->isPemohon() ?? false;
    $canManage = $isSuperAdmin || $isAdmin;
    $canExport = $canManage || ($isOpd && $user?->opd_id);
@endphp

<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('dashboard') }}" wire:navigate class="sidebar-brand text-decoration-none">
        <img src="{{ $systemSettings->logoUrl() }}" alt="" class="sidebar-brand-logo">
        <span>{{ $systemSettings->app_name }}</span>
    </a>
    
    <!-- Navigation Menu (Scrollbar Hidden) -->
    <div class="flex-grow-1 overflow-y-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
        @if(!$isPemohon)
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu Utama</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" id="menu-overview" title="Dashboard">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        @if($canManage)
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Pengguna</div>
                <ul class="sidebar-menu-list">
                    {{-- Manajemen User: Hanya Super Admin --}}
                    @if($isSuperAdmin)
                        <li class="sidebar-menu-item">
                            <a href="{{ route('users.index') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}" id="menu-users" title="Manajemen User">
                                <i class="bi bi-people-fill"></i>
                                <span>Manajemen User</span>
                            </a>
                        </li>
                    @endif
                    <li class="sidebar-menu-item">
                        <a href="{{ route('opd.index') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('opd.*') ? 'active' : '' }}" id="menu-opd" title="Manajemen OPD">
                            <i class="bi bi-building"></i>
                            <span>Manajemen OPD</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Izin</div>
            <ul class="sidebar-menu-list">
                @if($canManage)
                    <li class="sidebar-menu-item">
                        <a href="{{ route('jenis-izin.index') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('jenis-izin.*') ? 'active' : '' }}" id="menu-jenis-izin" title="Jenis Izin">
                            <i class="bi bi-file-earmark-check"></i>
                            <span>Jenis Izin</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('template-surat.index') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('template-surat.*') ? 'active' : '' }}" id="menu-template-surat" title="Template Surat">
                            <i class="bi bi-file-earmark-richtext"></i>
                            <span>Template Surat</span>
                        </a>
                    </li>
                @endif
                <li class="sidebar-menu-item">
                    <a href="{{ route('permohonan.index') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('permohonan.index', 'permohonan.show') ? 'active' : '' }}" id="menu-permohonan" title="Permohonan Izin">
                        <i class="bi bi-folder2-open"></i>
                        <span>Permohonan Izin</span>
                    </a>
                </li>
                @if($canExport)
                    <li class="sidebar-menu-item">
                        <a href="{{ route('permohonan.rekap') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('permohonan.rekap') ? 'active' : '' }}" title="Rekap Data Izin">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Rekap Data Izin</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Akun</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('profile') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('profile') ? 'active' : '' }}" title="Profil">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
                @if($isKadis)
                    <li class="sidebar-menu-item">
                        <a href="{{ route('tanda-tangan') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('tanda-tangan*') ? 'active' : '' }}" id="menu-tanda-tangan" title="TTD">
                            <i class="bi bi-pen-fill"></i>
                            <span>TTD</span>
                        </a>
                    </li>
                @endif
                <li class="sidebar-menu-item">
                    <a href="{{ route('settings') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('settings') ? 'active' : '' }}" title="Security">
                        <i class="bi bi-shield-lock"></i>
                        <span>Security</span>
                    </a>
                </li>
                @if($isSuperAdmin)
                    <li class="sidebar-menu-item">
                        <a href="{{ route('system-settings') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('system-settings') ? 'active' : '' }}" title="Pengaturan Sistem">
                            <i class="bi bi-sliders"></i>
                            <span>Pengaturan Sistem</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        @if($isSuperAdmin)
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Audit</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('audit.activity-logs') }}" wire:navigate class="sidebar-menu-link {{ request()->routeIs('audit.activity-logs') ? 'active' : '' }}" title="Log Aktivitas">
                            <i class="bi bi-clock-history"></i>
                            <span>Log Aktivitas</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif
    </div>
</div>
<!-- ==========================================
END: Sidebar Component
========================================== -->
