<?php

namespace Tests\Feature;

use App\Livewire\JenisIzin\JenisIzinIndex;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class JenisIzinManagementTest extends TestCase
{
    protected User $superAdmin;

    protected Role $superAdminRole;

    protected Sektor $sektor;

    protected Opd $opd;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@sipandu.go.id'],
            [
                'role_id' => $this->superAdminRole->id,
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->sektor = Sektor::firstOrCreate(
            ['slug' => 'test-sektor'],
            [
                'nama' => 'Sektor Pekerjaan Umum Test',
                'keterangan' => 'Sektor testing',
            ]
        );

        $this->opd = Opd::firstOrCreate(
            ['nama' => 'Dinas PU Test'],
            [
                'singkatan' => 'DPU-Test',
                'alamat' => 'Komplek Perkantoran',
            ]
        );
    }

    /**
     * Test unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_jenis_izin_page(): void
    {
        $response = $this->get(route('jenis-izin.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can render Jenis Izin management page.
     */
    public function test_authenticated_user_can_view_jenis_izin_page(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('jenis-izin.index'));

        $response->assertStatus(200);
        $response->assertSeeLivewire(JenisIzinIndex::class);
        $response->assertSee('Manajemen Jenis Izin');
        $response->assertSee('Tambah Jenis Izin Baru');
    }

    /**
     * Test creating a new Jenis Izin.
     */
    public function test_can_create_jenis_izin(): void
    {
        $uniqueName = 'Izin Mendirikan Menara '.uniqid();

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('create')
            ->set('nama', $uniqueName)
            ->set('sektor_id', $this->sektor->id)
            ->set('opd_id', $this->opd->id)
            ->set('keterangan', 'Izin mendirikan menara telekomunikasi.')
            ->set('masa_berlaku', '5 Tahun')
            ->set('estimasi_waktu', '7 Hari Kerja')
            ->set('biaya', 1500000)
            ->set('butuh_rekomendasi', true)
            ->set('butuh_survey', true)
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('jenis_izin', [
            'nama' => $uniqueName,
            'sektor_id' => $this->sektor->id,
            'opd_id' => $this->opd->id,
            'biaya' => 1500000,
            'butuh_rekomendasi' => true,
            'butuh_survey' => true,
            'is_active' => true,
        ]);
    }

    /**
     * Test validation requires nama and sektor_id.
     */
    public function test_cannot_create_jenis_izin_without_required_fields(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('create')
            ->set('nama', '')
            ->set('sektor_id', '')
            ->call('save')
            ->assertHasErrors(['nama' => 'required', 'sektor_id' => 'required']);
    }

    /**
     * Test editing an existing Jenis Izin.
     */
    public function test_can_edit_jenis_izin(): void
    {
        $izin = JenisIzin::create([
            'nama' => 'Izin Reklame Lama '.uniqid(),
            'slug' => 'izin-reklame-lama-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'opd_id' => $this->opd->id,
            'biaya' => 0,
            'is_active' => true,
        ]);

        $updatedName = 'Izin Reklame Diperbarui '.uniqid();

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('edit', $izin->id)
            ->assertSet('nama', $izin->nama)
            ->set('nama', $updatedName)
            ->set('biaya', 250000)
            ->set('estimasi_waktu', '2 Hari Kerja')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('jenis_izin', [
            'id' => $izin->id,
            'nama' => $updatedName,
            'biaya' => 250000,
            'estimasi_waktu' => '2 Hari Kerja',
        ]);
    }

    /**
     * Test toggling active status of Jenis Izin.
     */
    public function test_can_toggle_active_status(): void
    {
        $izin = JenisIzin::create([
            'nama' => 'Izin Status Toggle '.uniqid(),
            'slug' => 'izin-status-toggle-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'is_active' => true,
            'biaya' => 0,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('toggleActive', $izin->id);

        $this->assertFalse($izin->fresh()->is_active);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('toggleActive', $izin->id);

        $this->assertTrue($izin->fresh()->is_active);
    }

    /**
     * Test deleting a Jenis Izin.
     */
    public function test_can_delete_jenis_izin(): void
    {
        $izin = JenisIzin::create([
            'nama' => 'Izin Akan Dihapus '.uniqid(),
            'slug' => 'izin-akan-dihapus-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'is_active' => true,
            'biaya' => 0,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('confirmDelete', $izin->id)
            ->assertSet('isDeleteModalOpen', true)
            ->call('delete')
            ->assertSet('isDeleteModalOpen', false);

        $this->assertDatabaseMissing('jenis_izin', [
            'id' => $izin->id,
        ]);
    }

    /**
     * Test search and filter functionality.
     */
    public function test_search_and_filter(): void
    {
        $izinPBG = JenisIzin::create([
            'nama' => 'Layanan Khusus PBG '.uniqid(),
            'slug' => 'layanan-khusus-pbg-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'is_active' => true,
            'biaya' => 0,
        ]);

        $sektorLain = Sektor::firstOrCreate(
            ['slug' => 'sektor-lain-test'],
            ['nama' => 'Sektor Kesehatan Lain']
        );

        $izinKesehatan = JenisIzin::create([
            'nama' => 'Layanan Apotek '.uniqid(),
            'slug' => 'layanan-apotek-'.uniqid(),
            'sektor_id' => $sektorLain->id,
            'is_active' => true,
            'biaya' => 0,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->set('search', 'Layanan Khusus PBG')
            ->assertSee($izinPBG->nama)
            ->assertDontSee($izinKesehatan->nama);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->set('sektorFilter', $sektorLain->id)
            ->assertSee($izinKesehatan->nama)
            ->assertDontSee($izinPBG->nama);
    }

    /**
     * Test creating a new Jenis Izin with Syarat Dokumen.
     */
    public function test_can_create_jenis_izin_with_syarat_dokumen(): void
    {
        $uniqueName = 'Izin Bangunan Reklame '.uniqid();

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('create')
            ->set('nama', $uniqueName)
            ->set('sektor_id', $this->sektor->id)
            ->set('opd_id', $this->opd->id)
            ->set('biaya', 500000)
            ->set('syaratList', [
                [
                    'id' => null,
                    'nama' => 'KTP Pemohon Asli',
                    'keterangan' => 'Format file PDF',
                    'is_required' => true,
                ],
                [
                    'id' => null,
                    'nama' => 'Surat Kuasa Direksi',
                    'keterangan' => 'Bermaterai 10.000',
                    'is_required' => false,
                ],
            ])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $izin = JenisIzin::where('nama', $uniqueName)->first();
        $this->assertNotNull($izin);

        $this->assertDatabaseHas('syarat_dokumen', [
            'jenis_izin_id' => $izin->id,
            'nama' => 'KTP Pemohon Asli',
            'keterangan' => 'Format file PDF',
            'is_required' => true,
            'urutan' => 1,
        ]);

        $this->assertDatabaseHas('syarat_dokumen', [
            'jenis_izin_id' => $izin->id,
            'nama' => 'Surat Kuasa Direksi',
            'keterangan' => 'Bermaterai 10.000',
            'is_required' => false,
            'urutan' => 2,
        ]);
    }

    /**
     * Test editing Jenis Izin and updating/deleting/adding syarat dokumen.
     */
    public function test_can_edit_jenis_izin_and_sync_syarat_dokumen(): void
    {
        $izin = JenisIzin::create([
            'nama' => 'Izin Apotek Multi Syarat '.uniqid(),
            'slug' => 'izin-apotek-multi-syarat-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'biaya' => 0,
            'is_active' => true,
        ]);

        $syarat1 = SyaratDokumen::create([
            'jenis_izin_id' => $izin->id,
            'nama' => 'Dokumen 1 Lama',
            'keterangan' => 'Ket 1',
            'is_required' => true,
            'urutan' => 1,
        ]);

        $syarat2 = SyaratDokumen::create([
            'jenis_izin_id' => $izin->id,
            'nama' => 'Dokumen 2 Akan Dihapus',
            'keterangan' => 'Ket 2',
            'is_required' => true,
            'urutan' => 2,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('edit', $izin->id)
            ->assertCount('syaratList', 2)
            // Update syarat 1
            ->set('syaratList.0.nama', 'Dokumen 1 Diperbarui')
            ->set('syaratList.0.is_required', false)
            // Remove syarat 2
            ->call('removeSyarat', 1)
            // Add new syarat 3
            ->call('addSyarat', 'Dokumen 3 Baru Ditambahkan', 'Scan asli', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        // Syarat 1 updated
        $this->assertDatabaseHas('syarat_dokumen', [
            'id' => $syarat1->id,
            'nama' => 'Dokumen 1 Diperbarui',
            'is_required' => false,
            'urutan' => 1,
        ]);

        // Syarat 2 deleted
        $this->assertDatabaseMissing('syarat_dokumen', [
            'id' => $syarat2->id,
        ]);

        // Syarat 3 added
        $this->assertDatabaseHas('syarat_dokumen', [
            'jenis_izin_id' => $izin->id,
            'nama' => 'Dokumen 3 Baru Ditambahkan',
            'urutan' => 2,
        ]);
    }

    /**
     * Test reordering syarat dokumen.
     */
    public function test_can_reorder_syarat_dokumen(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('create')
            ->set('syaratList', [
                ['id' => null, 'nama' => 'Pertama', 'keterangan' => '', 'is_required' => true],
                ['id' => null, 'nama' => 'Kedua', 'keterangan' => '', 'is_required' => true],
            ])
            ->call('moveSyaratDown', 0)
            ->assertSet('syaratList.0.nama', 'Kedua')
            ->assertSet('syaratList.1.nama', 'Pertama')
            ->call('moveSyaratUp', 1)
            ->assertSet('syaratList.0.nama', 'Pertama')
            ->assertSet('syaratList.1.nama', 'Kedua');
    }

    /**
     * Test validation requires nama on non-empty syarat row.
     */
    public function test_validation_requires_syarat_nama_if_not_empty(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('create')
            ->set('nama', 'Izin Testing Validasi Syarat')
            ->set('sektor_id', $this->sektor->id)
            ->set('syaratList', [
                [
                    'id' => null,
                    'nama' => '',
                    'keterangan' => 'Petunjuk diisi tapi nama kosong',
                    'is_required' => true,
                ],
            ])
            ->call('save')
            ->assertHasErrors(['syaratList.0.nama' => 'required'])
            ->assertSet('activeModalTab', 'syarat');
    }

    /**
     * Test detail modal preview for syarat dokumen.
     */
    public function test_can_preview_syarat_dokumen_detail_modal(): void
    {
        $izin = JenisIzin::create([
            'nama' => 'Izin Preview Syarat '.uniqid(),
            'slug' => 'izin-preview-syarat-'.uniqid(),
            'sektor_id' => $this->sektor->id,
            'biaya' => 0,
            'is_active' => true,
        ]);

        SyaratDokumen::create([
            'jenis_izin_id' => $izin->id,
            'nama' => 'Syarat Khusus Preview',
            'keterangan' => 'Keterangan preview',
            'is_required' => true,
            'urutan' => 1,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(JenisIzinIndex::class)
            ->call('showDetail', $izin->id)
            ->assertSet('isDetailModalOpen', true)
            ->assertSee('Syarat Khusus Preview')
            ->call('closeDetailModal')
            ->assertSet('isDetailModalOpen', false);
    }
}
