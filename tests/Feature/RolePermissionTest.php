<?php

namespace Tests\Feature;

use App\Livewire\Permohonan\PermohonanIndex;
use App\Models\DokumenPermohonan;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    protected Role $superAdminRole;

    protected Role $adminRole;

    protected Role $opdRole;

    protected Role $pemohonRole;

    protected User $superAdmin;

    protected User $admin;

    protected User $opdUser;

    protected User $pemohonUser;

    protected Opd $opdDinkes;

    protected Opd $opdPu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $this->adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $this->opdRole = Role::firstOrCreate(['name' => 'OPD']);
        $this->pemohonRole = Role::firstOrCreate(['name' => 'Pemohon']);

        $this->opdDinkes = Opd::firstOrCreate(
            ['singkatan' => 'Dinkes-RoleTest'],
            ['nama' => 'Dinas Kesehatan Role Test', 'alamat' => 'Jl. Kesehatan 1']
        );

        $this->opdPu = Opd::firstOrCreate(
            ['singkatan' => 'DPU-RoleTest'],
            ['nama' => 'Dinas PU Role Test', 'alamat' => 'Jl. PU 1']
        );

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'superadmin.test@sipandu.go.id'],
            [
                'role_id' => $this->superAdminRole->id,
                'name' => 'Super Administrator Test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->admin = User::firstOrCreate(
            ['email' => 'admin.test@sipandu.go.id'],
            [
                'role_id' => $this->adminRole->id,
                'name' => 'Admin Layanan Test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->opdUser = User::firstOrCreate(
            ['email' => 'opd.dinkes.test@sipandu.go.id'],
            [
                'role_id' => $this->opdRole->id,
                'opd_id' => $this->opdDinkes->id,
                'name' => 'Staf Teknis Dinkes Test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->pemohonUser = User::firstOrCreate(
            ['email' => 'pemohon.roletest@gmail.com'],
            [
                'role_id' => $this->pemohonRole->id,
                'name' => 'Pemohon Role Test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
    }

    /**
     * Super Admin has access to all menus in routes and sidebar.
     */
    public function test_super_admin_has_access_to_all_menus(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Manajemen User')
            ->assertSee('Manajemen OPD')
            ->assertSee('Jenis Izin')
            ->assertSee('Permohonan Izin');

        $this->actingAs($this->superAdmin)->get(route('users.index'))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('opd.index'))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('jenis-izin.index'))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('permohonan.index'))->assertOk();
    }

    /**
     * Admin has access to all menus except Manajemen User.
     */
    public function test_admin_has_access_to_all_menus_except_user_management(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('id="menu-users"', false)
            ->assertSee('Manajemen OPD')
            ->assertSee('Jenis Izin')
            ->assertSee('Permohonan Izin');

        // Admin is forbidden from accessing User Management route
        $this->actingAs($this->admin)->get(route('users.index'))->assertForbidden();

        // Admin can access other management routes
        $this->actingAs($this->admin)->get(route('opd.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('jenis-izin.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('permohonan.index'))->assertOk();
    }

    public function test_petugas_front_office_can_view_application_documents_without_workflow_access(): void
    {
        $petugasRole = Role::firstOrCreate(['name' => 'Petugas']);
        $petugas = User::create([
            'role_id' => $petugasRole->id,
            'name' => 'Petugas Front Office Test',
            'email' => 'petugas.frontoffice.roletest@sipandu.go.id',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $sektor = Sektor::firstOrCreate(
            ['slug' => 'sektor-petugas-role-test'],
            ['nama' => 'Sektor Petugas Role Test']
        );
        $jenisIzin = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'nama' => 'Izin Petugas Role Test',
            'slug' => 'izin-petugas-role-test',
            'biaya' => 0,
            'is_active' => true,
        ]);
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $jenisIzin->id,
            'no_registrasi' => 'REG-PETUGAS-ROLE-001',
            'slug' => 'reg-petugas-role-001',
            'nama_usaha' => 'Usaha Petugas Role Test',
            'alamat_usaha' => 'Jl. Petugas Role Test',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);
        $syaratDokumen = SyaratDokumen::create([
            'jenis_izin_id' => $jenisIzin->id,
            'nama' => 'KTP Pemohon',
            'is_required' => true,
            'urutan' => 1,
        ]);
        $filePath = 'dokumen_permohonan/'.$permohonan->id.'/ktp.pdf';
        Storage::fake('local');
        Storage::disk('local')->put($filePath, "%PDF-1.4\n% Test document");
        $dokumen = DokumenPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'syarat_dokumen_id' => $syaratDokumen->id,
            'nama_file' => 'ktp.pdf',
            'file_path' => $filePath,
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->actingAs($petugas)
            ->get(route('permohonan.index'))
            ->assertOk();

        Livewire::actingAs($petugas)
            ->test(PermohonanIndex::class)
            ->assertSee('REG-PETUGAS-ROLE-001')
            ->call('showDetail', $permohonan->id)
            ->assertSet('isDetailModalOpen', true);

        $this->actingAs($petugas)
            ->get(route('permohonan.dokumen.preview', $dokumen))
            ->assertOk();

        $this->actingAs($petugas)
            ->get(route('permohonan.rekomendasi.preview', $permohonan))
            ->assertForbidden();

        $this->actingAs($petugas)
            ->get(route('permohonan.create'))
            ->assertForbidden();

        Livewire::actingAs($petugas)
            ->test(PermohonanIndex::class)
            ->call('submitHasilSurvey', $permohonan->id)
            ->assertForbidden();

        $this->assertDatabaseHas('permohonan', [
            'id' => $permohonan->id,
            'status' => 'Diajukan',
        ]);
        $this->assertTrue(Gate::forUser($petugas)->denies('reviewAdministration', $permohonan));
        $this->assertTrue(Gate::forUser($petugas)->denies('uploadRecommendation', $permohonan));
    }

    public function test_opd_can_save_survey_for_its_assigned_jenis_izin(): void
    {
        $sektor = Sektor::firstOrCreate(
            ['slug' => 'sektor-opd-survey-access-test'],
            ['nama' => 'Sektor OPD Survey Access Test']
        );
        $jenisIzin = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'opd_id' => $this->opdDinkes->id,
            'nama' => 'Izin Survey Dinkes Test',
            'slug' => 'izin-survey-dinkes-access-test',
            'biaya' => 0,
            'is_active' => true,
        ]);
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $jenisIzin->id,
            'no_registrasi' => 'REG-SURVEY-DINKES-001',
            'slug' => 'reg-survey-dinkes-001',
            'nama_usaha' => 'Usaha Survey Dinkes',
            'alamat_usaha' => 'Jl. Dinkes Survey',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Survei Lapangan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->opdUser)
            ->test(PermohonanIndex::class)
            ->call('submitHasilSurvey', $permohonan->id);

        $this->assertDatabaseHas('permohonan', [
            'id' => $permohonan->id,
            'status' => 'Pengecekan Akhir',
        ]);
        $this->assertDatabaseHas('survey_lapangan', [
            'permohonan_id' => $permohonan->id,
            'petugas_id' => $this->opdUser->id,
            'status' => 'Selesai',
        ]);
        $this->assertDatabaseHas('rekomendasi_teknis', [
            'permohonan_id' => $permohonan->id,
            'opd_id' => $this->opdDinkes->id,
            'status' => 'Disetujui',
        ]);
    }

    public function test_opd_cannot_save_survey_for_another_or_unassigned_jenis_izin(): void
    {
        $sektor = Sektor::firstOrCreate(
            ['slug' => 'sektor-opd-survey-denial-test'],
            ['nama' => 'Sektor OPD Survey Denial Test']
        );
        $jenisIzinPu = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'opd_id' => $this->opdPu->id,
            'nama' => 'Izin Survey PU Test',
            'slug' => 'izin-survey-pu-denial-test',
            'biaya' => 0,
            'is_active' => true,
        ]);
        $jenisIzinTanpaOpd = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'nama' => 'Izin Survey Tanpa OPD Test',
            'slug' => 'izin-survey-tanpa-opd-denial-test',
            'biaya' => 0,
            'is_active' => true,
        ]);
        $permohonanPu = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $jenisIzinPu->id,
            'no_registrasi' => 'REG-SURVEY-PU-001',
            'slug' => 'reg-survey-pu-001',
            'nama_usaha' => 'Usaha Survey PU',
            'alamat_usaha' => 'Jl. PU Survey',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Survei Lapangan',
            'tanggal_pengajuan' => now(),
        ]);
        $permohonanTanpaOpd = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $jenisIzinTanpaOpd->id,
            'no_registrasi' => 'REG-SURVEY-NO-OPD-001',
            'slug' => 'reg-survey-no-opd-001',
            'nama_usaha' => 'Usaha Survey Tanpa OPD',
            'alamat_usaha' => 'Jl. Tanpa OPD',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Survei Lapangan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->opdUser)
            ->test(PermohonanIndex::class)
            ->call('submitHasilSurvey', $permohonanPu->id)
            ->assertForbidden();

        Livewire::actingAs($this->opdUser)
            ->test(PermohonanIndex::class)
            ->call('submitHasilSurvey', $permohonanTanpaOpd->id)
            ->assertForbidden();

        $this->assertDatabaseHas('permohonan', [
            'id' => $permohonanPu->id,
            'status' => 'Survei Lapangan',
        ]);
        $this->assertDatabaseHas('permohonan', [
            'id' => $permohonanTanpaOpd->id,
            'status' => 'Survei Lapangan',
        ]);
        $this->assertDatabaseMissing('survey_lapangan', ['permohonan_id' => $permohonanPu->id]);
        $this->assertDatabaseMissing('survey_lapangan', ['permohonan_id' => $permohonanTanpaOpd->id]);
        $this->assertDatabaseMissing('rekomendasi_teknis', ['permohonan_id' => $permohonanPu->id]);
        $this->assertDatabaseMissing('rekomendasi_teknis', ['permohonan_id' => $permohonanTanpaOpd->id]);
    }

    /**
     * OPD user can access Dashboard and Permohonan, but forbidden from master data.
     */
    public function test_opd_has_access_to_dashboard_and_permohonan_only(): void
    {
        $this->actingAs($this->opdUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('id="menu-users"', false)
            ->assertDontSee('id="menu-opd"', false)
            ->assertDontSee('id="menu-jenis-izin"', false)
            ->assertSee('Permohonan Izin');

        // Forbidden from master management routes
        $this->actingAs($this->opdUser)->get(route('users.index'))->assertForbidden();
        $this->actingAs($this->opdUser)->get(route('opd.index'))->assertForbidden();
        $this->actingAs($this->opdUser)->get(route('jenis-izin.index'))->assertForbidden();

        // Allowed to view Permohonan
        $this->actingAs($this->opdUser)->get(route('permohonan.index'))->assertOk();
    }

    /**
     * OPD only sees applications related to their own OPD.
     */
    public function test_opd_sees_only_applications_related_to_their_own_opd(): void
    {
        $sektor = Sektor::firstOrCreate(['slug' => 'sektor-role-test'], ['nama' => 'Sektor Role Test']);

        $izinDinkes = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'opd_id' => $this->opdDinkes->id,
            'nama' => 'Izin Klinik Dinkes Test',
            'slug' => 'izin-klinik-dinkes-test',
            'biaya' => 0,
            'is_active' => true,
        ]);

        $izinPu = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'opd_id' => $this->opdPu->id,
            'nama' => 'Izin Bangunan PU Test',
            'slug' => 'izin-bangunan-pu-test',
            'biaya' => 0,
            'is_active' => true,
        ]);

        $permohonanDinkes = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $izinDinkes->id,
            'no_registrasi' => 'REG-DINKES-001',
            'slug' => 'reg-dinkes-001',
            'nama_usaha' => 'Klinik Pratama Dinkes',
            'alamat_usaha' => 'Jl. Kesehatan No. 10',
            'lokasi_izin' => 'Nagari Pasir Talang, Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        $permohonanPu = Permohonan::create([
            'user_id' => $this->pemohonUser->id,
            'jenis_izin_id' => $izinPu->id,
            'no_registrasi' => 'REG-PU-001',
            'slug' => 'reg-pu-001',
            'nama_usaha' => 'Gedung PU Raya',
            'alamat_usaha' => 'Jl. PU Raya No. 5',
            'lokasi_izin' => 'Nagari Lubuk Gadang, Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        // When Dinkes OPD views PermohonanIndex:
        Livewire::actingAs($this->opdUser)
            ->test(PermohonanIndex::class)
            ->assertSee('REG-DINKES-001')
            ->assertDontSee('REG-PU-001')
            ->call('showDetail', $permohonanDinkes->id)
            ->assertSet('isDetailModalOpen', true)
            ->call('closeDetailModal')
            // Attempting to view PU permohonan detail should be rejected
            ->call('showDetail', $permohonanPu->id)
            ->assertSet('isDetailModalOpen', false)
            ->assertDispatched('swal:alert');
    }

    /**
     * Pemohon only has access to Permohonan Izin.
     */
    public function test_pemohon_only_has_access_to_permohonan_izin(): void
    {
        // Visiting root redirects Pemohon to permohonan
        $this->actingAs($this->pemohonUser)
            ->get('/')
            ->assertRedirect(route('permohonan.index'));

        // Visiting dashboard redirects Pemohon to permohonan
        $this->actingAs($this->pemohonUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('permohonan.index'));

        // Sidebar only contains Permohonan Izin
        $this->actingAs($this->pemohonUser)
            ->get(route('permohonan.index'))
            ->assertOk()
            ->assertDontSee('id="menu-overview"', false)
            ->assertDontSee('id="menu-users"', false)
            ->assertDontSee('id="menu-opd"', false)
            ->assertDontSee('id="menu-jenis-izin"', false)
            ->assertSee('id="menu-permohonan"', false);

        // Forbidden from master management routes
        $this->actingAs($this->pemohonUser)->get(route('users.index'))->assertForbidden();
        $this->actingAs($this->pemohonUser)->get(route('opd.index'))->assertForbidden();
        $this->actingAs($this->pemohonUser)->get(route('jenis-izin.index'))->assertForbidden();
    }
}
