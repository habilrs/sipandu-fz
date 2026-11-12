<?php

namespace App\Livewire\Admin;

use App\Models\SystemSetting as SystemSettingModel;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pengaturan Sistem - SIPANDU')]
class SystemSettings extends Component
{
    use WithFileUploads;

    public string $appName = '';

    public ?TemporaryUploadedFile $logo = null;

    public string $officeLocation = '';

    public string $officeEmail = '';

    public string $officePhone = '';

    public string $officeHours = '';

    /** @var array<int, array{platform: string, url: string}> */
    public array $socialLinks = [];

    public function mount(): void
    {
        Gate::authorize('manage-system-settings');

        $settings = SystemSettingModel::current();
        $this->appName = $settings->app_name ?? 'SIPANDU';
        $this->officeLocation = $settings->office_location ?? '';
        $this->officeEmail = $settings->office_email ?? '';
        $this->officePhone = $settings->office_phone ?? '';
        $this->officeHours = $settings->office_hours ?? '';
        $this->socialLinks = $settings->social_links ?? [];
    }

    public function boot(): void
    {
        Gate::authorize('manage-system-settings');
    }

    protected function rules(): array
    {
        return [
            'appName' => ['required', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'officeLocation' => ['required', 'string', 'max:1000'],
            'officeEmail' => ['required', 'email', 'max:255'],
            'officePhone' => ['required', 'string', 'max:50', 'regex:/^[0-9]+$/'],
            'officeHours' => ['required', 'string', 'max:255'],
            'socialLinks' => ['array', 'max:10'],
            'socialLinks.*.platform' => ['required', 'string', 'max:40'],
            'socialLinks.*.url' => ['required', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'appName.required' => 'Nama aplikasi wajib diisi.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, PNG, atau WEBP.',
            'logo.extensions' => 'Ekstensi logo harus .jpg, .jpeg, .png, atau .webp.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'officeLocation.required' => 'Lokasi kantor wajib diisi.',
            'officeEmail.required' => 'Email kantor wajib diisi.',
            'officeEmail.email' => 'Format email kantor tidak valid.',
            'officePhone.required' => 'Nomor telepon kantor wajib diisi.',
            'officePhone.regex' => 'Nomor telepon kantor hanya boleh berisi angka.',
            'officeHours.required' => 'Jam operasi kantor wajib diisi.',
            'socialLinks.*.platform.required' => 'Pilih jenis akun media sosial.',
            'socialLinks.*.url.required' => 'Tautan akun media sosial wajib diisi.',
            'socialLinks.*.url.url' => 'Masukkan tautan yang valid dan diawali http:// atau https://.',
            'socialLinks.*.url.regex' => 'Tautan akun harus diawali http:// atau https://.',
            'socialLinks.max' => 'Maksimal 10 akun media sosial.',
        ];
    }

    public function addSocialLink(): void
    {
        $this->socialLinks[] = ['platform' => '', 'url' => ''];
    }

    public function removeSocialLink(int $index): void
    {
        unset($this->socialLinks[$index]);
        $this->socialLinks = array_values($this->socialLinks);
        $this->resetValidation('socialLinks');
    }

    public function save(): void
    {
        $validated = $this->validate();
        $settings = SystemSettingModel::query()->first() ?? new SystemSettingModel;
        $previousLogo = $settings->logo_path;
        $newLogo = $this->logo?->store('system', 'public');

        $settings->fill([
            'app_name' => $validated['appName'],
            'logo_path' => $newLogo ?? $previousLogo,
            'social_links' => array_values($validated['socialLinks'] ?? []),
            'office_location' => $validated['officeLocation'],
            'office_email' => $validated['officeEmail'],
            'office_phone' => $validated['officePhone'],
            'office_hours' => $validated['officeHours'],
        ])->save();

        if ($newLogo && $previousLogo) {
            Storage::disk('public')->delete($previousLogo);
        }

        $this->logo = null;
        SystemSettingModel::clearCache();
        $this->dispatch('swal:toast', icon: 'success', title: 'Pengaturan sistem berhasil disimpan.');
    }

    public function render(): View
    {
        return view('livewire.admin.system-settings', [
            'settings' => SystemSettingModel::current(),
        ]);
    }
}
