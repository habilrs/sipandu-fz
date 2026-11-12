<?php

namespace App\Livewire\TemplateSurat;

use App\Models\TemplateSurat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Template Surat - SIPANDU')]
class TemplateSuratIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';

    public function mount(): void
    {
        Gate::authorize('manage-jenis-izin');
    }

    public function boot(): void
    {
        Gate::authorize('manage-jenis-izin');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    #[On('template-delete-confirmed')]
    public function delete(int $id): void
    {
        $template = TemplateSurat::with('jenisIzin')->findOrFail($id);
        Gate::authorize('delete', $template);

        $hasPendingPermits = $template->jenisIzin?->permohonan()
            ->whereIn('status', ['Pengecekan Akhir', 'Approval Kabid', 'Menunggu Tanda Tangan Kepala Dinas'])
            ->exists();

        if ($hasPendingPermits) {
            $this->dispatch('swal:alert', [
                'icon' => 'error',
                'title' => 'Tidak Dapat Dihapus',
                'text' => 'Template surat tidak dapat dihapus karena sedang digunakan oleh permohonan dalam tahap penerbitan SK.',
            ]);

            return;
        }

        $template->delete();
        session()->flash('success', 'Template surat berhasil dihapus.');
    }

    public function render(): View
    {
        $search = '%'.$this->search.'%';

        return view('livewire.template-surat.template-surat-index', [
            'templates' => TemplateSurat::with('jenisIzin')
                ->when($this->search !== '', function (Builder $query) use ($search): void {
                    $query->where(function (Builder $query) use ($search): void {
                        $query->where('nama_template', 'like', $search)
                            ->orWhereHas('jenisIzin', fn (Builder $jenisIzinQuery) => $jenisIzinQuery->where('nama', 'like', $search));
                    });
                })
                ->latest()
                ->paginate(10),
        ]);
    }
}
