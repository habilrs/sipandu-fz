<?php

use App\Http\Controllers\DokumenPermohonanPreviewController;
use App\Http\Controllers\PermohonanExportController;
use App\Http\Controllers\PermohonanRekomendasiPreviewController;
use App\Http\Controllers\PermohonanSkDownloadController;
use App\Http\Controllers\UserPhotoController;
use App\Livewire\Account\Profile;
use App\Livewire\Account\Settings;
use App\Livewire\Account\TandaTangan;
use App\Livewire\Admin\SystemSettings;
use App\Livewire\Audit\ActivityLogIndex;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\JenisIzin\JenisIzinIndex;
use App\Livewire\LandingPage;
use App\Livewire\Opd\OpdIndex;
use App\Livewire\Permohonan\PermohonanCreate;
use App\Livewire\Permohonan\PermohonanIndex;
use App\Livewire\Permohonan\RekapPermohonan;
use App\Livewire\TemplateSurat\TemplateSuratForm;
use App\Livewire\TemplateSurat\TemplateSuratIndex;
use App\Livewire\Users\UserIndex;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Landing Page (Public Portal)
Route::get('/', LandingPage::class)->name('home');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/pengguna/{user}/foto', UserPhotoController::class)
        ->whereNumber('user')
        ->name('users.photo');
    Route::get('/dokumen-permohonan/{dokumen}/preview', DokumenPermohonanPreviewController::class)
        ->whereNumber('dokumen')
        ->name('permohonan.dokumen.preview');
    Route::get('/profil', Profile::class)->name('profile');
    Route::get('/tanda-tangan', TandaTangan::class)
        ->middleware('can:manage-signature')
        ->name('tanda-tangan');
    Route::get('/pengaturan', Settings::class)->name('settings');
    Route::get('/pengaturan-sistem', SystemSettings::class)
        ->middleware('can:manage-system-settings')
        ->name('system-settings');
    Route::get('/audit/log-aktivitas', ActivityLogIndex::class)
        ->middleware('can:view-activity-logs')
        ->name('audit.activity-logs');

    // Dashboard: Available to every authenticated role, with role-scoped application data.
    Route::get('/dashboard', DashboardIndex::class)
        ->middleware('can:access-dashboard')
        ->name('dashboard');

    // Manajemen User: Super Admin only
    Route::get('/users', UserIndex::class)
        ->middleware('can:manage-users')
        ->name('users.index');
    Route::get('/users/buat', UserIndex::class)
        ->middleware('can:manage-users')
        ->name('users.create');
    Route::get('/users/{id}/edit', UserIndex::class)
        ->whereNumber('id')
        ->middleware('can:manage-users')
        ->name('users.edit');

    // Manajemen OPD: Super Admin & Admin
    Route::get('/opd', OpdIndex::class)
        ->middleware('can:manage-opd')
        ->name('opd.index');
    Route::get('/opd/buat', OpdIndex::class)
        ->middleware('can:manage-opd')
        ->name('opd.create');
    Route::get('/opd/{id}/edit', OpdIndex::class)
        ->whereNumber('id')
        ->middleware('can:manage-opd')
        ->name('opd.edit');

    // Manajemen Jenis Izin: Super Admin & Admin
    Route::get('/jenis-izin', JenisIzinIndex::class)
        ->middleware('can:manage-jenis-izin')
        ->name('jenis-izin.index');
    Route::get('/jenis-izin/buat', JenisIzinIndex::class)
        ->middleware('can:manage-jenis-izin')
        ->name('jenis-izin.create');
    Route::get('/jenis-izin/{id}/edit', JenisIzinIndex::class)
        ->whereNumber('id')
        ->middleware('can:manage-jenis-izin')
        ->name('jenis-izin.edit');

    Route::get('/template-surat', TemplateSuratIndex::class)
        ->middleware('can:manage-jenis-izin')
        ->name('template-surat.index');
    Route::get('/template-surat/buat', TemplateSuratForm::class)
        ->middleware('can:manage-jenis-izin')
        ->name('template-surat.create');
    Route::get('/template-surat/{id}/edit', TemplateSuratForm::class)
        ->whereNumber('id')
        ->middleware('can:manage-jenis-izin')
        ->name('template-surat.edit');

    // Permohonan Izin: Super Admin, Admin, OPD (terkait OPD-nya), and Pemohon (miliknya sendiri)
    Route::get('/permohonan', PermohonanIndex::class)->name('permohonan.index');
    Route::get('/permohonan/{id}', PermohonanIndex::class)
        ->whereNumber('id')
        ->name('permohonan.show');
    Route::get('/permohonan/rekap', RekapPermohonan::class)
        ->middleware('can:export-permohonan')
        ->name('permohonan.rekap');
    Route::get('/permohonan/{permohonan}/rekomendasi/preview', PermohonanRekomendasiPreviewController::class)
        ->name('permohonan.rekomendasi.preview');
    Route::get('/permohonan/{permohonan}/sk/unduh', PermohonanSkDownloadController::class)
        ->name('permohonan.sk.download');
    Route::get('/permohonan/rekap/{format}', PermohonanExportController::class)
        ->middleware('can:export-permohonan')
        ->whereIn('format', ['pdf', 'docx', 'csv'])
        ->name('permohonan.export');
    Route::get('/permohonan/buat', PermohonanCreate::class)
        ->middleware('can:create-permohonan')
        ->name('permohonan.create');

    Route::post('/logout', function () {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'logout',
            'description' => 'Keluar dari '.SystemSetting::current()->app_name,
            'ip_address' => request()->ip(),
        ]);

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
