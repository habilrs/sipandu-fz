<?php

namespace App\Livewire\Users;

use App\Models\Opd;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen User - SIPANDU')]
class UserIndex extends Component
{
    use WithFileUploads, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public bool $isFormPage = false;

    // Filters
    public string $search = '';

    public string $roleFilter = '';

    public string $opdFilter = '';

    public bool $isDeleteModalOpen = false;

    #[Locked]
    public ?int $userIdBeingEdited = null;

    #[Locked]
    public ?int $userIdBeingDeleted = null;

    // Form fields
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = '';

    public string $nik = '';

    public string $tempat_lahir = '';

    public string $tanggal_lahir = '';

    public string $jenis_kelamin = '';

    public string $alamat = '';

    public ?TemporaryUploadedFile $foto = null;

    public string $currentFotoPath = '';

    public ?int $role_id = null;

    public ?int $opd_id = null;

    public bool $is_active = true;

    /**
     * Authorize component access.
     */
    public function mount(?int $id = null): void
    {
        Gate::authorize('manage-users');

        $this->isFormPage = request()->routeIs('users.create', 'users.edit');

        if (request()->routeIs('users.create')) {
            $this->resetForm();
        } elseif ($id !== null) {
            $this->loadUserForEditing($id);
        }
    }

    public function boot(): void
    {
        Gate::authorize('manage-users');
    }

    /**
     * Reset pagination when search or filters change.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatingOpdFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Check if the currently selected role is 'OPD'.
     */
    public function getIsOpdRoleProperty(): bool
    {
        if (! $this->role_id) {
            return false;
        }

        $role = Role::find($this->role_id);

        return $role && strtolower($role->name) === 'opd';
    }

    /**
     * Watch role_id change to clear opd_id if role is not OPD.
     */
    public function updatedRoleId($value): void
    {
        if (! $this->isOpdRole) {
            $this->opd_id = null;
        }
    }

    /**
     * Validation rules.
     */
    protected function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userIdBeingEdited),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'nik' => [
                'nullable',
                'string',
                'digits:16',
                Rule::unique('users', 'nik')->ignore($this->userIdBeingEdited),
            ],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['boolean'],
        ];

        if (! $this->userIdBeingEdited) {
            $rules['password'] = ['required', 'string', 'min:8'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:8'];
        }

        // Jika role = OPD, wajib memilih instansi OPD
        if ($this->isOpdRole) {
            $rules['opd_id'] = ['required', 'exists:opds,id'];
        } else {
            $rules['opd_id'] = ['nullable'];
        }

        return $rules;
    }

    /**
     * Custom validation messages.
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'role_id.required' => 'Role pengguna wajib dipilih.',
            'opd_id.required' => 'Karena role yang dipilih adalah OPD, maka wajib memilih OPD.',
            'password.required' => 'Kata sandi wajib diisi untuk pengguna baru.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'tanggal_lahir.date' => 'Masukkan tanggal lahir yang valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin yang tersedia.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.extensions' => 'Ekstensi foto harus .jpg, .jpeg, .png, atau .webp.',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->isFormPage = true;
        $this->isModalOpen = true;
    }

    public function edit(int $id): void
    {
        $this->loadUserForEditing($id);
        $this->isFormPage = true;
        $this->isModalOpen = true;
    }

    private function loadUserForEditing(int $id): void
    {
        $this->resetValidation();
        $user = User::findOrFail($id);

        $this->userIdBeingEdited = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->nik = $user->nik ?? '';
        $this->tempat_lahir = $user->tempat_lahir ?? '';
        $this->tanggal_lahir = $user->tanggal_lahir?->format('Y-m-d') ?? '';
        $this->jenis_kelamin = $user->jenis_kelamin ?? '';
        $this->alamat = $user->alamat ?? '';
        $this->foto = null;
        $this->currentFotoPath = $user->foto ?? '';
        $this->role_id = $user->role_id;
        $this->opd_id = $user->opd_id;
        $this->is_active = (bool) $user->is_active;
        $this->password = '';

    }

    /**
     * Save (create or update) user.
     */
    public function save(): void
    {
        $this->validate();

        $user = $this->userIdBeingEdited ? User::findOrFail($this->userIdBeingEdited) : null;
        Gate::authorize($user ? 'update' : 'create', $user ?? User::class);
        $oldFotoPath = $user?->foto;
        $fotoPath = $this->foto?->store('foto-user', 'local');

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'nik' => $this->nik ?: null,
            'tempat_lahir' => $this->tempat_lahir ?: null,
            'tanggal_lahir' => $this->tanggal_lahir ?: null,
            'jenis_kelamin' => $this->jenis_kelamin ?: null,
            'alamat' => $this->alamat ?: null,
            'role_id' => $this->role_id,
            'opd_id' => $this->isOpdRole ? $this->opd_id : null,
            'is_active' => $this->is_active,
        ];

        if ($user && $user->id === Auth::id()) {
            $data['is_active'] = true;
            $data['role_id'] = $user->role_id;
        }

        if ($fotoPath) {
            $data['foto'] = $fotoPath;
        }

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->userIdBeingEdited) {
            $user->update($data);
            $msg = "Pengguna {$user->name} berhasil diperbarui.";
        } else {
            $user = User::create($data);
            $msg = "Pengguna {$user->name} berhasil ditambahkan.";
        }

        if ($fotoPath && $oldFotoPath) {
            Storage::disk('local')->delete($oldFotoPath);
            Storage::disk('public')->delete($oldFotoPath);
        }

        if ($user->id === Auth::id()) {
            $this->dispatch('profile-updated', photoUrl: $user->foto ? route('users.photo', $user) : asset('template/images/avatar.png'));
        }

        session()->flash('success', $msg);
        $this->redirectRoute('users.index');
    }

    /**
     * Toggle user active status directly from table.
     */
    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        Gate::authorize('toggleActive', $user);

        if ($user->id === Auth::id()) {
            $msg = 'Anda tidak dapat menonaktifkan akun sendiri.';
            session()->flash('error', $msg);
            $this->dispatch('swal:alert', [
                'icon' => 'error',
                'title' => 'Aksi Ditolak',
                'text' => $msg,
            ]);

            return;
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $msg = "Akun {$user->name} berhasil {$statusText}.";
        session()->flash('success', $msg);
        $this->dispatch('swal:toast', [
            'icon' => 'success',
            'title' => $msg,
        ]);
    }

    /**
     * Confirm user deletion.
     */
    public function confirmDelete(int $id): void
    {
        Gate::authorize('delete', User::findOrFail($id));

        if ($id === Auth::id()) {
            $msg = 'Anda tidak dapat menghapus akun Anda sendiri.';
            session()->flash('error', $msg);
            $this->dispatch('swal:alert', [
                'icon' => 'error',
                'title' => 'Aksi Ditolak',
                'text' => $msg,
            ]);

            return;
        }

        $this->userIdBeingDeleted = $id;
        $this->isDeleteModalOpen = true;

        $user = User::find($id);
        $name = $user ? $user->name : 'pengguna ini';

        $this->dispatch('swal:confirm-delete', [
            'id' => $id,
            'title' => 'Hapus Pengguna?',
            'text' => "Akun pengguna '{$name}' akan dihapus secara permanen dari sistem.",
            'confirmButtonText' => 'Ya, Hapus!',
            'cancelButtonText' => 'Batal',
        ]);
    }

    /**
     * Delete user after confirmation.
     */
    public function delete(): void
    {
        if ($this->userIdBeingDeleted) {
            $user = User::find($this->userIdBeingDeleted);
            if ($user) {
                Gate::authorize('delete', $user);
            }
            if ($user && $user->id !== Auth::id()) {
                if ($user->permohonan()->exists()) {
                    $this->isDeleteModalOpen = false;
                    $this->userIdBeingDeleted = null;
                    $this->dispatch('swal:alert', [
                        'icon' => 'error',
                        'title' => 'Tidak Dapat Dihapus',
                        'text' => "Akun '{$user->name}' tidak dapat dihapus karena memiliki riwayat permohonan izin resmi. Silakan nonaktifkan akun pengguna sebagai gantinya.",
                    ]);

                    return;
                }

                $name = $user->name;
                $user->delete();
                $msg = "Pengguna {$name} berhasil dihapus.";
                session()->flash('success', $msg);
                $this->dispatch('swal:toast', [
                    'icon' => 'success',
                    'title' => $msg,
                ]);
            }
        }

        $this->isDeleteModalOpen = false;
        $this->userIdBeingDeleted = null;
    }

    /**
     * Close modal and reset form.
     */
    public function closeModal(): void
    {
        $this->isDeleteModalOpen = false;
        $this->resetForm();
    }

    /**
     * Reset form fields.
     */
    private function resetForm(): void
    {
        $this->userIdBeingEdited = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->password = '';
        $this->nik = '';
        $this->tempat_lahir = '';
        $this->tanggal_lahir = '';
        $this->jenis_kelamin = '';
        $this->alamat = '';
        $this->foto = null;
        $this->currentFotoPath = '';
        $this->role_id = null;
        $this->opd_id = null;
        $this->is_active = true;
    }

    /**
     * Render the component view.
     */
    public function render()
    {
        $roles = Role::orderBy('name')->get();
        $opds = Opd::orderBy('nama')->get();

        if ($this->isFormPage) {
            return view('livewire.users.user-form', [
                'roles' => $roles,
                'opds' => $opds,
            ]);
        }

        $users = User::with(['role', 'opd'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                        ->orWhere('phone', 'like', "%{$this->search}%")
                        ->orWhere('nik', 'like', "%{$this->search}%");
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role_id', $this->roleFilter);
            })
            ->when($this->opdFilter, function ($query) {
                $query->where('opd_id', $this->opdFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.users.user-index', [
            'users' => $users,
            'roles' => $roles,
            'opds' => $opds,
        ]);
    }
}
