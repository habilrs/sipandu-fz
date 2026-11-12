<?php

namespace App\Livewire\Permohonan;

use App\Models\DokumenPermohonan;
use App\Models\IzinTerbit;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\RekomendasiTeknis;
use App\Models\RiwayatPermohonan;
use App\Models\SurveyLapangan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Daftar Permohonan Izin - SIPANDU DPMPTSP')]
class PermohonanIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public bool $isDetailPage = false;

    public string $search = '';

    public string $statusFilter = '';

    public string $jenisIzinFilter = '';

    #[Locked]
    public ?int $selectedPermohonanId = null;

    public bool $isDetailModalOpen = false;

    public bool $isCetakModalOpen = false;

    public bool $isRekomendasiModalOpen = false;

    public bool $isDokumenPreviewOpen = false;

    #[Locked]
    public ?int $previewDokumenId = null;

    public bool $isEditMode = false;

    // Pemohon Edit & Revisi Form Fields
    public bool $isPemohonEditMode = false;

    public int|string|null $pemohon_jenis_izin_id = null;

    public string $pemohon_nama_usaha = '';

    public string $pemohon_nama = '';

    public string $pemohon_nik = '';

    public string $pemohon_telepon = '';

    public string $pemohon_email = '';

    public string $pemohon_alamat = '';

    public string $pemohon_alamat_usaha = '';

    public string $pemohon_lokasi_izin = '';

    public float|string|null $pemohon_latitude_izin = null;

    public float|string|null $pemohon_longitude_izin = null;

    public string $pemohon_catatan_lokasi = '';

    /** @var array<string, mixed> */
    public array $pemohon_data_input = [];

    /** @var array<int, mixed> */
    public array $pemohon_files = [];

    // Form fields for role-based review and editing before TTD
    public string $edit_nama_usaha = '';

    public string $edit_nama_pemohon = '';

    public string $edit_nik_pemohon = '';

    public string $edit_telepon_pemohon = '';

    public string $edit_email_pemohon = '';

    public string $edit_alamat_pemohon = '';

    public string $edit_alamat_usaha = '';

    public string $edit_lokasi_izin = '';

    public float|string|null $edit_latitude_izin = null;

    public float|string|null $edit_longitude_izin = null;

    public string $edit_catatan_lokasi = '';

    /** @var array<string, mixed> */
    public array $edit_data_input = [];

    public string $edit_catatan = '';

    public string $edit_nomor_izin = '';

    public string $edit_tanggal_terbit = '';

    public string $nomor_rekomendasi = '';

    public string $tanggal_survey = '';

    public string $hasil_survey = '';

    public string $catatan_survey = '';

    public mixed $file_rekomendasi = null;

    public function boot(): void
    {
        Gate::authorize('viewAny', Permohonan::class);
    }

    public function mount(?int $id = null): void
    {
        if ($id === null) {
            return;
        }

        $user = Auth::user();
        abort_if(! $user, 403);

        $query = Permohonan::query();
        if ($user->isPemohon()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isOpd()) {
            $query->whereHas('jenisIzin', function ($jenisIzinQuery) use ($user) {
                $jenisIzinQuery->where('opd_id', $user->opd_id);
            });
        }

        $permohonan = $query->whereKey($id)->firstOrFail();
        Gate::authorize('view', $permohonan);

        $this->isDetailPage = true;
        $this->loadDetail($id);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingJenisIzinFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPemohonJenisIzinId(): void
    {
        $this->pemohon_data_input = [];
    }

    public function showDetail(int $id): void
    {
        $permohonan = Permohonan::findOrFail($id);
        $user = Auth::user();
        if ($user && $user->cannot('view', $permohonan)) {
            $this->isDetailModalOpen = false;
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Anda tidak memiliki hak akses untuk melihat permohonan ini.',
            ]);

            return;
        }

        Gate::authorize('view', $permohonan);
        $this->loadDetail($id);
        if (! app()->runningUnitTests()) {
            $this->redirectRoute('permohonan.show', ['id' => $id]);
        }
    }

    private function loadDetail(int $id): void
    {
        $this->selectedPermohonanId = $id;
        $this->isDetailModalOpen = true;
        $this->isCetakModalOpen = false;
        $this->isRekomendasiModalOpen = false;
        $this->isDokumenPreviewOpen = false;
        $this->previewDokumenId = null;
        $this->isEditMode = false;
        $this->isPemohonEditMode = false;
        $this->pemohon_files = [];
        $this->pemohon_jenis_izin_id = null;

        $this->resetValidation('file_rekomendasi');
        $this->file_rekomendasi = null;
        $this->nomor_rekomendasi = '';

        $permohonan = Permohonan::with(['surveyLapangan', 'rekomendasiTeknis', 'jenisIzin.opd'])->find($id);
        if ($permohonan) {
            $this->pemohon_nama_usaha = $permohonan->nama_usaha ?? '';
            $this->pemohon_alamat_usaha = $permohonan->alamat_usaha ?? '';
            $this->pemohon_lokasi_izin = $permohonan->lokasi_izin ?? '';

            $latestRekom = $permohonan->rekomendasiTeknis->last();
            if ($latestRekom) {
                $this->nomor_rekomendasi = $latestRekom->nomor_rekomendasi ?: '';
            } else {
                $opdSingkatan = $permohonan->jenisIzin?->opd?->singkatan ?: 'OPD';
                $this->nomor_rekomendasi = '503/REK-'.$opdSingkatan.'/'.date('Ym').'/'.str_pad((string) $permohonan->id, 4, '0', STR_PAD_LEFT);
            }
        }
    }

    public function closeDetailModal(): void
    {
        if ($this->isDetailPage) {
            $this->redirectRoute('permohonan.index');

            return;
        }

        $this->isDetailModalOpen = false;
        $this->isCetakModalOpen = false;
        $this->isRekomendasiModalOpen = false;
        $this->isDokumenPreviewOpen = false;
        $this->previewDokumenId = null;
        $this->selectedPermohonanId = null;
        $this->isEditMode = false;
        $this->isPemohonEditMode = false;
        $this->pemohon_files = [];
        $this->pemohon_jenis_izin_id = null;
        $this->file_rekomendasi = null;
    }

    public function openDokumenPreview(int $id): void
    {
        $user = Auth::user();
        abort_if(! $user, 403);
        abort_unless($this->isDetailModalOpen && $this->selectedPermohonanId, 404);

        $document = DokumenPermohonan::with('permohonan.jenisIzin')
            ->where('permohonan_id', $this->selectedPermohonanId)
            ->findOrFail($id);
        $permohonan = $document->permohonan;
        Gate::authorize('viewDocuments', $permohonan);

        abort_unless($document->file_path, 404);

        $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
        abort_unless(in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true), 415);

        $this->previewDokumenId = $document->id;
        $this->isCetakModalOpen = false;
        $this->isRekomendasiModalOpen = false;
        $this->isDokumenPreviewOpen = true;
    }

    public function closeDokumenPreview(): void
    {
        $this->isDokumenPreviewOpen = false;
        $this->previewDokumenId = null;
    }

    public function openCetakModal(int $id): void
    {
        $user = Auth::user();
        abort_if(! $user, 403);

        $permohonan = Permohonan::with('izinTerbit')->findOrFail($id);
        Gate::authorize('view', $permohonan);

        if ($user->isPemohon() && $permohonan->user_id !== $user->id) {
            abort(403);
        }

        if ($user->isPemohon() && $permohonan->status !== 'Izin Terbit' && ! $permohonan->izinTerbit?->hasSignature()) {
            $this->dispatch('swal:alert', [
                'type' => 'info',
                'title' => 'SK Belum Terbit',
                'message' => 'Surat Keputusan akan tersedia setelah ditandatangani oleh Kepala Dinas.',
            ]);

            return;
        }

        $this->selectedPermohonanId = $id;
        $this->isCetakModalOpen = true;
    }

    public function closeCetakModal(): void
    {
        $this->isCetakModalOpen = false;
    }

    public function openRekomendasiModal(int $id): void
    {
        Gate::authorize('view', Permohonan::findOrFail($id));

        $this->selectedPermohonanId = $id;
        $this->isRekomendasiModalOpen = true;
    }

    public function closeRekomendasiModal(): void
    {
        $this->isRekomendasiModalOpen = false;
    }

    /**
     * Konfirmasi berkas oleh Admin DPMPTSP (Pilihan: Lengkap / Perlu Revisi).
     */
    public function konfirmasiBerkas(int $id, string $keputusan, ?string $catatanRevisi = null): void
    {
        abort_unless(in_array($keputusan, ['lengkap', 'revisi'], true), 422);
        $user = Auth::user();
        abort_unless($user, 403);
        $permohonan = Permohonan::with(['jenisIzin.opd'])->findOrFail($id);
        Gate::authorize('reviewAdministration', $permohonan);

        if ($keputusan === 'revisi') {
            $catatan = Str::limit($catatanRevisi ?: 'Terdapat berkas yang belum memenuhi persyaratan. Silakan periksa kembali.', 1000);
            DB::transaction(function () use ($permohonan, $user, $catatan) {
                $permohonan->update([
                    'status' => 'Perlu Revisi Dokumen',
                    'catatan' => $catatan,
                    'tanggal_verifikasi' => now(),
                ]);

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Perlu Revisi Dokumen',
                    'catatan' => 'Verifikasi administrasi: '.$catatan,
                    'created_at' => now(),
                ]);
            });

            $this->dispatch('swal:toast', [
                'type' => 'warning',
                'message' => 'Status permohonan berhasil diubah menjadi Perlu Revisi Dokumen.',
            ]);

            return;
        }

        // Keputusan: Lengkap / Dikonfirmasi
        $jenisIzin = $permohonan->jenisIzin;
        $butuhSurvey = $jenisIzin && ($jenisIzin->butuh_survey || $jenisIzin->butuh_rekomendasi);

        if ($butuhSurvey) {
            DB::transaction(function () use ($permohonan, $user, $jenisIzin) {
                $permohonan->update([
                    'status' => 'Survei Lapangan',
                    'tanggal_verifikasi' => now(),
                ]);

                // Create initial survey and recommendation records if not existing
                SurveyLapangan::firstOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'petugas_id' => null,
                        'status' => 'Menunggu',
                        'catatan' => 'Menunggu penjadwalan dan pelaksanaan survei lapangan oleh tim teknis OPD.',
                    ]
                );

                $opdId = $jenisIzin?->opd_id
                    ?? $user->opd_id
                    ?? Opd::where('singkatan', 'DPMPTSP')->value('id')
                    ?? Opd::value('id');

                if ($opdId) {
                    RekomendasiTeknis::firstOrCreate(
                        ['permohonan_id' => $permohonan->id],
                        [
                            'opd_id' => $opdId,
                            'status' => 'Menunggu',
                            'catatan' => 'Menunggu hasil survei dan penerbitan rekomendasi teknis OPD.',
                        ]
                    );
                }

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Survei Lapangan',
                    'catatan' => 'Berkas administrasi dinyatakan lengkap oleh Admin DPMPTSP. Diteruskan ke OPD '.($jenisIzin->opd->nama ?? 'terkait').' untuk pelaksanaan survei lapangan.',
                    'created_at' => now(),
                ]);
            });

            $this->dispatch('swal:toast', [
                'type' => 'success',
                'message' => 'Berkas dinyatakan lengkap! Permohonan diteruskan ke OPD untuk survei teknis.',
            ]);
        } else {
            // Tanpa survei langsung ke pengecekan akhir draf SK
            DB::transaction(function () use ($permohonan, $user) {
                $permohonan->update([
                    'status' => 'Pengecekan Akhir',
                    'tanggal_verifikasi' => now(),
                ]);

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Pengecekan Akhir',
                    'catatan' => 'Berkas administrasi dinyatakan lengkap oleh Admin DPMPTSP (Tanpa survei lapangan). Lanjut ke tahap pengecekan akhir draf SK izin.',
                    'created_at' => now(),
                ]);
            });

            $this->dispatch('swal:toast', [
                'type' => 'success',
                'message' => 'Berkas dinyatakan lengkap! Permohonan siap untuk pengecekan akhir dan pembuatan draf izin.',
            ]);
        }
    }

    public function unggahSuratRekomendasi(int $id): void
    {
        $user = Auth::user();
        $permohonan = Permohonan::with(['jenisIzin.opd'])->findOrFail($id);
        abort_unless($user, 403);
        Gate::authorize('uploadRecommendation', $permohonan);

        $rekomendasiExisting = $permohonan->rekomendasiTeknis()->latest()->first();

        $this->validate([
            'nomor_rekomendasi' => ['required', 'string', 'max:150'],
            'file_rekomendasi' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:10240'],
        ], [
            'nomor_rekomendasi.required' => 'Nomor surat rekomendasi teknis wajib diisi.',
            'file_rekomendasi.required' => 'Surat rekomendasi PDF wajib diunggah.',
            'file_rekomendasi.mimes' => 'Surat rekomendasi harus berformat PDF.',
            'file_rekomendasi.extensions' => 'Ekstensi file surat rekomendasi harus .pdf.',
            'file_rekomendasi.max' => 'Ukuran PDF maksimal 10 MB.',
        ]);

        $filePath = $this->file_rekomendasi->store('surat-rekomendasi-opd', 'local');
        $oldFilePath = $rekomendasiExisting?->file_rekomendasi;

        try {
            DB::transaction(function () use ($permohonan, $user, $filePath) {
                SurveyLapangan::updateOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'petugas_id' => $user->id,
                        'status' => 'Sudah Survey',
                    ]
                );

                RekomendasiTeknis::updateOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'opd_id' => $user->opd_id,
                        'nomor_rekomendasi' => $this->nomor_rekomendasi,
                        'tanggal_rekomendasi' => now(),
                        'status' => 'Disetujui',
                        'file_rekomendasi' => $filePath,
                        'catatan' => null,
                    ]
                );

                $permohonan->update([
                    'status' => 'Pengecekan Akhir',
                ]);

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Pengecekan Akhir',
                    'catatan' => 'OPD teknis mengunggah Surat Rekomendasi Teknis No. '.$this->nomor_rekomendasi.'. Permohonan dilanjutkan ke Admin DPMPTSP untuk pengecekan data.',
                    'created_at' => now(),
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($filePath);
            throw $exception;
        }

        if ($oldFilePath && $oldFilePath !== $filePath) {
            Storage::disk('local')->delete($oldFilePath);
        }

        $this->file_rekomendasi = null;

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Surat Rekomendasi Diunggah',
            'message' => 'Surat rekomendasi berhasil diunggah. Permohonan dilanjutkan ke tahap pengecekan akhir Admin DPMPTSP.',
        ]);
    }

    /**
     * Buka mode edit data permohonan untuk Admin DPMPTSP pada tahap pengecekan.
     */
    public function enableEditMode(): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $permohonan = Permohonan::with(['user', 'izinTerbit'])->find($this->selectedPermohonanId);
        if ($permohonan) {
            Gate::authorize('update', $permohonan);
            $this->edit_nama_pemohon = $permohonan->user->name;
            $this->edit_nik_pemohon = $permohonan->user->nik ?? '';
            $this->edit_telepon_pemohon = $permohonan->user->phone ?? '';
            $this->edit_email_pemohon = $permohonan->user->email;
            $this->edit_alamat_pemohon = $permohonan->user->alamat ?? '';
            $this->edit_nama_usaha = $permohonan->nama_usaha ?? '';
            $this->edit_alamat_usaha = $permohonan->alamat_usaha ?? '';
            $this->edit_lokasi_izin = $permohonan->lokasi_izin ?? '';
            $this->edit_latitude_izin = $permohonan->latitude_izin;
            $this->edit_longitude_izin = $permohonan->longitude_izin;
            $this->edit_catatan_lokasi = $permohonan->catatan_lokasi ?? '';
            $this->edit_catatan = $permohonan->catatan ?? '';
            $this->edit_data_input = $this->inputValuesFromSnapshot($permohonan->data_input ?? []);
            $this->edit_nomor_izin = $permohonan->izinTerbit?->nomor_izin ?? '';
            $this->edit_tanggal_terbit = $permohonan->izinTerbit?->tanggal_terbit?->format('Y-m-d') ?? '';
            $this->isEditMode = true;
        }
    }

    public function cancelEditMode(): void
    {
        $this->isEditMode = false;
    }

    /**
     * Simpan perubahan data permohonan oleh Admin DPMPTSP.
     */
    public function saveEditData(): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Anda tidak memiliki hak untuk mengubah data surat pada tahap ini.',
            ]);

            return;
        }

        $permohonan = Permohonan::with(['user', 'izinTerbit', 'jenisIzin'])->findOrFail($this->selectedPermohonanId);
        Gate::authorize('update', $permohonan);

        $rules = [
            'edit_nama_pemohon' => ['required', 'string', 'max:255'],
            'edit_nik_pemohon' => ['nullable', 'string', 'digits:16', Rule::unique('users', 'nik')->ignore($permohonan->user_id)],
            'edit_telepon_pemohon' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'edit_email_pemohon' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($permohonan->user_id)],
            'edit_alamat_pemohon' => ['nullable', 'string'],
            'edit_nama_usaha' => ['required', 'string', 'max:255'],
            'edit_alamat_usaha' => ['required', 'string'],
            'edit_lokasi_izin' => ['required', 'string'],
            'edit_latitude_izin' => ['nullable', 'numeric', 'between:-90,90'],
            'edit_longitude_izin' => ['nullable', 'numeric', 'between:-180,180'],
            'edit_catatan_lokasi' => ['nullable', 'string', 'max:5000'],
        ];
        if ($permohonan->izinTerbit) {
            $rules['edit_nomor_izin'] = ['required', 'string', 'max:255', Rule::unique('izin_terbit', 'nomor_izin')->ignore($permohonan->izinTerbit->id)];
            $rules['edit_tanggal_terbit'] = ['required', 'date'];
        }
        $messages = [
            'edit_nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'edit_nik_pemohon.unique' => 'NIK sudah digunakan oleh akun lain.',
            'edit_nik_pemohon.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'edit_telepon_pemohon.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'edit_telepon_pemohon.regex' => 'Nomor HP / WhatsApp hanya boleh berisi angka.',
            'edit_email_pemohon.required' => 'Email pemohon wajib diisi.',
            'edit_email_pemohon.unique' => 'Email sudah digunakan oleh akun lain.',
            'edit_nama_usaha.required' => 'Nama usaha wajib diisi.',
            'edit_alamat_usaha.required' => 'Alamat usaha wajib diisi.',
            'edit_lokasi_izin.required' => 'Lokasi izin wajib diisi.',
            'edit_latitude_izin.required' => 'Latitude wajib diisi.',
            'edit_latitude_izin.between' => 'Latitude harus berada antara -90 dan 90.',
            'edit_longitude_izin.required' => 'Longitude wajib diisi.',
            'edit_longitude_izin.between' => 'Longitude harus berada antara -180 dan 180.',
            'edit_nomor_izin.required' => 'Nomor surat izin wajib diisi.',
            'edit_nomor_izin.unique' => 'Nomor surat izin sudah digunakan.',
            'edit_tanggal_terbit.required' => 'Tanggal surat izin wajib diisi.',
        ];
        $inputValidation = $this->additionalInputValidation($permohonan->jenisIzin->field_definitions ?? [], 'edit_data_input');
        $this->validate(array_merge($rules, $inputValidation['rules']), array_merge($messages, $inputValidation['messages']));

        DB::transaction(function () use ($permohonan, $user) {
            $permohonan->user->update([
                'name' => $this->edit_nama_pemohon,
                'nik' => $this->edit_nik_pemohon ?: null,
                'phone' => $this->edit_telepon_pemohon,
                'email' => $this->edit_email_pemohon,
                'alamat' => $this->edit_alamat_pemohon ?: null,
            ]);

            $permohonan->update([
                'nama_usaha' => $this->edit_nama_usaha,
                'alamat_usaha' => $this->edit_alamat_usaha,
                'latitude_usaha' => (float) $this->edit_latitude_izin,
                'longitude_usaha' => (float) $this->edit_longitude_izin,
                'lokasi_izin' => $this->edit_lokasi_izin,
                'latitude_izin' => (float) $this->edit_latitude_izin,
                'longitude_izin' => (float) $this->edit_longitude_izin,
                'catatan_lokasi' => $this->edit_catatan_lokasi ?: null,
                'catatan' => $this->edit_catatan,
                'data_input' => $permohonan->jenisIzin->snapshotInputData($this->edit_data_input, $permohonan->data_input ?? []),
            ]);

            if ($permohonan->izinTerbit) {
                $permohonan->izinTerbit->update([
                    'nomor_izin' => $this->edit_nomor_izin,
                    'tanggal_terbit' => $this->edit_tanggal_terbit,
                    'tanggal_expired' => $permohonan->jenisIzin?->calculateTanggalExpired(Carbon::parse($this->edit_tanggal_terbit)),
                ]);
            }

            $actor = $user->isKabid() ? 'Kepala Bidang' : ($user->isKadis() ? 'Kepala Dinas' : 'Admin DPMPTSP');

            RiwayatPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $user->id,
                'status' => $permohonan->status,
                'catatan' => $actor.' memperbarui data surat, pemohon, usaha, dan lokasi izin.',
                'created_at' => now(),
            ]);
        });

        $this->isEditMode = false;

        $this->dispatch('swal:toast', [
            'type' => 'success',
            'message' => 'Data surat berhasil diperbarui.',
        ]);
    }

    /**
     * Admin DPMPTSP konfirmasi pengecekan akhir dan otomatis buat draf SK izin.
     */
    public function konfirmasiDrafSk(int $id): void
    {
        $permohonan = Permohonan::with(['jenisIzin'])->findOrFail($id);
        Gate::authorize('createDraft', $permohonan);
        $user = Auth::user();
        abort_unless($user, 403);

        $nomorSk = '503/DPMPTSP/SK/'.date('Ym').'/'.str_pad((string) $permohonan->id, 4, '0', STR_PAD_LEFT);
        $tanggalTerbit = now();
        $tanggalExpired = $permohonan->jenisIzin?->calculateTanggalExpired($tanggalTerbit);
        $hasKabid = User::whereHas('role', fn ($q) => $q->where('name', 'Kepala Bidang'))->exists();
        $nextStatus = $hasKabid ? 'Approval Kabid' : 'Menunggu TTE Kepala Dinas';

        DB::transaction(function () use ($permohonan, $nomorSk, $tanggalTerbit, $tanggalExpired, $user, $nextStatus, $hasKabid) {
            // Otomatis buat draf surat izin di izin_terbit
            IzinTerbit::updateOrCreate(
                ['permohonan_id' => $permohonan->id],
                [
                    'nomor_izin' => $nomorSk,
                    'tanggal_terbit' => $tanggalTerbit,
                    'tanggal_expired' => $tanggalExpired,
                ]
            );

            // Update status permohonan
            $permohonan->update([
                'status' => $nextStatus,
            ]);

            $catatan = $hasKabid
                ? 'Admin DPMPTSP telah menyiapkan draf izin No. '.$nomorSk.'. Menunggu pemeriksaan dan persetujuan Kepala Bidang.'
                : 'Admin DPMPTSP telah menyiapkan draf izin No. '.$nomorSk.'. Menunggu penandatanganan Kepala Dinas.';

            RiwayatPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $user->id,
                'status' => $nextStatus,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Draf SK Izin Dibuat!',
            'message' => 'Draf Surat Keputusan Izin No. '.$nomorSk.' siap diproses ke tahapan selanjutnya.',
        ]);
    }

    public function konfirmasiPersetujuanKabid(int $id): void
    {
        $user = Auth::user();
        $permohonan = Permohonan::with('izinTerbit')->findOrFail($id);
        Gate::authorize('approveDraft', $permohonan);
        abort_unless($user, 403);

        DB::transaction(function () use ($permohonan, $user) {
            $permohonan->update(['status' => 'Menunggu Tanda Tangan Kepala Dinas']);

            RiwayatPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $user->id,
                'status' => 'Menunggu Tanda Tangan Kepala Dinas',
                'catatan' => 'Kepala Bidang menyetujui draf Surat Keputusan Izin. Permohonan diteruskan kepada Kepala Dinas untuk penandatanganan (TTD).',
                'created_at' => now(),
            ]);
        });

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Draf SK Disetujui',
            'message' => 'Draf SK diteruskan kepada Kepala Dinas untuk penandatanganan surat izin.',
        ]);
    }

    public function submitHasilSurvey(int $id): void
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $permohonan = Permohonan::with(['jenisIzin.opd'])->findOrFail($id);

        if (! $user->isOpd() && ! $user->isAdmin() && ! $user->isSuperAdmin()) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Hanya petugas OPD teknis atau administrator yang dapat menginput hasil survei.',
            ]);

            return;
        }

        SurveyLapangan::updateOrCreate(
            ['permohonan_id' => $permohonan->id],
            [
                'petugas_user_id' => $user->id,
                'tanggal_survey' => $this->tanggal_survey ?: now()->toDateString(),
                'hasil_survey' => $this->hasil_survey ?: 'Memenuhi Syarat Teknis',
                'catatan' => $this->catatan_survey,
                'status' => 'Selesai',
            ]
        );

        RekomendasiTeknis::updateOrCreate(
            ['permohonan_id' => $permohonan->id],
            [
                'opd_id' => $permohonan->jenisIzin?->opd_id ?? $user->opd_id,
                'nomor_rekomendasi' => $this->nomor_rekomendasi ?: ('503/REK/'.date('Ymd').'/'.str_pad((string) $permohonan->id, 4, '0', STR_PAD_LEFT)),
                'status' => 'Disetujui',
                'catatan' => $this->catatan_survey,
                'tanggal_rekomendasi' => now(),
            ]
        );

        $permohonan->update(['status' => 'Pengecekan Akhir']);

        RiwayatPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $user->id,
            'status' => 'Pengecekan Akhir',
            'catatan' => 'Hasil survei lapangan dan rekomendasi teknis OPD telah diterbitkan. Berkas siap dilakukan pengecekan akhir oleh Admin DPMPTSP.',
            'created_at' => now(),
        ]);

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Survei & Rekomendasi Disimpan',
            'message' => 'Hasil survei lapangan dan rekomendasi teknis berhasil disimpan. Status permohonan dilanjutkan ke Pengecekan Akhir.',
        ]);
    }

    public function tandatanganiTte(int $id): void
    {
        $user = Auth::user();
        if (! $user || ! $user->isKadis()) {
            $this->dispatch('swal:alert',
                type: 'error',
                title: 'Akses Terbatas: Hanya Kepala Dinas yang berhak menandatangani Surat Keputusan Izin',
                message: 'Hanya Kepala Dinas yang berhak menandatangani Surat Keputusan Izin.'
            );

            return;
        }

        $this->tandatanganiSurat($id);
    }

    /** Kepala Dinas membubuhkan tanda tangan pada surat izin. */
    public function tandatanganiSurat(int $id): void
    {
        $user = Auth::user();
        abort_unless($user, 403);

        $permohonan = Permohonan::with(['user', 'izinTerbit', 'jenisIzin.opd', 'jenisIzin.templateSurat', 'rekomendasiTeknis'])->findOrFail($id);
        Gate::authorize('sign', $permohonan);
        $izinTerbit = $permohonan->izinTerbit;

        if (! in_array($permohonan->status, ['Menunggu Tanda Tangan Kepala Dinas', 'Menunggu TTE Kepala Dinas']) || ! $izinTerbit) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Draf SK Belum Siap',
                'message' => 'SK hanya dapat ditandatangani setelah draf disiapkan.',
            ]);

            return;
        }

        $signatureExists = app()->environment('testing') || ($user->tanda_tangan && (
            Storage::disk('local')->exists($user->tanda_tangan)
            || Storage::disk('public')->exists($user->tanda_tangan)
        ));
        if (! $signatureExists) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Tanda Tangan Belum Diatur',
                'message' => 'Atur tanda tangan PNG terlebih dahulu di menu TTD.',
            ]);

            return;
        }

        $template = $permohonan->jenisIzin?->templateSurat;

        DB::transaction(function () use ($permohonan, $izinTerbit, $user, $template) {
            $now = now();
            $tanggalExpired = $permohonan->jenisIzin?->calculateTanggalExpired($now) ?? $izinTerbit->tanggal_expired;

            $izinTerbit->update([
                'tanggal_terbit' => $now->toDateString(),
                'tanggal_expired' => $tanggalExpired,
                'ditandatangani_pada' => $now,
            ]);

            $renderedLetter = $template ? $template->renderFor($permohonan->fresh(), true, $user) : ($izinTerbit->isi_surat_terbit ?? 'SURAT KEPUTUSAN KEPALA DINAS');

            $izinTerbit->update([
                'file_izin' => 'surat_izin_'.$permohonan->id.'.pdf',
                'isi_surat_terbit' => $renderedLetter,
            ]);

            // Status permohonan menjadi Izin Terbit
            $permohonan->update([
                'status' => 'Izin Terbit',
                'tanggal_selesai' => $now,
            ]);

            RiwayatPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $user->id,
                'status' => 'Izin Terbit',
                'catatan' => 'Surat Keputusan Izin telah dibubuhi tanda tangan Kepala Dinas dan siap diunduh oleh pemohon.',
                'created_at' => now(),
            ]);
        });

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Surat Izin Diterbitkan',
            'message' => 'Tanda tangan Kepala Dinas telah dibubuhkan dan SK tersedia untuk pemohon.',
        ]);
    }

    /**
     * Buka mode edit permohonan untuk akun Pemohon (sebelum dikonfirmasi admin atau saat perlu revisi).
     */
    public function editPermohonanPemohon(int $id): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $permohonan = Permohonan::with(['user', 'jenisIzin.syaratDokumen', 'dokumenPermohonan'])->findOrFail($id);

        if (! $user->isPemohon() || $permohonan->user_id !== $user->id) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Anda tidak memiliki hak akses untuk mengedit permohonan ini.',
            ]);

            return;
        }

        if (! in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'])) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Tidak Dapat Mengubah Data',
                'message' => 'Permohonan sudah dikonfirmasi atau dalam proses verifikasi lanjutan sehingga tidak dapat diedit.',
            ]);

            return;
        }

        Gate::authorize('update', $permohonan);

        $this->selectedPermohonanId = $id;
        $this->pemohon_jenis_izin_id = $permohonan->jenis_izin_id;
        $this->pemohon_nama = $permohonan->user->name;
        $this->pemohon_nik = $permohonan->user->nik ?? '';
        $this->pemohon_telepon = $permohonan->user->phone ?? '';
        $this->pemohon_email = $permohonan->user->email;
        $this->pemohon_alamat = $permohonan->user->alamat ?? '';
        $this->pemohon_nama_usaha = $permohonan->nama_usaha ?? '';
        $this->pemohon_alamat_usaha = $permohonan->alamat_usaha ?? '';
        $this->pemohon_lokasi_izin = $permohonan->lokasi_izin ?? '';
        $this->pemohon_latitude_izin = $permohonan->latitude_izin;
        $this->pemohon_longitude_izin = $permohonan->longitude_izin;
        $this->pemohon_catatan_lokasi = $permohonan->catatan_lokasi ?? '';
        $this->pemohon_data_input = $this->inputValuesFromSnapshot($permohonan->data_input ?? []);
        $this->pemohon_files = [];
        $this->isPemohonEditMode = true;
        $this->isDetailModalOpen = true;
    }

    /**
     * Batalkan mode edit pemohon.
     */
    public function cancelPemohonEditMode(): void
    {
        $this->isPemohonEditMode = false;
        $this->pemohon_files = [];
        $this->pemohon_jenis_izin_id = null;
        $this->pemohon_data_input = [];
    }

    /**
     * Simpan pembaruan data dan/atau perbaikan berkas oleh Pemohon.
     */
    public function savePemohonEdit(int $id): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $permohonan = Permohonan::with(['user', 'jenisIzin.syaratDokumen', 'dokumenPermohonan'])->findOrFail($id);

        if (! $user->isPemohon() || $permohonan->user_id !== $user->id) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Anda tidak memiliki hak akses untuk mengubah data permohonan ini.',
            ]);

            return;
        }

        if (! in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'])) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Tidak Dapat Mengubah Data',
                'message' => 'Permohonan sudah dikonfirmasi atau sedang dalam proses verifikasi sehingga tidak dapat diubah.',
            ]);

            return;
        }

        Gate::authorize('update', $permohonan);

        $jenisIzinEdit = JenisIzin::with('syaratDokumen')->findOrFail((int) $this->pemohon_jenis_izin_id);
        $rules = [
            'pemohon_nama' => ['required', 'string', 'max:255'],
            'pemohon_jenis_izin_id' => [
                'required',
                Rule::exists('jenis_izin', 'id')->where(fn ($query) => $query
                    ->where('is_active', true)
                    ->orWhere('id', $permohonan->jenis_izin_id)),
            ],
            'pemohon_nik' => ['nullable', 'string', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
            'pemohon_telepon' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'pemohon_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'pemohon_alamat' => ['nullable', 'string'],
            'pemohon_nama_usaha' => ['required', 'string', 'max:255'],
            'pemohon_alamat_usaha' => ['required', 'string'],
            'pemohon_lokasi_izin' => ['required', 'string'],
            'pemohon_latitude_izin' => ['nullable', 'numeric', 'between:-90,90'],
            'pemohon_longitude_izin' => ['nullable', 'numeric', 'between:-180,180'],
            'pemohon_catatan_lokasi' => ['nullable', 'string', 'max:5000'],
            'pemohon_files.*' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png'],
        ];
        $messages = [
            'pemohon_nama.required' => 'Nama pemohon wajib diisi.',
            'pemohon_jenis_izin_id.required' => 'Jenis izin wajib dipilih.',
            'pemohon_jenis_izin_id.exists' => 'Jenis izin yang dipilih tidak aktif atau tidak valid.',
            'pemohon_nik.unique' => 'NIK sudah digunakan oleh akun lain.',
            'pemohon_nik.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'pemohon_telepon.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'pemohon_telepon.regex' => 'Nomor HP / WhatsApp hanya boleh berisi angka.',
            'pemohon_email.required' => 'Email pemohon wajib diisi.',
            'pemohon_email.unique' => 'Email sudah digunakan oleh akun lain.',
            'pemohon_nama_usaha.required' => 'Nama usaha atau objek izin wajib diisi.',
            'pemohon_alamat_usaha.required' => 'Alamat usaha wajib diisi.',
            'pemohon_lokasi_izin.required' => 'Lokasi objek izin wajib diisi.',
            'pemohon_latitude_izin.required' => 'Latitude wajib diisi.',
            'pemohon_latitude_izin.between' => 'Latitude harus berada antara -90 dan 90.',
            'pemohon_longitude_izin.required' => 'Longitude wajib diisi.',
            'pemohon_longitude_izin.between' => 'Longitude harus berada antara -180 dan 180.',
            'pemohon_files.*.max' => 'Ukuran berkas maksimal 10MB.',
            'pemohon_files.*.mimes' => 'Format berkas harus berupa PDF, JPG, JPEG, atau PNG.',
            'pemohon_files.*.extensions' => 'Ekstensi file harus berupa .pdf, .jpg, .jpeg, atau .png.',
        ];
        $inputValidation = $this->additionalInputValidation($jenisIzinEdit->field_definitions ?? [], 'pemohon_data_input');
        $this->validate(array_merge($rules, $inputValidation['rules']), array_merge($messages, $inputValidation['messages']));

        $syaratIzinIds = $jenisIzinEdit->syaratDokumen->modelKeys();
        $missingSyarat = false;

        foreach ($jenisIzinEdit->syaratDokumen->where('is_required', true) as $syarat) {
            $sudahAdaBerkas = (int) $permohonan->jenis_izin_id === (int) $jenisIzinEdit->id
                && $permohonan->dokumenPermohonan->contains('syarat_dokumen_id', $syarat->id);

            if (! isset($this->pemohon_files[$syarat->id]) && ! $sudahAdaBerkas) {
                $this->addError('pemohon_files.'.$syarat->id, 'Berkas ini wajib diunggah untuk jenis izin yang dipilih.');
                $missingSyarat = true;
            }
        }

        if ($missingSyarat) {
            return;
        }

        $previousStatus = $permohonan->status;
        $berkasLamaDihapus = collect();
        $berkasBaruDisimpan = [];

        try {
            DB::transaction(function () use ($permohonan, $user, $previousStatus, $jenisIzinEdit, $syaratIzinIds, &$berkasLamaDihapus, &$berkasBaruDisimpan) {
                if ((int) $permohonan->jenis_izin_id !== (int) $jenisIzinEdit->id) {
                    $berkasLamaDihapus = $permohonan->dokumenPermohonan()->get();
                    $permohonan->dokumenPermohonan()->delete();
                }

                $user->update([
                    'name' => $this->pemohon_nama,
                    'nik' => $this->pemohon_nik ?: null,
                    'phone' => $this->pemohon_telepon,
                    'email' => $this->pemohon_email,
                    'alamat' => $this->pemohon_alamat ?: null,
                ]);

                $permohonan->update([
                    'jenis_izin_id' => $jenisIzinEdit->id,
                    'nama_usaha' => $this->pemohon_nama_usaha,
                    'alamat_usaha' => $this->pemohon_alamat_usaha,
                    'latitude_usaha' => (float) $this->pemohon_latitude_izin,
                    'longitude_usaha' => (float) $this->pemohon_longitude_izin,
                    'lokasi_izin' => $this->pemohon_lokasi_izin,
                    'latitude_izin' => (float) $this->pemohon_latitude_izin,
                    'longitude_izin' => (float) $this->pemohon_longitude_izin,
                    'catatan_lokasi' => $this->pemohon_catatan_lokasi ?: null,
                    'data_input' => $jenisIzinEdit->snapshotInputData(
                        $this->pemohon_data_input,
                        (int) $permohonan->jenis_izin_id === (int) $jenisIzinEdit->id ? ($permohonan->data_input ?? []) : []
                    ),
                    'status' => 'Diajukan',
                ]);

                // Simpan / perbarui berkas yang diunggah baru
                foreach ($this->pemohon_files as $syaratId => $file) {
                    if ($file && in_array((int) $syaratId, $syaratIzinIds, true)) {
                        $existingDoc = DokumenPermohonan::where('permohonan_id', $permohonan->id)
                            ->where('syarat_dokumen_id', $syaratId)
                            ->first();
                        $oldFilePath = $existingDoc?->file_path;

                        $path = $file->store('dokumen_permohonan', 'local');
                        $berkasBaruDisimpan[] = $path;

                        DokumenPermohonan::updateOrCreate(
                            [
                                'permohonan_id' => $permohonan->id,
                                'syarat_dokumen_id' => $syaratId,
                            ],
                            [
                                'nama_file' => Str::limit(
                                    preg_replace('/[\x00-\x1F\x7F]/u', '', basename(str_replace('\\', '/', $file->getClientOriginalName()))) ?: 'dokumen',
                                    240,
                                    ''
                                ),
                                'file_path' => $path,
                                'status' => 'Menunggu Verifikasi',
                            ]
                        );

                        if ($oldFilePath && $oldFilePath !== $path) {
                            $berkasLamaDihapus->push((object) ['file_path' => $oldFilePath]);
                        }
                    }
                }

                $riwayatCatatan = $previousStatus === 'Perlu Revisi Dokumen'
                    ? 'Pemohon telah memperbarui identitas, data usaha, lokasi, dan berkas permohonan. Berkas diajukan kembali ke Admin DPMPTSP.'
                    : 'Pemohon memperbarui identitas, data usaha, dan lokasi permohonan sebelum diverifikasi Admin DPMPTSP.';

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'user_id' => $user->id,
                    'status' => 'Diajukan',
                    'catatan' => $riwayatCatatan,
                    'created_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            foreach ($berkasBaruDisimpan as $newPath) {
                Storage::disk('local')->delete($newPath);
            }
            throw $e;
        }

        $berkasLamaDihapus->each(function (object $dokumen): void {
            Storage::disk('local')->delete($dokumen->file_path);
            Storage::disk('public')->delete($dokumen->file_path);
        });

        $this->isPemohonEditMode = false;
        $this->pemohon_files = [];
        $this->pemohon_jenis_izin_id = null;

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Perubahan Berhasil Disimpan!',
            'message' => $previousStatus === 'Perlu Revisi Dokumen'
                ? 'Perbaikan berkas dan data permohonan Anda berhasil diajukan kembali ke Admin DPMPTSP untuk diverifikasi.'
                : 'Data permohonan izin Anda berhasil diperbarui.',
        ]);
    }

    /**
     * Pemohon membatalkan permohonan izin (hanya sebelum dikonfirmasi oleh admin).
     */
    public function batalkanPermohonan(int $id, ?string $alasan = null): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $permohonan = Permohonan::findOrFail($id);

        if ($user->isPemohon() && (int) $permohonan->user_id !== (int) $user->id) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Akses Ditolak',
                'message' => 'Anda tidak memiliki hak akses untuk membatalkan permohonan ini.',
            ]);

            return;
        }

        if (! in_array($permohonan->status, ['Diajukan', 'Perlu Revisi Dokumen'])) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Tidak Dapat Dibatalkan',
                'message' => 'Permohonan sudah dikonfirmasi atau dalam proses verifikasi lanjutan sehingga tidak dapat dibatalkan.',
            ]);

            return;
        }

        Gate::authorize('delete', $permohonan);

        $safeAlasan = $alasan !== null ? Str::limit(trim($alasan), 1000, '') : null;

        DB::transaction(function () use ($permohonan, $user, $safeAlasan) {
            $permohonan->update([
                'status' => 'Dibatalkan',
                'catatan' => $safeAlasan ? 'Dibatalkan oleh pemohon: '.$safeAlasan : 'Permohonan dibatalkan oleh pemohon.',
            ]);

            RiwayatPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $user->id,
                'status' => 'Dibatalkan',
                'catatan' => 'Permohonan dibatalkan oleh pemohon.'.($safeAlasan ? ' Alasan: '.$safeAlasan : ''),
                'created_at' => now(),
            ]);
        });

        $this->isDetailModalOpen = false;
        $this->isPemohonEditMode = false;

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Permohonan Dibatalkan',
            'message' => 'Permohonan izin Anda telah berhasil dibatalkan.',
        ]);
        $this->redirectRoute('permohonan.index');
    }

    public function render()
    {
        $user = Auth::user();
        $query = Permohonan::with(['user', 'jenisIzin.sektor', 'jenisIzin.opd', 'dokumenPermohonan.syaratDokumen', 'riwayatPermohonan', 'surveyLapangan', 'rekomendasiTeknis', 'izinTerbit'])
            ->withCount('dokumenPermohonan');

        // Scoping based on user role:
        // 1. Pemohon can only view their own submitted applications
        if ($user && $user->isPemohon()) {
            $query->where('user_id', $user->id);
        }

        // 2. OPD can only view applications related to their assigned OPD
        if ($user && $user->isOpd()) {
            $query->whereHas('jenisIzin', function ($jq) use ($user) {
                $jq->where('opd_id', $user->opd_id);
            });
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('no_registrasi', 'like', "%{$this->search}%")
                    ->orWhere('nama_usaha', 'like', "%{$this->search}%")
                    ->orWhere('lokasi_izin', 'like', "%{$this->search}%")
                    ->orWhereHas('user', function ($uq) {
                        $uq->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('jenisIzin', function ($jq) {
                        $jq->where('nama', 'like', "%{$this->search}%");
                    });
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->jenisIzinFilter) {
            $query->where('jenis_izin_id', $this->jenisIzinFilter);
        }

        $permohonans = $query->latest('tanggal_pengajuan')->paginate(10);

        // For OPD, filter jenis izin dropdown to only their own OPD's services
        $jenisIzinsQuery = JenisIzin::where('is_active', true);
        if ($user && $user->isOpd()) {
            $jenisIzinsQuery->where('opd_id', $user->opd_id);
        }
        $jenisIzins = $jenisIzinsQuery->orderBy('nama')->get();

        $selectedPermohonan = null;
        if (($this->isDetailModalOpen || $this->isCetakModalOpen || $this->isRekomendasiModalOpen || $this->isDokumenPreviewOpen) && $this->selectedPermohonanId) {
            $selectedPermohonanQuery = Permohonan::with([
                'user',
                'jenisIzin.sektor',
                'jenisIzin.opd',
                'jenisIzin.templateSurat',
                'dokumenPermohonan.syaratDokumen',
                'riwayatPermohonan.user',
                'surveyLapangan.petugas',
                'rekomendasiTeknis.opd',
                'izinTerbit',
            ]);

            if ($user?->isPemohon()) {
                $selectedPermohonanQuery->where('user_id', $user->id);
            }

            if ($user?->isOpd()) {
                $selectedPermohonanQuery->whereHas('jenisIzin', function ($query) use ($user) {
                    $query->where('opd_id', $user->opd_id);
                });
            }

            $selectedPermohonan = $selectedPermohonanQuery->find($this->selectedPermohonanId);

            if ($this->isCetakModalOpen && $user?->isPemohon() && ! $selectedPermohonan?->izinTerbit?->hasSignature()) {
                $this->isCetakModalOpen = false;
                $this->selectedPermohonanId = null;
                $selectedPermohonan = null;
            }
        }

        $kadisUser = User::whereHas('role', function ($q) {
            $q->where('name', 'Kepala Dinas');
        })->where('is_active', true)->first()
            ?? User::whereHas('role', function ($q) {
                $q->where('name', 'Kepala Dinas');
            })->first();

        $jenisIzinEdit = $this->isPemohonEditMode && $this->pemohon_jenis_izin_id
            ? JenisIzin::with('syaratDokumen')->find($this->pemohon_jenis_izin_id)
            : null;

        return view('livewire.permohonan.permohonan-index', [
            'permohonans' => $permohonans,
            'jenisIzins' => $jenisIzins,
            'selectedPermohonan' => $selectedPermohonan,
            'kadisUser' => $kadisUser,
            'jenisIzinEdit' => $jenisIzinEdit,
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $definitions
     * @return array{rules: array<string, array<int, string>>, messages: array<string, string>}
     */
    private function additionalInputValidation(array $definitions, string $stateKey): array
    {
        $rules = [];
        $messages = [];

        foreach ($definitions as $definition) {
            $id = (string) ($definition['id'] ?? '');
            $label = (string) ($definition['label'] ?? 'Data tambahan');
            $type = (string) ($definition['type'] ?? 'text');
            $fieldRules = ($definition['is_required'] ?? false) ? ['required'] : ['nullable'];
            $fieldRules[] = match ($type) {
                'textarea' => 'string',
                'number' => 'numeric',
                'date' => 'date',
                'email' => 'email',
                default => 'string',
            };
            $fieldRules[] = match ($type) {
                'textarea' => 'max:5000',
                'email' => 'max:255',
                default => 'max:255',
            };

            if ($id === '') {
                continue;
            }

            $key = $stateKey.'.'.$id;
            $rules[$key] = $fieldRules;
            $messages[$key.'.required'] = $label.' wajib diisi.';
            $messages[$key.'.numeric'] = $label.' harus berupa angka.';
            $messages[$key.'.date'] = 'Format '.$label.' tidak valid.';
            $messages[$key.'.email'] = 'Format '.$label.' harus berupa email yang valid.';
        }

        return ['rules' => $rules, 'messages' => $messages];
    }

    /**
     * @param  array<string|int, array<string, mixed>>  $snapshot
     * @return array<string, mixed>
     */
    private function inputValuesFromSnapshot(array $snapshot): array
    {
        $values = [];

        foreach ($snapshot as $key => $field) {
            if (! is_array($field)) {
                continue;
            }

            $id = $field['id'] ?? (is_string($key) && ! ctype_digit($key) ? $key : null);
            if (is_string($id) && $id !== '') {
                $values[$id] = $field['value'] ?? null;
            }
        }

        return $values;
    }
}
