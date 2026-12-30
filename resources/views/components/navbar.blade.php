<!-- ==========================================
START: Top Navbar Component
========================================== -->
<header class="navbar-custom">
    <div class="navbar-left">
        <!-- Desktop sidebar toggle (visible on large screens only) -->
        <button type="button" class="btn-desktop-toggle d-none d-lg-flex align-items-center justify-content-center me-3"
            id="desktop-sidebar-toggle" aria-label="Kecilkan Sidebar" aria-expanded="true">
            <i class="bi bi-chevron-bar-left"></i>
        </button>
        <!-- Mobile sidebar toggle -->
        <button type="button" class="sidebar-toggle-btn d-lg-none me-2" id="sidebar-toggle"
            aria-label="Toggle Navigation" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Right actions -->
    <div class="navbar-actions">
        <!-- Fullscreen Toggle -->
        <button type="button" class="navbar-action-btn me-1" title="Tampilkan layar penuh" aria-label="Tampilkan layar penuh"
            aria-pressed="false" id="btn-fullscreen">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>
        
        <!-- Profile Dropdown -->
        <div class="dropdown ms-2 navbar-profile-dropdown">
            <button class="navbar-profile-btn" type="button" title="Buka menu akun" aria-expanded="false"
                aria-controls="profile-menu" id="profile-dropdown">
                <img src="{{ auth()->user()?->foto ? route('users.photo', auth()->user()) : asset('template/images/avatar.png') }}" alt="Foto profil {{ auth()->user()?->name ?? 'Administrator' }}" class="navbar-profile-img">
                <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" id="profile-menu" aria-labelledby="profile-dropdown">
                <li class="dropdown-header">Akun Saya</li>
                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person"></i> Profil</a></li>
                <li><a class="dropdown-item" href="{{ route('settings') }}"><i class="bi bi-shield-lock"></i> Security</a></li>
                @if(auth()->user()?->isSuperAdmin())
                    <li><a class="dropdown-item" href="{{ route('system-settings') }}"><i class="bi bi-sliders"></i> Pengaturan Sistem</a></li>
                @endif
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" data-confirm-logout>
                        @csrf
                        <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-start">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
<!-- ==========================================
END: Top Navbar Component
========================================== -->
