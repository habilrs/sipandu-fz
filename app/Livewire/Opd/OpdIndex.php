<?php

namespace App\Livewire\Opd;

use App\Models\Opd;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen OPD - SIPANDU')]
class OpdIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public bool $isFormPage = false;

    public bool $isModalOpen = false;

    // Search filter
    public string $search = '';

    public bool $isDeleteModalOpen = false;

    #[Locked]
    public ?int $opdIdBeingEdited = null;

    #[Locked]
    public ?int $opdIdBeingDeleted = null;

    // Form fields
    public string $nama = '';

    public string $singkatan = '';

    public string $alamat = '';

    public string $telepon = '';

    public string $email = '';

    /**
     * Authorize component access.
     */
    public function mount(?int $id = null): void
    {
        Gate::authorize('manage-opd');

        $this->isFormPage = request()->routeIs('opd.create', 'opd.edit');

        if (request()->routeIs('opd.create')) {
            $this->resetForm();
        } elseif ($id !== null) {
            $this->loadOpdForEditing($id);
        }
    }

    public function boot(): void
    {
        Gate::authorize('manage-opd');
    }

    /**
     * Reset pagination when searching.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Validation rules.
     */
    protected function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * Custom validation messages.
     */
    protected function messages(): array
    {
        return [
            'nama.required' => 'Nama instansi OPD wajib diisi.',
            'nama.max' => 'Nama instansi OPD maksimal 255 karakter.',
            'singkatan.max' => 'Singkatan OPD maksimal 100 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
            'telepon.max' => 'Nomor telepon maksimal 30 karakter.',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function edit(int $id): void
    {
        $this->loadOpdForEditing($id);
        $this->isModalOpen = true;
    }

    private function loadOpdForEditing(int $id): void
    {
        $this->resetValidation();
        $opd = Opd::findOrFail($id);

        $this->opdIdBeingEdited = $opd->id;
        $this->nama = $opd->nama;
        $this->singkatan = $opd->singkatan ?? '';
        $this->alamat = $opd->alamat ?? '';
        $this->telepon = $opd->telepon ?? '';
        $this->email = $opd->email ?? '';

    }

    /**
     * Save (create or update) OPD.
     */
    public function save(): void
    {
        $opd = $this->opdIdBeingEdited ? Opd::findOrFail($this->opdIdBeingEdited) : null;
        Gate::authorize($opd ? 'update' : 'create', $opd ?? Opd::class);
        $this->validate();

        $data = [
            'nama' => $this->nama,
            'singkatan' => $this->singkatan ?: null,
            'alamat' => $this->alamat ?: null,
            'telepon' => $this->telepon ?: null,
            'email' => $this->email ?: null,
        ];

        if ($this->opdIdBeingEdited) {
            $opd->update($data);
            $msg = "Instansi OPD {$opd->nama} berhasil diperbarui.";
        } else {
            $opd = Opd::create($data);
            $msg = "Instansi OPD {$opd->nama} berhasil ditambahkan.";
        }

        session()->flash('success', $msg);
        $this->isModalOpen = false;
        $this->redirectRoute('opd.index');
    }

    /**
     * Confirm OPD deletion.
     */
    public function confirmDelete(int $id): void
    {
        Gate::authorize('delete', Opd::findOrFail($id));
        $this->opdIdBeingDeleted = $id;
        $this->isDeleteModalOpen = true;

        $opd = Opd::find($id);
        $nama = $opd ? $opd->nama : 'instansi OPD ini';

        $this->dispatch('swal:confirm-delete', [
            'id' => $id,
            'title' => 'Hapus Instansi OPD?',
            'text' => "Data instansi '{$nama}' akan dihapus dari sistem. Akun pengguna terkait OPD ini akan dilepas penugasannya.",
            'confirmButtonText' => 'Ya, Hapus!',
            'cancelButtonText' => 'Batal',
        ]);
    }

    /**
     * Delete OPD after confirmation.
     */
    public function delete(): void
    {
        if ($this->opdIdBeingDeleted) {
            $opd = Opd::withCount(['users', 'jenisIzin'])->find($this->opdIdBeingDeleted);
            if ($opd) {
                Gate::authorize('delete', $opd);
                if ($opd->jenis_izin_count > 0 || $opd->users_count > 0) {
                    $this->isDeleteModalOpen = false;
                    $this->opdIdBeingDeleted = null;
                    $this->dispatch('swal:alert', [
                        'icon' => 'error',
                        'title' => 'Tidak Dapat Dihapus',
                        'text' => "Instansi '{$opd->nama}' tidak dapat dihapus karena masih terkait dengan {$opd->jenis_izin_count} jenis izin dan {$opd->users_count} pengguna.",
                    ]);

                    return;
                }

                $nama = $opd->nama;
                $opd->delete();
                $msg = "Instansi OPD {$nama} berhasil dihapus.";
                session()->flash('success', $msg);
                $this->dispatch('swal:toast', [
                    'icon' => 'success',
                    'title' => $msg,
                ]);
            }
        }

        $this->isDeleteModalOpen = false;
        $this->opdIdBeingDeleted = null;
    }

    /**
     * Close modal and reset form.
     */
    public function closeModal(): void
    {
        $this->isModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->resetForm();
    }

    /**
     * Reset form fields.
     */
    private function resetForm(): void
    {
        $this->opdIdBeingEdited = null;
        $this->nama = '';
        $this->singkatan = '';
        $this->alamat = '';
        $this->telepon = '';
        $this->email = '';
    }

    /**
     * Render the component view.
     */
    public function render()
    {
        if ($this->isFormPage) {
            return view('livewire.opd.opd-form');
        }

        $opds = Opd::withCount(['users', 'jenisIzin'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', "%{$this->search}%")
                        ->orWhere('singkatan', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('telepon', 'like', "%{$this->search}%")
                        ->orWhere('alamat', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.opd.opd-index', [
            'opds' => $opds,
        ]);
    }
}
