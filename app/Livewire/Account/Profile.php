<?php

namespace App\Livewire\Account;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Profil - SIPANDU')]
class Profile extends Component
{
    use WithFileUploads;

    public function boot(): void
    {
        abort_unless(Auth::check(), 401);
    }

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $nik = '';

    public string $tempat_lahir = '';

    public string $tanggal_lahir = '';

    public string $jenis_kelamin = '';

    public string $alamat = '';

    public ?TemporaryUploadedFile $foto = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->nik = $user->nik ?? '';
        $this->tempat_lahir = $user->tempat_lahir ?? '';
        $this->tanggal_lahir = $user->tanggal_lahir?->format('Y-m-d') ?? '';
        $this->jenis_kelamin = $user->jenis_kelamin ?? '';
        $this->alamat = $user->alamat ?? '';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore(Auth::id())],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'nik' => ['required', 'string', 'digits:16', Rule::unique('users', 'nik')->ignore(Auth::id())],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Masukkan tanggal lahir yang valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilih Laki-laki atau Perempuan.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.extensions' => 'Ekstensi foto harus .jpg, .jpeg, .png, atau .webp.',
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();
        $user = Auth::user();
        Gate::authorize('update', $user);
        $oldFotoPath = $user->foto;
        $fotoPath = $this->foto?->store('foto-user', 'local');
        unset($validated['foto']);

        if ($fotoPath) {
            $validated['foto'] = $fotoPath;
        }

        $user->update($validated);

        if ($fotoPath && $oldFotoPath) {
            Storage::disk('local')->delete($oldFotoPath);
            Storage::disk('public')->delete($oldFotoPath);
        }

        $this->foto = null;
        $this->dispatch('swal:toast', icon: 'success', title: 'Profil berhasil diperbarui.');
        $this->dispatch('profile-updated', photoUrl: $user->foto ? route('users.photo', $user) : asset('template/images/avatar.png'));
    }

    public function render(): View
    {
        return view('livewire.account.profile');
    }
}
