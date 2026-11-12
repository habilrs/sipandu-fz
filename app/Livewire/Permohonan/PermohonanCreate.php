<?php

namespace App\Livewire\Permohonan;

use App\Models\DokumenPermohonan;
use App\Models\JenisIzin;
use App\Models\Permohonan;
use App\Models\RiwayatPermohonan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pengajuan Izin Baru - SIPANDU DPMPTSP')]
class PermohonanCreate extends Component
{
    use WithFileUploads;

    public int $currentStep = 1;

    public int $totalSteps = 4;

    // Step 1: Jenis Izin & Data Pemohon / Usaha
    public int|string|null $jenis_izin_id = null;

    public ?string $nama_pemohon = '';

    public ?string $nik_pemohon = '';

    public ?string $telepon_pemohon = '';

    public ?string $email_pemohon = '';

    public ?string $alamat_pemohon = '';

    public ?string $nama_usaha = '';

    public ?string $alamat_usaha = '';

    /** @var array<string, mixed> */
    public array $dataInput = [];

    // Step 2: Lokasi Izin & Peta
    public ?string $lokasi_izin = '';

    public float|string|null $latitude_izin = null;

    public float|string|null $longitude_izin = null;

    public ?string $catatan = '';

    // Step 3: Upload Syarat Dokumen
    /**
     * @var array<int, mixed>
     */
    public array $uploadedFiles = [];

    // Step 4: Pernyataan Tanggung Jawab
    public bool $pernyataan_tanggung_jawab = false;

    /**
     * Initialize form data with applicant's logged in profile.
     */
    public function mount(): void
    {
        Gate::authorize('create-permohonan');

        $this->latitude_izin = -1.5833000;
        $this->longitude_izin = 101.2500000;

        $user = Auth::user();
        if ($user) {
            $this->nama_pemohon = $user->name ?? '';
            $this->nik_pemohon = $user->nik ?? '';
            $this->telepon_pemohon = $user->phone ?? '';
            $this->email_pemohon = $user->email ?? '';
            $this->alamat_pemohon = $user->alamat ?? '';
        }

        if (request()->has('jenis_izin')) {
            $this->jenis_izin_id = (int) request('jenis_izin');
        }
    }

    public function boot(): void
    {
        Gate::authorize('create-permohonan');
    }

    /**
     * Handle change of selected Jenis Izin.
     */
    public function updatedJenisIzinId(): void
    {
        $this->uploadedFiles = [];
        $this->dataInput = [];
    }

    /**
     * Get selected Jenis Izin model instance.
     */
    public function getSelectedJenisIzinProperty(): ?JenisIzin
    {
        if (! $this->jenis_izin_id) {
            return null;
        }

        return JenisIzin::with(['sektor', 'opd', 'syaratDokumen'])->find($this->jenis_izin_id);
    }

    /**
     * Validate and advance to next step.
     */
    public function nextStep(): void
    {
        $this->validateCurrentStep();

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            $this->dispatch('step-changed', step: $this->currentStep);
        }
    }

    /**
     * Return to previous step.
     */
    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->dispatch('step-changed', step: $this->currentStep);
        }
    }

    /**
     * Go to a specific step if earlier steps are valid.
     */
    public function goToStep(int $step): void
    {
        if ($step < $this->currentStep) {
            $this->currentStep = $step;
            $this->dispatch('step-changed', step: $this->currentStep);

            return;
        }

        for ($s = $this->currentStep; $s < $step; $s++) {
            $this->validateStep($s);
        }

        $this->currentStep = $step;
        $this->dispatch('step-changed', step: $this->currentStep);
    }

    /**
     * Validate inputs for the current step.
     */
    public function validateCurrentStep(): void
    {
        $this->validateStep($this->currentStep);
    }

    /**
     * Validate rules for a specific step.
     */
    protected function validateStep(int $step): void
    {
        if ($step === 1) {
            $rules = [
                'jenis_izin_id' => [
                    'required',
                    Rule::exists('jenis_izin', 'id')->where('is_active', true),
                ],
                'nama_pemohon' => ['required', 'string', 'max:255'],
                'nik_pemohon' => ['nullable', 'string', 'digits:16'],
                'telepon_pemohon' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
                'email_pemohon' => ['nullable', 'email', 'max:255'],
                'nama_usaha' => ['required', 'string', 'max:255'],
                'alamat_usaha' => ['required', 'string'],
            ];
            $messages = [
                'jenis_izin_id.required' => 'Silakan pilih jenis izin yang ingin diajukan.',
                'jenis_izin_id.exists' => 'Jenis izin yang dipilih tidak valid.',
                'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
                'nik_pemohon.digits' => 'NIK harus berjumlah tepat 16 digit.',
                'telepon_pemohon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
                'telepon_pemohon.regex' => 'Nomor telepon hanya boleh berisi angka.',
                'nama_usaha.required' => 'Nama usaha atau objek perizinan wajib diisi.',
                'alamat_usaha.required' => 'Alamat usaha atau objek izin wajib diisi.',
            ];

            foreach ($this->selectedJenisIzin?->field_definitions ?? [] as $field) {
                $id = $field['id'] ?? null;
                if (! is_string($id) || $id === '') {
                    continue;
                }

                $label = (string) ($field['label'] ?? 'Data tambahan');
                $type = $field['type'] ?? 'text';
                $rules['dataInput.'.$id] = [
                    ($field['is_required'] ?? true) ? 'required' : 'nullable',
                    ...match ($type) {
                        'textarea' => ['string', 'max:5000'],
                        'number' => ['numeric'],
                        'date' => ['date'],
                        'email' => ['email', 'max:255'],
                        default => ['string', 'max:255'],
                    },
                ];
                $messages['dataInput.'.$id.'.required'] = $label.' wajib diisi.';
                $messages['dataInput.'.$id.'.numeric'] = $label.' harus berupa angka.';
                $messages['dataInput.'.$id.'.date'] = 'Format '.$label.' tidak valid.';
                $messages['dataInput.'.$id.'.email'] = 'Format '.$label.' tidak valid.';
            }

            $this->validate($rules, $messages);
        } elseif ($step === 2) {
            $this->validate([
                'lokasi_izin' => ['required', 'string'],
                'latitude_izin' => ['required', 'numeric', 'between:-90,90'],
                'longitude_izin' => ['required', 'numeric', 'between:-180,180'],
            ], [
                'lokasi_izin.required' => 'Detail alamat lokasi izin wajib diisi.',
                'latitude_izin.required' => 'Titik koordinat latitude wajib ditentukan pada peta.',
                'longitude_izin.required' => 'Titik koordinat longitude wajib ditentukan pada peta.',
                'latitude_izin.numeric' => 'Format latitude harus berupa angka koordinat valid.',
                'longitude_izin.numeric' => 'Format longitude harus berupa angka koordinat valid.',
            ]);
        } elseif ($step === 3) {
            $syaratList = $this->selectedJenisIzin?->syaratDokumen ?? collect();
            $rules = [];
            $messages = [];

            foreach ($syaratList as $syarat) {
                if ($syarat->is_required) {
                    $rules["uploadedFiles.{$syarat->id}"] = ['required', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png'];
                    $messages["uploadedFiles.{$syarat->id}.required"] = "Dokumen '{$syarat->nama}' wajib diunggah.";
                    $messages["uploadedFiles.{$syarat->id}.max"] = "Ukuran file '{$syarat->nama}' maksimal 10 MB.";
                    $messages["uploadedFiles.{$syarat->id}.mimes"] = "Format file '{$syarat->nama}' harus PDF, JPG, atau PNG.";
                    $messages["uploadedFiles.{$syarat->id}.extensions"] = "Ekstensi file '{$syarat->nama}' harus .pdf, .jpg, .jpeg, atau .png.";
                } else {
                    $rules["uploadedFiles.{$syarat->id}"] = ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png'];
                    $messages["uploadedFiles.{$syarat->id}.max"] = "Ukuran file '{$syarat->nama}' maksimal 10 MB.";
                    $messages["uploadedFiles.{$syarat->id}.mimes"] = "Format file '{$syarat->nama}' harus PDF, JPG, atau PNG.";
                    $messages["uploadedFiles.{$syarat->id}.extensions"] = "Ekstensi file '{$syarat->nama}' harus .pdf, .jpg, .jpeg, atau .png.";
                }
            }

            if (! empty($rules)) {
                $this->validate($rules, $messages);
            }
        } elseif ($step === 4) {
            $this->validate([
                'pernyataan_tanggung_jawab' => ['accepted'],
            ], [
                'pernyataan_tanggung_jawab.accepted' => 'Anda wajib mencentang surat pernyataan keabsahan dan tanggung jawab sebelum mengirim permohonan.',
            ]);
        }
    }

    /**
     * Remove an uploaded file for a specific syarat document.
     */
    public function removeUploadedFile(int $syaratId): void
    {
        if (isset($this->uploadedFiles[$syaratId])) {
            unset($this->uploadedFiles[$syaratId]);
        }
    }

    /**
     * Update coordinates and optionally address from map interaction.
     */
    public function setCoordinates(float $lat, float $lng, ?string $lokasi = null): void
    {
        $this->latitude_izin = round($lat, 7);
        $this->longitude_izin = round($lng, 7);

        if ($lokasi !== null && trim($lokasi) !== '') {
            $this->lokasi_izin = trim($lokasi);
        }
    }

    /**
     * Alias for setting coordinates.
     */
    public function updateCoordinates(float|string $lat, float|string $lng, ?string $lokasi = null): void
    {
        $this->setCoordinates((float) $lat, (float) $lng, $lokasi);
    }

    /**
     * Reverse geocode address automatically from coordinates (using OpenStreetMap Nominatim - 100% Free).
     */
    public function reverseGeocodeLocation(?float $lat = null, ?float $lng = null): void
    {
        $lat = $lat ?? (float) $this->latitude_izin;
        $lng = $lng ?? (float) $this->longitude_izin;

        if (! is_finite($lat) || ! is_finite($lng) || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $this->lokasi_izin = '';
            $this->addError('lokasi_izin', 'Titik lokasi tidak valid, pilih kembali pada peta.');

            return;
        }

        $throttleKey = 'reverse-geocode:'.request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 30)) {
            return;
        }
        RateLimiter::hit($throttleKey, 60);

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'User-Agent' => 'SIPANDU-DPMPTSP/1.0 (contact@sipandu.go.id)',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

            if (! $response->successful() || ! is_string($response->json('display_name')) || trim($response->json('display_name')) === '') {
                $this->lokasi_izin = '';
                $this->addError('lokasi_izin', 'Alamat dari peta gagal diverifikasi. Pilih titik lokasi kembali atau masukkan alamat yang valid.');

                return;
            }

            $this->lokasi_izin = trim($response->json('display_name'));
        } catch (\Throwable $e) {
            report($e);
            $this->lokasi_izin = '';
            $this->addError('lokasi_izin', 'Layanan peta tidak dapat dihubungi. Silakan pilih titik kembali atau masukkan alamat yang valid.');
        }
    }

    /**
     * Final submission of permit application.
     */
    public function submit(): void
    {
        for ($s = 1; $s <= 4; $s++) {
            $this->validateStep($s);
        }

        $user = Auth::user();
        abort_unless($user, 403);

        $jenisIzin = JenisIzin::where('is_active', true)->findOrFail((int) $this->jenis_izin_id);
        $dataInputSnapshot = $jenisIzin->snapshotInputData($this->dataInput);
        $storedFiles = [];

        try {
            $permohonan = DB::transaction(function () use ($user, $dataInputSnapshot, $jenisIzin, &$storedFiles) {
                $currentYearMonth = date('Ym');
                $count = Permohonan::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', date('m'))
                    ->lockForUpdate()
                    ->count();

                $noRegistrasi = 'REG-'.$currentYearMonth.'-'.str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
                while (Permohonan::where('no_registrasi', $noRegistrasi)->exists()) {
                    $count++;
                    $noRegistrasi = 'REG-'.$currentYearMonth.'-'.str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
                }

                $baseSlug = Str::slug($noRegistrasi.'-'.$this->nama_usaha);
                $slug = $baseSlug;
                $slugCount = 1;
                while (Permohonan::where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$slugCount}";
                    $slugCount++;
                }

                // Sinkronkan pembaruan kontak dan alamat pemohon ke profil akun
                $userUpdates = array_filter([
                    'name' => $this->nama_pemohon ?: $user->name,
                    'phone' => $this->telepon_pemohon ?: $user->phone,
                    'alamat' => $this->alamat_pemohon ?: $user->alamat,
                ], static fn ($value) => $value !== null && $value !== '');

                if (! empty($userUpdates)) {
                    $user->update($userUpdates);
                }

                $permohonan = Permohonan::create([
                    'user_id' => $user->id,
                    'jenis_izin_id' => (int) $this->jenis_izin_id,
                    'no_registrasi' => $noRegistrasi,
                    'slug' => $slug,
                    'nama_usaha' => $this->nama_usaha,
                    'alamat_usaha' => $this->alamat_usaha,
                    'latitude_usaha' => (float) $this->latitude_izin,
                    'longitude_usaha' => (float) $this->longitude_izin,
                    'lokasi_izin' => $this->lokasi_izin,
                    'latitude_izin' => (float) $this->latitude_izin,
                    'longitude_izin' => (float) $this->longitude_izin,
                    'status' => 'Diajukan',
                    'catatan_lokasi' => $this->catatan ?: null,
                    'data_input' => $dataInputSnapshot,
                    'tanggal_pengajuan' => now(),
                ]);

                // Save uploaded requirement documents
                $allowedSyaratIds = $jenisIzin->syaratDokumen->modelKeys();

                foreach ($this->uploadedFiles as $syaratId => $file) {
                    if ($file && in_array((int) $syaratId, $allowedSyaratIds, true)) {
                        $originalName = Str::limit(
                            preg_replace('/[\x00-\x1F\x7F]/u', '', basename(str_replace('\\', '/', $file->getClientOriginalName()))) ?: 'dokumen',
                            240,
                            ''
                        );
                        $filePath = $file->store('dokumen_permohonan/'.$permohonan->id, 'local');
                        $storedFiles[] = $filePath;

                        DokumenPermohonan::create([
                            'permohonan_id' => $permohonan->id,
                            'syarat_dokumen_id' => (int) $syaratId,
                            'nama_file' => $originalName,
                            'file_path' => $filePath,
                            'status' => 'Menunggu Verifikasi',
                        ]);
                    }
                }

                // Create initial audit trail history
                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Diajukan',
                    'catatan' => 'Permohonan izin baru diajukan oleh pemohon dan menunggu verifikasi administrasi.',
                    'created_at' => now(),
                ]);

                return $permohonan;
            });
        } catch (\Throwable $e) {
            foreach ($storedFiles as $filePath) {
                Storage::disk('local')->delete($filePath);
            }
            throw $e;
        }

        session()->flash('success', "Permohonan izin '{$this->nama_usaha}' berhasil diajukan dengan Nomor Registrasi: {$permohonan->no_registrasi}.");

        $this->redirectRoute('permohonan.index');
    }

    public function render()
    {
        $jenisIzins = JenisIzin::where('is_active', true)
            ->with(['sektor', 'opd'])
            ->withCount('syaratDokumen')
            ->orderBy('nama')
            ->get();

        $selectedJenisIzin = $this->selectedJenisIzin;

        return view('livewire.permohonan.permohonan-create', [
            'jenisIzins' => $jenisIzins,
            'selectedJenisIzin' => $selectedJenisIzin,
        ]);
    }
}
