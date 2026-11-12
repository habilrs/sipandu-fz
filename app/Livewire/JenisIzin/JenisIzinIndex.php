<?php

namespace App\Livewire\JenisIzin;

use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use App\Models\TemplateSurat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Manajemen Jenis Izin - SIPANDU')]
class JenisIzinIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public bool $isFormPage = false;

    public bool $isModalOpen = false;

    public ?string $masa_berlaku = null;

    public ?string $estimasi_waktu = null;

    /**
     * Authorize component access.
     */
    public function mount(?int $id = null): void
    {
        Gate::authorize('manage-jenis-izin');

        $this->isFormPage = request()->routeIs('jenis-izin.create', 'jenis-izin.edit');

        if (request()->routeIs('jenis-izin.create')) {
            $this->resetForm();
            $this->syaratList = [[
                'id' => null,
                'nama' => '',
                'keterangan' => '',
                'is_required' => true,
            ]];
        } elseif ($id !== null) {
            $this->loadJenisIzinForEditing($id);
        }
    }

    public function boot(): void
    {
        Gate::authorize('manage-jenis-izin');
    }

    // Filters
    public string $search = '';

    public string $sektorFilter = '';

    public string $opdFilter = '';

    public string $statusFilter = '';

    public bool $isDeleteModalOpen = false;

    public bool $isDetailModalOpen = false;

    #[Locked]
    public ?int $jenisIzinIdBeingEdited = null;

    #[Locked]
    public ?int $jenisIzinIdBeingDeleted = null;

    #[Locked]
    public ?int $jenisIzinIdForDetail = null;

    public string $activeModalTab = 'info';

    // Form fields
    public string $nama = '';

    public string|int|null $sektor_id = '';

    public string|int|null $opd_id = '';

    public string $keterangan = '';

    public string|int $masa_berlaku_jumlah = '';

    public string $masa_berlaku_satuan = 'hari';

    public bool $masaBerlakuTanpaBatas = false;

    public string|int $estimasi_waktu_jumlah = '';

    public string $estimasi_waktu_satuan = 'hari';

    public float|int|string $biaya = 0;

    public bool $butuh_rekomendasi = false;

    public bool $butuh_survey = false;

    public bool $is_active = true;

    /**
     * List of requirement documents for the permit.
     *
     * @var array<int, array{id: int|null, nama: string, keterangan: string|null, is_required: bool}>
     */
    public array $syaratList = [];

    /** @var array<int, array{id: string, label: string, query: string, type: string, is_required: bool}> */
    public array $fieldDefinitions = [];

    /**
     * Reset pagination when search or filters change.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSektorFilter(): void
    {
        $this->resetPage();
    }

    public function updatingOpdFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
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
            'sektor_id' => ['required', 'exists:sektor,id'],
            'opd_id' => [
                Rule::requiredIf((bool) $this->butuh_rekomendasi || (bool) $this->butuh_survey),
                'nullable',
                'exists:opds,id',
            ],
            'keterangan' => ['nullable', 'string'],
            'masa_berlaku_jumlah' => ['nullable', 'integer', 'min:1'],
            'masa_berlaku_satuan' => ['required', Rule::in(['hari', 'bulan', 'tahun'])],
            'masaBerlakuTanpaBatas' => ['boolean'],
            'estimasi_waktu_jumlah' => ['nullable', 'integer', 'min:1'],
            'estimasi_waktu_satuan' => ['required', Rule::in(['hari', 'bulan', 'tahun'])],
            'butuh_rekomendasi' => ['boolean'],
            'butuh_survey' => ['boolean'],
            'is_active' => ['boolean'],
            'syaratList.*.nama' => ['required', 'string', 'max:255'],
            'syaratList.*.keterangan' => ['nullable', 'string', 'max:500'],
            'syaratList.*.is_required' => ['boolean'],
            'fieldDefinitions.*.id' => ['required', 'uuid', 'distinct'],
            'fieldDefinitions.*.label' => ['required', 'string', 'max:255'],
            'fieldDefinitions.*.query' => ['required', 'string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/', 'distinct'],
            'fieldDefinitions.*.type' => ['required', Rule::in(['text', 'textarea', 'number', 'date', 'email'])],
            'fieldDefinitions.*.is_required' => ['boolean'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     */
    protected function messages(): array
    {
        return [
            'nama.required' => 'Nama jenis izin wajib diisi.',
            'nama.max' => 'Nama jenis izin maksimal 255 karakter.',
            'sektor_id.required' => 'Sektor wajib dipilih.',
            'sektor_id.exists' => 'Sektor yang dipilih tidak valid.',
            'opd_id.required' => 'Instansi OPD teknis wajib dipilih jika layanan izin membutuhkan survei lapangan atau rekomendasi.',
            'opd_id.exists' => 'OPD teknis yang dipilih tidak valid.',
            'syaratList.*.nama.required' => 'Nama dokumen syarat wajib diisi.',
            'syaratList.*.nama.max' => 'Nama dokumen syarat maksimal 255 karakter.',
            'syaratList.*.keterangan.max' => 'Petunjuk dokumen syarat maksimal 500 karakter.',
            'fieldDefinitions.*.id.uuid' => 'Identitas input tidak valid. Muat ulang formulir dan coba lagi.',
            'fieldDefinitions.*.label.required' => 'Nama input wajib diisi.',
            'fieldDefinitions.*.query.required' => 'Query surat wajib diisi.',
            'fieldDefinitions.*.query.regex' => 'Query gunakan huruf kecil, angka, dan garis bawah; awali dengan huruf.',
            'fieldDefinitions.*.query.distinct' => 'Query surat tidak boleh sama dengan kolom lain.',
            'fieldDefinitions.*.type.in' => 'Tipe input tidak valid.',
            'masa_berlaku_jumlah.integer' => 'Jumlah masa berlaku harus berupa angka bulat.',
            'masa_berlaku_jumlah.min' => 'Masa berlaku minimal 1.',
            'estimasi_waktu_jumlah.integer' => 'Jumlah estimasi waktu harus berupa angka bulat.',
            'estimasi_waktu_jumlah.min' => 'Estimasi waktu minimal 1.',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->syaratList = [[
            'id' => null,
            'nama' => '',
            'keterangan' => '',
            'is_required' => true,
        ]];
        $this->isModalOpen = true;
    }

    public function edit(int $id): void
    {
        $this->loadJenisIzinForEditing($id);
        $this->isModalOpen = true;
    }

    private function loadJenisIzinForEditing(int $id): void
    {
        $this->resetValidation();
        $izin = JenisIzin::with('syaratDokumen')->findOrFail($id);

        $this->jenisIzinIdBeingEdited = $izin->id;
        $this->nama = $izin->nama;
        $this->sektor_id = $izin->sektor_id;
        $this->opd_id = $izin->opd_id ?? '';
        $this->keterangan = $izin->keterangan ?? '';
        $this->masa_berlaku = $izin->masa_berlaku ?? '';
        $this->masa_berlaku_jumlah = $izin->masa_berlaku_jumlah ?? '';
        $this->masa_berlaku_satuan = $izin->masa_berlaku_satuan ?? 'hari';
        $this->masaBerlakuTanpaBatas = str_contains(mb_strtolower($izin->masa_berlaku ?? ''), 'selamanya');
        $this->estimasi_waktu = $izin->estimasi_waktu ?? '';
        $this->estimasi_waktu_jumlah = $izin->estimasi_waktu_jumlah ?? '';
        $this->estimasi_waktu_satuan = $izin->estimasi_waktu_satuan ?? 'hari';
        $this->biaya = (float) $izin->biaya;
        $this->butuh_rekomendasi = (bool) $izin->butuh_rekomendasi;
        $this->butuh_survey = (bool) $izin->butuh_survey;
        $this->is_active = (bool) $izin->is_active;

        $this->syaratList = $izin->syaratDokumen->map(function ($syarat) {
            return [
                'id' => $syarat->id,
                'nama' => $syarat->nama,
                'keterangan' => $syarat->keterangan ?? '',
                'is_required' => (bool) $syarat->is_required,
            ];
        })->values()->toArray();

        $this->fieldDefinitions = collect($izin->field_definitions ?? [])
            ->map(fn (array $field): array => [
                'id' => $field['id'] ?? (string) Str::uuid(),
                'label' => $field['label'] ?? '',
                'query' => $field['query'] ?? '',
                'type' => $field['type'] ?? 'text',
                'is_required' => (bool) ($field['is_required'] ?? true),
            ])
            ->values()
            ->all();

        if (empty($this->syaratList)) {
            $this->syaratList = [
                [
                    'id' => null,
                    'nama' => '',
                    'keterangan' => '',
                    'is_required' => true,
                ],
            ];
        }

        $this->activeModalTab = 'info';
    }

    /**
     * Add a new syarat dokumen row to the list.
     */
    public function addSyarat(string $nama = '', string $keterangan = '', bool $isRequired = true): void
    {
        $this->syaratList[] = [
            'id' => null,
            'nama' => $nama,
            'keterangan' => $keterangan,
            'is_required' => $isRequired,
        ];
    }

    public function addFieldDefinition(): void
    {
        $this->fieldDefinitions[] = [
            'id' => (string) Str::uuid(),
            'label' => '',
            'query' => '',
            'type' => 'text',
            'is_required' => true,
        ];
    }

    public function removeFieldDefinition(int $index): void
    {
        unset($this->fieldDefinitions[$index]);
        $this->fieldDefinitions = array_values($this->fieldDefinitions);
        $this->resetValidation('fieldDefinitions');
    }

    /**
     * Remove a syarat dokumen row from the list.
     */
    public function removeSyarat(int $index): void
    {
        if (isset($this->syaratList[$index])) {
            unset($this->syaratList[$index]);
            $this->syaratList = array_values($this->syaratList);
        }
    }

    /**
     * Move a syarat row up in order.
     */
    public function moveSyaratUp(int $index): void
    {
        if ($index > 0 && isset($this->syaratList[$index])) {
            $prev = $this->syaratList[$index - 1];
            $this->syaratList[$index - 1] = $this->syaratList[$index];
            $this->syaratList[$index] = $prev;
            $this->syaratList = array_values($this->syaratList);
        }
    }

    /**
     * Move a syarat row down in order.
     */
    public function moveSyaratDown(int $index): void
    {
        if ($index < count($this->syaratList) - 1 && isset($this->syaratList[$index])) {
            $next = $this->syaratList[$index + 1];
            $this->syaratList[$index + 1] = $this->syaratList[$index];
            $this->syaratList[$index] = $next;
            $this->syaratList = array_values($this->syaratList);
        }
    }

    /**
     * Open detail modal to preview syarat documents.
     */
    public function showDetail(int $id): void
    {
        $this->jenisIzinIdForDetail = $id;
        $this->isDetailModalOpen = true;
    }

    /**
     * Close detail modal.
     */
    public function closeDetailModal(): void
    {
        $this->isDetailModalOpen = false;
        $this->jenisIzinIdForDetail = null;
    }

    /**
     * Save (create or update) Jenis Izin along with its Syarat Dokumen.
     */
    public function save(): void
    {
        $jenisIzin = $this->jenisIzinIdBeingEdited
            ? JenisIzin::findOrFail($this->jenisIzinIdBeingEdited)
            : null;
        Gate::authorize($jenisIzin ? 'update' : 'create', $jenisIzin ?? JenisIzin::class);

        // Filter out completely blank/untouched rows
        $this->syaratList = array_values(array_filter($this->syaratList, function ($item) {
            $hasName = isset($item['nama']) && trim((string) $item['nama']) !== '';
            $hasKet = isset($item['keterangan']) && trim((string) $item['keterangan']) !== '';
            $hasId = ! empty($item['id']);

            return $hasName || $hasKet || $hasId;
        }));

        $this->fieldDefinitions = array_values(array_filter($this->fieldDefinitions, function (array $field): bool {
            return trim((string) ($field['label'] ?? '')) !== '' || trim((string) ($field['query'] ?? '')) !== '';
        }));

        try {
            $this->validate();
        } catch (ValidationException $e) {
            if (collect($e->validator->errors()->keys())->contains(fn ($key) => str_starts_with($key, 'syaratList'))) {
                $this->activeModalTab = 'syarat';
            }
            if (collect($e->validator->errors()->keys())->contains(fn ($key) => str_starts_with($key, 'fieldDefinitions'))) {
                $this->activeModalTab = 'input';
            }
            throw $e;
        }

        $reservedQueries = array_merge(array_keys(TemplateSurat::QUERIES), [
            'ttd', 'ttd_kadis', 'ttd_kepala_dinas', 'tanda_tangan', 'tanda_tangan_kadis', 'foto_pemohon',
        ]);

        foreach ($this->fieldDefinitions as $index => $field) {
            if (in_array($field['query'], $reservedQueries, true)) {
                $this->activeModalTab = 'input';
                throw ValidationException::withMessages([
                    "fieldDefinitions.{$index}.query" => 'Query tersebut dilindungi oleh sistem surat resmi.',
                ]);
            }
        }

        $baseSlug = Str::slug($this->nama);
        $slug = $baseSlug;
        $count = 1;

        // Ensure unique slug except for current record
        while (JenisIzin::where('slug', $slug)
            ->when($this->jenisIzinIdBeingEdited, fn ($q) => $q->where('id', '!=', $this->jenisIzinIdBeingEdited))
            ->exists()) {
            $slug = "{$baseSlug}-{$count}";
            $count++;
        }

        $data = [
            'nama' => $this->nama,
            'slug' => $slug,
            'sektor_id' => $this->sektor_id ? (int) $this->sektor_id : null,
            'opd_id' => $this->opd_id ? (int) $this->opd_id : null,
            'keterangan' => $this->keterangan ?: null,
            'masa_berlaku_jumlah' => $this->masaBerlakuTanpaBatas ? null : ($this->masa_berlaku_jumlah ?: null),
            'masa_berlaku_satuan' => $this->masaBerlakuTanpaBatas || ! $this->masa_berlaku_jumlah ? null : $this->masa_berlaku_satuan,
            'masa_berlaku' => $this->masa_berlaku ?: ($this->masaBerlakuTanpaBatas
                ? 'Berlaku Selamanya'
                : ($this->masa_berlaku_jumlah ? $this->masa_berlaku_jumlah.' '.ucfirst($this->masa_berlaku_satuan) : null)),
            'estimasi_waktu_jumlah' => $this->estimasi_waktu_jumlah ?: null,
            'estimasi_waktu_satuan' => $this->estimasi_waktu_jumlah ? $this->estimasi_waktu_satuan : null,
            'estimasi_waktu' => $this->estimasi_waktu ?: ($this->estimasi_waktu_jumlah ? $this->estimasi_waktu_jumlah.' '.ucfirst($this->estimasi_waktu_satuan) : null),
            'biaya' => (float) $this->biaya,
            'butuh_rekomendasi' => (bool) $this->butuh_rekomendasi,
            'butuh_survey' => (bool) $this->butuh_survey,
            'is_active' => (bool) $this->is_active,
            'field_definitions' => $this->fieldDefinitions,
        ];

        DB::transaction(function () use ($data) {
            if ($this->jenisIzinIdBeingEdited) {
                $izin = JenisIzin::findOrFail($this->jenisIzinIdBeingEdited);
                $izin->update($data);
                $actionText = 'diperbarui';
            } else {
                $izin = JenisIzin::create($data);
                $actionText = 'ditambahkan';
            }

            // Sync Syarat Dokumen
            $existingSyaratIds = $izin->syaratDokumen()->pluck('id')->toArray();
            $retainedSyaratIds = [];

            foreach ($this->syaratList as $index => $item) {
                $syaratData = [
                    'nama' => trim($item['nama']),
                    'keterangan' => ! empty($item['keterangan']) ? trim($item['keterangan']) : null,
                    'is_required' => (bool) ($item['is_required'] ?? true),
                    'urutan' => $index + 1,
                ];

                if (! empty($item['id']) && in_array($item['id'], $existingSyaratIds)) {
                    $syarat = SyaratDokumen::find($item['id']);
                    if ($syarat) {
                        $syarat->update($syaratData);
                        $retainedSyaratIds[] = $syarat->id;
                    }
                } else {
                    $newSyarat = $izin->syaratDokumen()->create($syaratData);
                    $retainedSyaratIds[] = $newSyarat->id;
                }
            }

            $idsToDelete = array_diff($existingSyaratIds, $retainedSyaratIds);
            if (! empty($idsToDelete)) {
                SyaratDokumen::whereIn('id', $idsToDelete)->delete();
            }

            $msg = "Jenis Izin '{$izin->nama}' beserta dokumen persyaratan berhasil {$actionText}.";
            session()->flash('success', $msg);
        });

        $this->isModalOpen = false;
        $this->redirectRoute('jenis-izin.index');
    }

    /**
     * Confirm deletion.
     */
    public function confirmDelete(int $id): void
    {
        Gate::authorize('delete', JenisIzin::findOrFail($id));
        $this->jenisIzinIdBeingDeleted = $id;
        $this->isDeleteModalOpen = true;

        $izin = JenisIzin::find($id);
        $nama = $izin ? $izin->nama : 'layanan izin ini';

        $this->dispatch('swal:confirm-delete', [
            'id' => $id,
            'title' => 'Hapus Jenis Izin?',
            'text' => "Data layanan '{$nama}' akan dihapus dari sistem beserta syarat dokumen yang terkait.",
            'confirmButtonText' => 'Ya, Hapus!',
            'cancelButtonText' => 'Batal',
        ]);
    }

    /**
     * Delete record after confirmation.
     */
    public function delete(): void
    {
        if ($this->jenisIzinIdBeingDeleted) {
            $izin = JenisIzin::find($this->jenisIzinIdBeingDeleted);
            if ($izin) {
                Gate::authorize('delete', $izin);
                if ($izin->permohonan()->exists()) {
                    $this->isDeleteModalOpen = false;
                    $this->jenisIzinIdBeingDeleted = null;
                    $this->dispatch('swal:alert', [
                        'icon' => 'error',
                        'title' => 'Tidak Dapat Dihapus',
                        'text' => "Layanan izin '{$izin->nama}' tidak dapat dihapus karena sudah memiliki berkas permohonan pemohon. Silakan nonaktifkan layanan sebagai gantinya.",
                    ]);

                    return;
                }

                $nama = $izin->nama;
                $izin->delete();
                $msg = "Jenis Izin '{$nama}' berhasil dihapus.";
                session()->flash('success', $msg);
                $this->dispatch('swal:toast', [
                    'icon' => 'success',
                    'title' => $msg,
                ]);
            }
        }

        $this->isDeleteModalOpen = false;
        $this->jenisIzinIdBeingDeleted = null;
    }

    /**
     * Quick toggle for active/inactive status.
     */
    public function toggleActive(int $id): void
    {
        $izin = JenisIzin::findOrFail($id);
        Gate::authorize('toggleActive', $izin);
        $izin->is_active = ! $izin->is_active;
        $izin->save();

        $statusText = $izin->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $msg = "Status izin '{$izin->nama}' berhasil {$statusText}.";
        session()->flash('success', $msg);
        $this->dispatch('swal:toast', [
            'icon' => 'success',
            'title' => $msg,
        ]);
    }

    /**
     * Close modal and reset form.
     */
    public function closeModal(): void
    {
        $this->isModalOpen = false;
        $this->isDeleteModalOpen = false;
        $this->isDetailModalOpen = false;
        $this->jenisIzinIdBeingEdited = null;
        $this->jenisIzinIdBeingDeleted = null;
        $this->jenisIzinIdForDetail = null;
        $this->activeModalTab = 'info';
        $this->resetValidation();
        $this->resetForm();
    }

    /**
     * Reset form fields.
     */
    private function resetForm(): void
    {
        $this->nama = '';
        $this->sektor_id = '';
        $this->opd_id = '';
        $this->keterangan = '';
        $this->masa_berlaku = null;
        $this->masa_berlaku_jumlah = '';
        $this->masa_berlaku_satuan = 'hari';
        $this->masaBerlakuTanpaBatas = false;
        $this->estimasi_waktu = null;
        $this->estimasi_waktu_jumlah = '';
        $this->estimasi_waktu_satuan = 'hari';
        $this->biaya = 0;
        $this->butuh_rekomendasi = false;
        $this->butuh_survey = false;
        $this->is_active = true;
        $this->syaratList = [];
        $this->fieldDefinitions = [];
        $this->activeModalTab = 'info';
        $this->jenisIzinIdBeingEdited = null;
    }

    public function updatedMasaBerlakuTanpaBatas(bool $isWithoutLimit): void
    {
        if ($isWithoutLimit) {
            $this->masa_berlaku_jumlah = '';

            return;
        }

        $this->masa_berlaku_satuan = $this->masa_berlaku_satuan ?: 'hari';
    }

    public function render()
    {
        $sektors = Sektor::orderBy('nama')->get();
        $opds = Opd::orderBy('nama')->get();

        if ($this->isFormPage) {
            return view('livewire.jenis-izin.jenis-izin-form', [
                'opds' => $opds,
            ]);
        }

        $query = JenisIzin::with(['sektor', 'opd'])
            ->withCount(['syaratDokumen', 'permohonan']);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', "%{$this->search}%")
                    ->orWhere('keterangan', 'like', "%{$this->search}%")
                    ->orWhereHas('sektor', function ($sq) {
                        $sq->where('nama', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('opd', function ($oq) {
                        $oq->where('nama', 'like', "%{$this->search}%")
                            ->orWhere('singkatan', 'like', "%{$this->search}%");
                    });
            });
        }

        // Filter Sektor
        if ($this->sektorFilter) {
            $query->where('sektor_id', $this->sektorFilter);
        }

        // Filter OPD
        if ($this->opdFilter) {
            $query->where('opd_id', $this->opdFilter);
        }

        // Filter Status
        if ($this->statusFilter !== '') {
            $query->where('is_active', (bool) $this->statusFilter);
        }

        $jenisIzins = $query->orderBy('nama')->paginate(10);
        $selectedIzinDetail = null;
        if ($this->isDetailModalOpen && $this->jenisIzinIdForDetail) {
            $selectedIzinDetail = JenisIzin::with(['sektor', 'opd', 'syaratDokumen'])->find($this->jenisIzinIdForDetail);
        }

        return view('livewire.jenis-izin.jenis-izin-index', [
            'jenisIzins' => $jenisIzins,
            'sektors' => $sektors,
            'opds' => $opds,
            'selectedIzinDetail' => $selectedIzinDetail,
        ]);
    }
}
