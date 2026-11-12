<?php

namespace Tests\Feature;

use App\Livewire\Account\TandaTangan;
use App\Models\JenisIzin;
use App\Models\Permohonan;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\TemplateSurat;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TandaTanganManagementTest extends TestCase
{
    protected Role $kadisRole;

    protected Role $pemohonRole;

    protected User $kadis;

    protected User $pemohon;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kadisRole = Role::firstOrCreate(['name' => 'Kepala Dinas']);
        $this->pemohonRole = Role::firstOrCreate(['name' => 'Pemohon']);

        $this->kadis = User::firstOrCreate(
            ['email' => 'kadis-test@sipandu.test'],
            [
                'role_id' => $this->kadisRole->id,
                'name' => 'H. ALFIANDRI PUTRA, SE',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->pemohon = User::firstOrCreate(
            ['email' => 'pemohon-ttd-test@sipandu.test'],
            [
                'role_id' => $this->pemohonRole->id,
                'name' => 'Pemohon Test TTD',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
    }

    public function test_kadis_can_access_tanda_tangan_page(): void
    {
        $this->actingAs($this->kadis)
            ->get(route('tanda-tangan'))
            ->assertOk()
            ->assertSee('TTD Kepala Dinas')
            ->assertSee('PNG transparan (tanpa background)');
    }

    public function test_pemohon_cannot_access_tanda_tangan_page(): void
    {
        $this->actingAs($this->pemohon)
            ->get(route('tanda-tangan'))
            ->assertForbidden();
    }

    public function test_kadis_can_upload_png_signature(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $file = UploadedFile::fake()->image('signature.png', 300, 150);

        Livewire::actingAs($this->kadis)
            ->test(TandaTangan::class)
            ->set('file_ttd', $file)
            ->call('uploadSignature')
            ->assertDispatched('swal:alert');

        $this->kadis->refresh();
        $this->assertNotNull($this->kadis->tanda_tangan);
        Storage::disk('local')->assertExists($this->kadis->tanda_tangan);
    }

    public function test_kadis_can_save_canvas_signature(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        // 1x1 transparent png pixel in base64
        $base64Png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        Livewire::actingAs($this->kadis)
            ->test(TandaTangan::class)
            ->call('saveCanvasSignature', $base64Png)
            ->assertDispatched('swal:alert');

        $this->kadis->refresh();
        $this->assertNotNull($this->kadis->tanda_tangan);
        Storage::disk('local')->assertExists($this->kadis->tanda_tangan);
    }

    public function test_kadis_can_delete_signature(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('local')->put('signatures/test_sig.png', 'dummy');
        Storage::disk('public')->put('signatures/test_sig.png', 'dummy');

        $this->kadis->update(['tanda_tangan' => 'signatures/test_sig.png']);

        Livewire::actingAs($this->kadis)
            ->test(TandaTangan::class)
            ->call('deleteSignature')
            ->assertDispatched('swal:alert');

        $this->kadis->refresh();
        $this->assertNull($this->kadis->tanda_tangan);
        Storage::disk('local')->assertMissing('signatures/test_sig.png');
        Storage::disk('public')->assertMissing('signatures/test_sig.png');
    }

    public function test_template_surat_renders_signature_query(): void
    {
        Storage::fake('public');
        $dummyImage = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        Storage::disk('public')->put('signatures/kadis_sig.png', $dummyImage);

        $this->kadis->update(['tanda_tangan' => 'signatures/kadis_sig.png']);

        $sektor = Sektor::firstOrCreate(['slug' => 'sektor-ttd-test'], ['nama' => 'Sektor Uji']);
        $jenisIzin = JenisIzin::firstOrCreate(
            ['slug' => 'izin-ttd-test'],
            ['sektor_id' => $sektor->id, 'nama' => 'Izin Uji TTD', 'estimasi_waktu' => '1 Hari', 'masa_berlaku' => '1 Tahun']
        );

        $template = new TemplateSurat([
            'jenis_izin_id' => $jenisIzin->id,
            'nama_template' => 'Template Test',
            'isi_template' => '<p>Diterbitkan oleh: [[nama_kepala_dinas]]</p><p>Tanda tangan: [[ttd_kadis]]</p>',
        ]);

        $permohonan = new Permohonan([
            'no_registrasi' => 'REG-TTD-01',
            'nama_usaha' => 'Usaha Uji TTD',
            'lokasi_izin' => 'Padang Aro',
        ]);
        $permohonan->setRelation('user', $this->pemohon);
        $permohonan->setRelation('jenisIzin', $jenisIzin);

        $draft = $template->renderFor($permohonan);
        $rendered = $template->renderFor($permohonan, true);

        $this->assertStringContainsString('H. ALFIANDRI PUTRA, SE', $rendered);
        $this->assertStringNotContainsString('<img src="data:image/png;base64,', $draft);
        $this->assertStringContainsString('<img src="data:image/png;base64,', $rendered);
        $this->assertStringContainsString('alt="Tanda Tangan Kepala Dinas"', $rendered);
    }
}
