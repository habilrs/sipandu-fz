<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\SystemSetting;
use App\Models\TemplateSurat;
use App\Models\User;
use App\Policies\JenisIzinPolicy;
use App\Policies\OpdPolicy;
use App\Policies\PermohonanPolicy;
use App\Policies\TemplateSuratPolicy;
use App\Policies\UserPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Permohonan::class, PermohonanPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Opd::class, OpdPolicy::class);
        Gate::policy(JenisIzin::class, JenisIzinPolicy::class);
        Gate::policy(TemplateSurat::class, TemplateSuratPolicy::class);

        View::composer('*', function ($view): void {
            $view->with('systemSettings', SystemSetting::current());
        });

        Model::created(fn (Model $model) => $this->recordModelActivity($model, 'create'));
        Model::updated(fn (Model $model) => $this->recordModelActivity($model, 'update'));
        Model::deleted(fn (Model $model) => $this->recordModelActivity($model, 'delete'));

        Event::listen(Login::class, function (Login $event): void {
            ActivityLog::create([
                'user_id' => $event->user->id,
                'action' => 'login',
                'description' => 'Masuk ke '.SystemSetting::current()->app_name,
                'ip_address' => request()->ip(),
            ]);
        });

        Event::listen(Registered::class, function (Registered $event): void {
            ActivityLog::create([
                'user_id' => $event->user->id,
                'action' => 'register',
                'subject_type' => $event->user::class,
                'subject_id' => $event->user->id,
                'description' => 'Mendaftarkan akun '.SystemSetting::current()->app_name,
                'ip_address' => request()->ip(),
            ]);
        });

        // Super Admin only can manage users
        Gate::define('manage-users', function (User $user) {
            return $user->isSuperAdmin();
        });

        // Super Admin & Admin can manage OPD
        Gate::define('manage-opd', function (User $user) {
            return $user->isSuperAdmin() || $user->isAdmin();
        });

        // Super Admin & Admin can manage Jenis Izin
        Gate::define('manage-jenis-izin', function (User $user) {
            return $user->isSuperAdmin() || $user->isAdmin();
        });

        Gate::define('export-permohonan', function (User $user) {
            return $user->isSuperAdmin() || $user->isAdmin() || ($user->isOpd() && $user->opd_id !== null);
        });

        Gate::define('view-activity-logs', function (User $user) {
            return $user->isSuperAdmin();
        });

        Gate::define('manage-system-settings', function (User $user) {
            return $user->isSuperAdmin();
        });

        Gate::define('manage-signature', function (User $user) {
            return $user->isKadis();
        });

        // Dashboard access is available to every authenticated role.
        Gate::define('access-dashboard', function (User $user) {
            return true;
        });

        // Only Pemohon can apply for a new permit
        Gate::define('create-permohonan', function (User $user) {
            return $user->isPemohon();
        });
    }

    private function recordModelActivity(Model $model, string $action): void
    {
        if ($model instanceof ActivityLog) {
            return;
        }

        $changes = collect($model->getChanges())
            ->reject(fn (mixed $value, string $key): bool => Str::contains(Str::lower($key), [
                'password', 'token', 'secret', 'passphrase', 'signature', 'file', 'nik', 'email', 'phone', 'alamat',
            ]))
            ->map(fn (mixed $value): mixed => is_string($value) ? Str::limit($value, 200) : $value)
            ->all();
        $subject = Str::headline(class_basename($model));
        $actionLabel = ['create' => 'Membuat', 'update' => 'Memperbarui', 'delete' => 'Menghapus'][$action];

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'description' => $actionLabel.' '.$subject.' #'.$model->getKey(),
            'changes' => $changes ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}
