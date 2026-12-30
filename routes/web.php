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
use App\Models\User;
use App\Support\Captcha;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Landing Page (Public Portal)
Route::get('/', LandingPage::class)->name('home');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::post('/login', function () {
        $validated = request()->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string', app()->environment('testing') ? 'max:20' : 'size:5'],
            'captcha_hash' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode verifikasi wajib diisi.',
            'captcha.size' => 'Kode verifikasi harus berjumlah tepat 5 huruf kapital.',
        ]);

        if (! Captcha::verify($validated['captcha'], $validated['captcha_hash'])) {
            throw ValidationException::withMessages([
                'captcha' => 'Kode verifikasi tidak sesuai. Silakan masukkan kode huruf kapital yang baru.',
            ]);
        }

        $throttleKey = Str::transliterate(Str::lower($validated['email']).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $user = User::where('email', $validated['email'])->first();

        if ($user && ! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Akun Anda telah dinonaktifkan oleh administrator.',
            ]);
        }

        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
        ], request()->boolean('remember'))) {
            RateLimiter::hit($throttleKey);
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
                'password' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        request()->session()->regenerate();

        $authenticatedUser = Auth::user();

        return redirect()->route($authenticatedUser?->isPemohon() ? 'permohonan.index' : 'dashboard');
    })->name('login.submit');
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
