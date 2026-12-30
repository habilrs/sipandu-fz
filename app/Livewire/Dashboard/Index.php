<?php

namespace App\Livewire\Dashboard;

use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard - SIPANDU Solok Selatan')]
class Index extends Component
{
    public function boot(): void
    {
        Gate::authorize('access-dashboard');
    }

    public function mount(): void
    {
        if (Auth::user()?->isPemohon()) {
            $this->redirectRoute('permohonan.index');
        }
    }

    /**
     * Render the dashboard view with statistics.
     */
    public function render(): View
    {
        $user = Auth::user();

        $permohonanQuery = Permohonan::query();
        $isOpd = $user?->isOpd() ?? false;
        $isPemohon = $user?->isPemohon() ?? false;

        if ($isPemohon) {
            $permohonanQuery->whereBelongsTo($user);
        } elseif ($isOpd) {
            $permohonanQuery->whereHas('jenisIzin', function ($jq) use ($user) {
                $jq->where('opd_id', $user->opd_id);
            });
        }

        $totalPermohonan = (clone $permohonanQuery)->count();
        $menungguVerifikasi = (clone $permohonanQuery)
            ->whereIn('status', ['Diajukan', 'Menunggu Verifikasi', 'Verifikasi Administrasi'])
            ->count();
        $dalamSurvey = (clone $permohonanQuery)
            ->whereIn('status', ['Survei Lapangan', 'Survey Lapangan'])
            ->count();
        $izinTerbit = (clone $permohonanQuery)->whereHas('izinTerbit', fn ($query) => $query->whereNotNull('ditandatangani_pada'))->count();
        $statusBreakdown = (clone $permohonanQuery)
            ->select('status')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $totalOpd = $isOpd || $isPemohon ? null : Opd::count();
        $totalJenisIzin = $isPemohon
            ? 0
            : ($isOpd ? JenisIzin::where('opd_id', $user->opd_id)->count() : JenisIzin::count());
        $totalUsers = $isOpd || $isPemohon ? null : User::count();

        $recentPermohonan = (clone $permohonanQuery)->with(['user', 'jenisIzin'])->latest()->take(6)->get();

        return view('livewire.dashboard.index', [
            'user' => $user,
            'isOpd' => $isOpd,
            'isPemohon' => $isPemohon,
            'roleName' => $user?->role?->name ?? 'Pengguna',
            'totalPermohonan' => $totalPermohonan,
            'menungguVerifikasi' => $menungguVerifikasi,
            'dalamSurvey' => $dalamSurvey,
            'izinTerbit' => $izinTerbit,
            'totalOpd' => $totalOpd,
            'totalJenisIzin' => $totalJenisIzin,
            'totalUsers' => $totalUsers,
            'statusBreakdown' => $statusBreakdown,
            'recentPermohonan' => $recentPermohonan,
        ]);
    }
}
