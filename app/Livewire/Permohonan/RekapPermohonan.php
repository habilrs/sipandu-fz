<?php

namespace App\Livewire\Permohonan;

use App\Models\Permohonan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Rekap Data Izin - SIPANDU')]
class RekapPermohonan extends Component
{
    public string $period = 'this_month';

    public string $start_date = '';

    public string $end_date = '';

    public function mount(): void
    {
        Gate::authorize('export-permohonan');
    }

    public function boot(): void
    {
        Gate::authorize('export-permohonan');
    }

    public function exportUrl(string $format): string
    {
        Gate::authorize('export-permohonan');
        $this->validate([
            'period' => ['required', Rule::in(['today', 'this_month', 'last_3_months', 'custom'])],
            'start_date' => ['required_if:period,custom', 'nullable', 'date'],
            'end_date' => ['required_if:period,custom', 'nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'start_date.required_if' => 'Tanggal mulai wajib dipilih.',
            'end_date.required_if' => 'Tanggal akhir wajib dipilih.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal mulai.',
        ]);

        abort_unless(in_array($format, ['pdf', 'docx', 'csv'], true), 404);

        return route('permohonan.export', array_filter([
            'format' => $format,
            'period' => $this->period,
            'start_date' => $this->period === 'custom' ? $this->start_date : null,
            'end_date' => $this->period === 'custom' ? $this->end_date : null,
        ]));
    }

    public function render(): View
    {
        $query = $this->reportQuery();

        return view('livewire.permohonan.rekap-permohonan', [
            'permohonans' => (clone $query)->latest('tanggal_pengajuan')->paginate(10),
            'totalIzinTerbit' => (clone $query)->count(),
            'canExport' => in_array($this->period, ['today', 'this_month', 'last_3_months', 'custom'], true)
                && ($this->period !== 'custom' || $this->hasValidCustomRange()),
        ]);
    }

    private function reportQuery(): Builder
    {
        $user = Auth::user();
        $query = Permohonan::query()->with(['user:id,name', 'jenisIzin:id,nama,opd_id', 'jenisIzin.opd:id,nama,singkatan', 'izinTerbit']);
        $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit
            ->whereNotNull('ditandatangani_pada'));

        if ($user?->isOpd()) {
            $query->whereHas('jenisIzin', fn (Builder $jenisIzin) => $jenisIzin->where('opd_id', $user->opd_id));
        }

        $today = now();
        match ($this->period) {
            'today' => $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit->whereDate('tanggal_terbit', $today->toDateString())->whereNotNull('ditandatangani_pada')),
            'this_month' => $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit->whereBetween('tanggal_terbit', [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()])->whereNotNull('ditandatangani_pada')),
            'last_3_months' => $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit->whereBetween('tanggal_terbit', [$today->copy()->subMonths(3)->toDateString(), $today->toDateString()])->whereNotNull('ditandatangani_pada')),
            'custom' => $this->applyCustomRange($query),
            default => null,
        };

        return $query;
    }

    private function applyCustomRange(Builder $query): void
    {
        if ($this->hasValidCustomRange()) {
            $query->whereHas('izinTerbit', fn (Builder $izinTerbit) => $izinTerbit
                ->whereDate('tanggal_terbit', '>=', $this->start_date)
                ->whereDate('tanggal_terbit', '<=', $this->end_date)
                ->whereNotNull('ditandatangani_pada'));

            return;
        }

        $query->whereRaw('1 = 0');
    }

    private function hasValidCustomRange(): bool
    {
        return Validator::make([
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ], [
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ])->passes();
    }
}
