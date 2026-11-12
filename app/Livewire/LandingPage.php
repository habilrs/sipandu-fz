<?php

namespace App\Livewire;

use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.landing')]
#[Title('SIPANDU - Pelayanan Terpadu Satu Pintu DPMPTSP Kabupaten Solok Selatan')]
class LandingPage extends Component
{
    /**
     * Live Tracking States
     */
    public string $trackingQuery = '';

    public ?array $trackedPermohonan = null;

    public bool $trackingSearched = false;

    public ?string $trackingError = null;

    public function mount(): void
    {
        if (Auth::user()?->isPemohon()) {
            $this->redirectRoute('permohonan.index');
        }
    }

    /**
     * Track a permit by exact registration number.
     */
    public function trackPermohonan(): void
    {
        $this->trackingQuery = trim($this->trackingQuery);

        if (empty($this->trackingQuery)) {
            $this->trackingError = 'Silakan masukkan nomor registrasi permohonan Anda.';
            $this->trackedPermohonan = null;
            $this->trackingSearched = true;

            return;
        }

        $throttleKey = 'track-permohonan:'.request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->trackedPermohonan = null;
            $this->trackingError = "Terlalu banyak permintaan pelacakan. Silakan coba lagi dalam {$seconds} detik.";
            $this->trackingSearched = true;

            return;
        }
        RateLimiter::hit($throttleKey, 60);

        $permohonan = Permohonan::with(['jenisIzin.opd', 'riwayatPermohonan', 'izinTerbit'])
            ->whereRaw('LOWER(no_registrasi) = ?', [strtolower($this->trackingQuery)])
            ->first();

        if ($permohonan) {
            // Ponytail & Security Audit: Sanitize tracking payload to prevent leaking applicant PII,
            // full data_input, internal user IDs, and internal verifier comments to the public client.
            $this->trackedPermohonan = [
                'no_registrasi' => $permohonan->no_registrasi,
                'status' => $permohonan->status,
                'nama_usaha' => $permohonan->nama_usaha,
                'jenis_izin_nama' => $permohonan->jenisIzin?->nama ?? '-',
                'opd_nama' => $permohonan->jenisIzin?->opd?->nama ?? 'DPMPTSP Solok Selatan',
                'tanggal_pengajuan' => $permohonan->tanggal_pengajuan
                    ? $permohonan->tanggal_pengajuan->translatedFormat('d F Y, H:i')
                    : ($permohonan->created_at ? $permohonan->created_at->translatedFormat('d F Y') : '-'),
                'lokasi_izin' => $permohonan->lokasi_izin ?? $permohonan->alamat_usaha ?? '-',
                'klasifikasi' => $permohonan->klasifikasi,
                'riwayat' => $permohonan->riwayatPermohonan->map(fn ($r) => [
                    'status' => $r->status,
                    'created_at' => $r->created_at?->translatedFormat('d M Y, H:i') ?? '-',
                    'catatan' => $r->catatan ?? 'Status diperbarui oleh sistem.',
                ])->toArray(),
            ];
            $this->trackingError = null;
            $this->trackingSearched = true;
            $this->dispatch('scroll-to-tracker');
        } else {
            $this->trackedPermohonan = null;
            $this->trackingError = "Permohonan dengan nomor \"{$this->trackingQuery}\" tidak ditemukan. Pastikan nomor registrasi sudah benar.";
            $this->trackingSearched = true;
        }
    }

    /**
     * Clear and reset tracking state.
     */
    public function resetTracking(): void
    {
        $this->trackingQuery = '';
        $this->trackedPermohonan = null;
        $this->trackingSearched = false;
        $this->trackingError = null;
    }

    /**
     * Render the landing page view.
     */
    public function render()
    {
        // Statistics
        $totalPermohonan = Permohonan::count();
        $totalIzinTerbit = Permohonan::whereIn('status', ['Izin Terbit', 'Terbit'])->count();
        $totalOpd = Opd::count();
        $totalJenisIzin = JenisIzin::where('is_active', true)->count();

        // OPD Directory Showcase
        $opdList = Opd::withCount('jenisIzin')
            ->orderBy('nama', 'asc')
            ->take(8)
            ->get();

        return view('livewire.landing-page', [
            'totalPermohonan' => $totalPermohonan,
            'totalIzinTerbit' => $totalIzinTerbit,
            'totalOpd' => $totalOpd,
            'totalJenisIzin' => $totalJenisIzin,
            'opdList' => $opdList,
            'user' => Auth::user(),
        ]);
    }
}
