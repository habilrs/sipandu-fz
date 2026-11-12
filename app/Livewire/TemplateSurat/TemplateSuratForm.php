<?php

namespace App\Livewire\TemplateSurat;

use App\Models\JenisIzin;
use App\Models\TemplateSurat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Tulis Template Surat - SIPANDU')]
class TemplateSuratForm extends Component
{
    #[Locked]
    public ?int $templateId = null;

    public string|int $jenisIzinId = '';

    public string $namaTemplate = '';

    public string $isiTemplate = '';

    public function mount(?int $id = null): void
    {
        Gate::authorize('manage-jenis-izin');

        if ($id) {
            $template = TemplateSurat::findOrFail($id);
            $this->templateId = $template->id;
            $this->jenisIzinId = $template->jenis_izin_id;
            $this->namaTemplate = $template->nama_template;
            $this->isiTemplate = $template->isi_template;

            return;
        }

        $this->isiTemplate = TemplateSurat::sampleContent();
        $this->jenisIzinId = request()->integer('jenis_izin') ?: '';
    }

    public function boot(): void
    {
        Gate::authorize('manage-jenis-izin');
    }

    protected function rules(): array
    {
        return [
            'jenisIzinId' => [
                'required',
                'integer',
                'exists:jenis_izin,id',
                Rule::unique('template_surat', 'jenis_izin_id')->ignore($this->templateId),
            ],
            'namaTemplate' => ['required', 'string', 'max:255'],
            'isiTemplate' => ['required', 'string', 'max:100000'],
        ];
    }

    public function save(): void
    {
        $template = $this->templateId ? TemplateSurat::findOrFail($this->templateId) : null;
        Gate::authorize($template ? 'update' : 'create', $template ?? TemplateSurat::class);

        $this->validate();
        $content = TemplateSurat::sanitizeHtml($this->isiTemplate);
        if (trim(strip_tags($content)) === '') {
            $this->addError('isiTemplate', 'Isi surat tidak boleh kosong.');

            return;
        }

        $template ??= new TemplateSurat;
        $template->fill([
            'jenis_izin_id' => (int) $this->jenisIzinId,
            'nama_template' => $this->namaTemplate,
            'isi_template' => $content,
        ])->save();

        session()->flash('success', 'Template surat berhasil disimpan.');
        $this->redirectRoute('template-surat.index');
    }

    /** @return array<int, JenisIzin> */
    private function jenisIzinOptions(): array
    {
        return JenisIzin::query()
            ->where(function (Builder $query) {
                $query->whereDoesntHave('templateSurat');
                if ($this->templateId) {
                    $query->orWhereKey($this->jenisIzinId);
                }
            })
            ->orderBy('nama')
            ->get()
            ->all();
    }

    public function render(): View
    {
        $customQueries = [];
        if ($this->jenisIzinId !== '') {
            $jenisIzin = JenisIzin::query()->find((int) $this->jenisIzinId);
            foreach ($jenisIzin?->field_definitions ?? [] as $field) {
                if (! empty($field['query']) && ! empty($field['label'])) {
                    $customQueries[$field['query']] = $field['label'];
                }
            }
        }

        return view('livewire.template-surat.template-surat-form', [
            'jenisIzinOptions' => $this->jenisIzinOptions(),
            'queryGroups' => array_filter([
                'Data Umum Pemohon & Permohonan' => TemplateSurat::QUERIES,
                'Data Jenis Izin yang Dipilih' => $customQueries,
            ]),
        ]);
    }
}
