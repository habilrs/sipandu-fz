<?php

namespace App\Livewire\Audit;

use App\Models\ActivityLog;
use App\Support\AuditPrivacy;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Log Aktivitas - SIPANDU')]
class ActivityLogIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';

    public string $actionFilter = '';

    public function mount(): void
    {
        Gate::authorize('view-activity-logs');
    }

    public function boot(): void
    {
        Gate::authorize('view-activity-logs');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingActionFilter(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        Gate::authorize('view-activity-logs');

        $privacy = app(AuditPrivacy::class);
        $normalizedSearch = $privacy->maskEmails($this->search);
        $hashedIpSearch = filter_var($this->search, FILTER_VALIDATE_IP)
            ? $privacy->hashIp($this->search)
            : null;

        $logs = ActivityLog::query()
            ->with('user:id,name')
            ->when($this->actionFilter !== '', fn ($query) => $query->where('action', $this->actionFilter))
            ->when($this->search !== '', function ($query) use ($normalizedSearch, $hashedIpSearch): void {
                $search = '%'.$normalizedSearch.'%';
                $query->where(function ($query) use ($search, $hashedIpSearch): void {
                    $query->where('description', 'like', $search)
                        ->orWhere('subject_type', 'like', $search)
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', $search));

                    if ($hashedIpSearch !== null) {
                        $query->orWhere('ip_address', $hashedIpSearch);
                    }
                });
            })
            ->latest('created_at')
            ->paginate(20);

        return view('livewire.audit.activity-log-index', ['logs' => $logs]);
    }
}
