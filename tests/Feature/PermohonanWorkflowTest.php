<?php

namespace Tests\Feature;

use App\Livewire\Permohonan\PermohonanIndex;
use App\Models\IzinTerbit;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\RekomendasiTeknis;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PermohonanWorkflowTest extends TestCase
{
    protected Role $adminRole;

    protected Role $pemohonRole;

    protected Role $opdRole;

    protected Role $kadisRole;

    protected User $admin;

    protected User $pemohon;

    protected User $opdUser;

    protected User $kadis;

    protected Opd $opd;

    protected JenisIzin $jenisIzinSurvey;

    protected JenisIzin $jenisIzinTanpaSurvey;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $this->pemohonRole = Role::firstOrCreate(['name' => 'Pemohon']);
        $this->opdRole = Role::firstOrCreate(['name' => 'OPD']);
        $this->kadisRole = Role::firstOrCreate(['name' => 'Kepala Dinas']);

        $sektor = Sektor::firstOrCreate(
            ['slug' => 'pupr-workflow'],
            ['nama' => 'PUPR Workflow', 'keterangan' => 'Sektor PUPR']
        );

        $this->opd = Opd::firstOrCreate(
            ['singkatan' => 'DPUPR-Workflow'],
            [
                'nama' => 'Dinas PUPR Workflow',
                'sektor_id' => $sektor->id,
                'email' => 'dpupr@sipandu.test',
                'telepon' => '0755-112233',
                'alamat' => 'Solok Selatan',
                'is_active' => true,
            ]
        );

        $this->admin = User::firstOrCreate(
            ['email' => 'admin.dpmptsp@sipandu.test'],
            [
                'role_id' => $this->adminRole->id,
                'name' => 'Admin DPMPTSP',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->pemohon = User::firstOrCreate(
            ['email' => 'pemohon.workflow@sipandu.test'],
            [
                'role_id' => $this->pemohonRole->id,
                'name' => 'Pemohon Workflow',
                'nik' => '1303123456780001',
                'phone' => '081299887766',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->opdUser = User::firstOrCreate(
            ['email' => 'opd.petugas@sipandu.test'],
            [
                'role_id' => $this->opdRole->id,
                'opd_id' => $this->opd->id,
                'name' => 'Petugas Teknis OPD',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->kadis = User::firstOrCreate(
            ['email' => 'kadis.dpmptsp@sipandu.test'],
            [
                'role_id' => $this->kadisRole->id,
                'name' => 'H. Kepala Dinas DPMPTSP, M.Si',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $this->jenisIzinSurvey = JenisIzin::firstOrCreate(
            ['slug' => 'pbg-wf'],
            [
                'opd_id' => $this->opd->id,
                'sektor_id' => $sektor->id,
                'nama' => 'Persetujuan Bangunan Gedung (Workflow)',
                'estimasi_waktu' => '7 Hari Kerja',
                'masa_berlaku' => '5 Tahun',
                'biaya' => 0,
                'butuh_survey' => true,
                'butuh_rekomendasi' => true,
                'is_active' => true,
            ]
        );

        $this->jenisIzinTanpaSurvey = JenisIzin::firstOrCreate(
            ['slug' => 'situ-wf'],
            [
                'opd_id' => $this->opd->id,
                'sektor_id' => $sektor->id,
                'nama' => 'Surat Izin Tempat Usaha (Tanpa Survey)',
                'estimasi_waktu' => '3 Hari Kerja',
                'masa_berlaku' => '3 Tahun',
                'biaya' => 0,
                'butuh_survey' => false,
                'butuh_rekomendasi' => false,
                'is_active' => true,
            ]
        );
    }

    public function test_admin_cannot_access_create_permohonan_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('permohonan.create'));
        $response->assertStatus(403);
    }

    public function test_opd_cannot_access_create_permohonan_page(): void
    {
        $response = $this->actingAs($this->opdUser)->get(route('permohonan.create'));
        $response->assertStatus(403);
    }

    public function test_pemohon_can_access_create_permohonan_page(): void
    {
        $response = $this->actingAs($this->pemohon)->get(route('permohonan.create'));
        $response->assertStatus(200);
    }

    public function test_admin_does_not_see_ajukan_izin_baru_button(): void
    {
        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->assertDontSee('Ajukan Izin Baru');
    }

    public function test_pemohon_sees_ajukan_izin_baru_button(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->assertSee('Ajukan Izin Baru');
    }

    public function test_admin_can_request_revision_on_diajukan_permohonan(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-001',
            'slug' => 'reg-wf-001',
            'nama_usaha' => 'Toko Bangunan Maju',
            'alamat_usaha' => 'Jl. Muara Labuh',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->call('konfirmasiBerkas', $permohonan->id, 'revisi', 'Mohon lengkapi denah lokasi yang jelas.')
            ->assertDispatched('swal:toast');

        $this->assertEquals('Perlu Revisi Dokumen', $permohonan->fresh()->status);
        $this->assertDatabaseHas('riwayat_permohonan', [
            'permohonan_id' => $permohonan->id,
            'status' => 'Perlu Revisi Dokumen',
        ]);
    }

    public function test_admin_confirms_berkas_and_advances_to_survey_if_required(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-002',
            'slug' => 'reg-wf-002',
            'nama_usaha' => 'Gedung Serbaguna',
            'alamat_usaha' => 'Jl. Muara Labuh',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->call('konfirmasiBerkas', $permohonan->id, 'lengkap')
            ->assertDispatched('swal:toast');

        $this->assertEquals('Survei Lapangan', $permohonan->fresh()->status);
    }

    public function test_admin_confirms_berkas_and_advances_to_pengecekan_akhir_if_no_survey_required(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinTanpaSurvey->id,
            'no_registrasi' => 'REG-WF-003',
            'slug' => 'reg-wf-003',
            'nama_usaha' => 'Warung Kopi Jaya',
            'alamat_usaha' => 'Jl. Padang Aro',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->call('konfirmasiBerkas', $permohonan->id, 'lengkap')
            ->assertDispatched('swal:toast');

        $this->assertEquals('Pengecekan Akhir', $permohonan->fresh()->status);
    }

    public function test_opd_can_submit_survey_results_which_generates_rekomendasi_and_advances_status(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-004',
            'slug' => 'reg-wf-004',
            'nama_usaha' => 'Klinik Mandiri Sehat',
            'alamat_usaha' => 'Jl. Raya Sangir',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Survei Lapangan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->opdUser)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->set('tanggal_survey', now()->format('Y-m-d'))
            ->set('hasil_survey', 'Memenuhi Syarat Teknis')
            ->set('catatan_survey', 'Lokasi sesuai dengan zonasi tata ruang dan konstruksi aman.')
            ->set('nomor_rekomendasi', '503/REK-PUPR/2026/001')
            ->call('submitHasilSurvey', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Pengecekan Akhir', $permohonan->status);
        $this->assertDatabaseHas('survey_lapangan', [
            'permohonan_id' => $permohonan->id,
            'hasil_survey' => 'Memenuhi Syarat Teknis',
        ]);
        $this->assertDatabaseHas('rekomendasi_teknis', [
            'permohonan_id' => $permohonan->id,
            'nomor_rekomendasi' => '503/REK-PUPR/2026/001',
            'status' => 'Disetujui',
        ]);
    }

    public function test_admin_can_edit_permohonan_data_in_pengecekan_akhir_and_confirm_draft_sk(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-005',
            'slug' => 'reg-wf-005',
            'nama_usaha' => 'Apotek Berkah Asli',
            'alamat_usaha' => 'Jl. Lama 123',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Pengecekan Akhir',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->call('enableEditMode')
            ->set('edit_nama_usaha', 'Apotek Berkah Sejahtera Revisi')
            ->set('edit_alamat_usaha', 'Jl. Baru No. 456 Padang Aro')
            ->call('saveEditData')
            ->call('konfirmasiDrafSk', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Apotek Berkah Sejahtera Revisi', $permohonan->nama_usaha);
        $this->assertEquals('Jl. Baru No. 456 Padang Aro', $permohonan->alamat_usaha);
        $this->assertEquals('Menunggu TTE Kepala Dinas', $permohonan->status);
        $this->assertDatabaseHas('izin_terbit', [
            'permohonan_id' => $permohonan->id,
        ]);
    }

    public function test_only_active_kabid_accounts_are_used_when_routing_draft_sk(): void
    {
        $kabidRole = Role::firstOrCreate(['name' => 'Kepala Bidang']);
        User::create([
            'role_id' => $kabidRole->id,
            'name' => 'Kabid Nonaktif',
            'email' => 'kabid.nonaktif.workflow@sipandu.test',
            'password' => Hash::make('password'),
            'is_active' => false,
        ]);

        $inactiveKabidPermohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinTanpaSurvey->id,
            'no_registrasi' => 'REG-WF-KABID-INACTIVE',
            'slug' => 'reg-wf-kabid-inactive',
            'nama_usaha' => 'Usaha Tanpa Kabid Aktif',
            'alamat_usaha' => 'Jl. Solok Selatan',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Pengecekan Akhir',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('konfirmasiDrafSk', $inactiveKabidPermohonan->id);

        $this->assertSame('Menunggu TTE Kepala Dinas', $inactiveKabidPermohonan->fresh()->status);

        User::create([
            'role_id' => $kabidRole->id,
            'name' => 'Kabid Aktif',
            'email' => 'kabid.aktif.workflow@sipandu.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $activeKabidPermohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinTanpaSurvey->id,
            'no_registrasi' => 'REG-WF-KABID-ACTIVE',
            'slug' => 'reg-wf-kabid-active',
            'nama_usaha' => 'Usaha Dengan Kabid Aktif',
            'alamat_usaha' => 'Jl. Solok Selatan',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Pengecekan Akhir',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('konfirmasiDrafSk', $activeKabidPermohonan->id);

        $this->assertSame('Approval Kabid', $activeKabidPermohonan->fresh()->status);
    }

    public function test_kadis_sees_sign_and_edit_actions_with_alternate_tte_status(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinTanpaSurvey->id,
            'no_registrasi' => 'REG-WF-TTE-UI',
            'slug' => 'reg-wf-tte-ui',
            'nama_usaha' => 'Usaha TTE Kadis',
            'alamat_usaha' => 'Jl. Solok Selatan',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Menunggu TTE Kepala Dinas',
            'tanggal_pengajuan' => now(),
        ]);
        IzinTerbit::create([
            'permohonan_id' => $permohonan->id,
            'nomor_izin' => '503/DPMPTSP/SK/202612/0010',
            'tanggal_terbit' => now(),
            'tanggal_expired' => now()->addYears(5),
        ]);

        $kadisView = Livewire::actingAs($this->kadis)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->assertSee('<option value="Menunggu TTE Kepala Dinas">', false)
            ->assertSee('badge rounded-pill status-label--navy px-3 py-2 text-wrap lh-sm', false)
            ->assertSee('text-primary">5. TTD Kadis</div>', false)
            ->assertSee('Tandatangani Surat Izin (Kepala Dinas)')
            ->assertSee('Edit Data Surat');

        $kadisView
            ->call('enableEditMode')
            ->assertSee('Simpan Perubahan Data');
    }

    public function test_kadis_can_sign_tte_and_publish_izin(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-006',
            'slug' => 'reg-wf-006',
            'nama_usaha' => 'Pabrik Kopi Unggul',
            'alamat_usaha' => 'Jl. Pertanian No. 8',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Menunggu TTE Kepala Dinas',
            'tanggal_pengajuan' => now(),
        ]);

        // Pre-create the draft IzinTerbit as done by Admin in Pengecekan Akhir
        IzinTerbit::create([
            'permohonan_id' => $permohonan->id,
            'nomor_izin' => '503/DPMPTSP/SK/202610/0006',
            'tanggal_terbit' => now(),
            'tanggal_expired' => now()->addYears(5),
        ]);

        Livewire::actingAs($this->kadis)
            ->test(PermohonanIndex::class)
            ->call('showDetail', $permohonan->id)
            ->call('tandatanganiTte', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Izin Terbit', $permohonan->status);
        $this->assertDatabaseHas('izin_terbit', [
            'permohonan_id' => $permohonan->id,
        ]);

        // Pemohon can open printable certificate
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('openCetakModal', $permohonan->id)
            ->assertSet('isCetakModalOpen', true)
            ->assertSee('SURAT KEPUTUSAN KEPALA DINAS');
    }

    public function test_admin_or_superadmin_cannot_sign_tte(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-006B',
            'slug' => 'reg-wf-006b',
            'nama_usaha' => 'Pabrik Kopi Unggul 2',
            'alamat_usaha' => 'Jl. Pertanian No. 8',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Menunggu TTE Kepala Dinas',
            'tanggal_pengajuan' => now(),
        ]);

        IzinTerbit::create([
            'permohonan_id' => $permohonan->id,
            'nomor_izin' => '503/DPMPTSP/SK/202610/0006B',
            'tanggal_terbit' => now(),
            'tanggal_expired' => now()->addYears(5),
        ]);

        // Admin cannot sign TTE
        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('tandatanganiTte', $permohonan->id)
            ->assertDispatched('swal:alert', function ($event, $data) {
                return str_contains($data['title'], 'Akses Terbatas');
            });

        $permohonan->refresh();
        $this->assertEquals('Menunggu TTE Kepala Dinas', $permohonan->status);
    }

    public function test_permit_certificate_renders_health_template_when_jenis_izin_is_kesehatan(): void
    {
        $sektor = Sektor::firstOrCreate(
            ['slug' => 'kesehatan-wf'],
            ['nama' => 'Kesehatan Workflow', 'keterangan' => 'Sektor Kesehatan']
        );

        $opdDinkes = Opd::firstOrCreate(
            ['singkatan' => 'DINKES-WF'],
            [
                'nama' => 'Dinas Kesehatan Workflow',
                'sektor_id' => $sektor->id,
                'email' => 'dinkes@sipandu.test',
                'telepon' => '0755-123456',
                'alamat' => 'Solok Selatan',
                'is_active' => true,
            ]
        );

        $jenisIzinSip = JenisIzin::create([
            'opd_id' => $opdDinkes->id,
            'sektor_id' => $sektor->id,
            'nama' => 'Surat Izin Praktik Ahli Teknologi Laboratorium Medik (SIP-ATLM)',
            'slug' => 'sip-atlm-wf-'.uniqid(),
            'estimasi_waktu' => '3 Hari Kerja',
            'masa_berlaku' => '5 Tahun',
            'biaya' => 0,
            'butuh_survey' => false,
            'butuh_rekomendasi' => true,
            'is_active' => true,
        ]);

        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $jenisIzinSip->id,
            'no_registrasi' => 'REG-WF-SIP-001',
            'slug' => 'reg-wf-sip-001',
            'nama_usaha' => 'RSUD Batang Sangir',
            'alamat_usaha' => 'Lubuk Gadang, Sangir',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Izin Terbit',
            'tanggal_pengajuan' => now(),
        ]);

        IzinTerbit::create([
            'permohonan_id' => $permohonan->id,
            'nomor_izin' => '446/0584/DPMPTSP/DPMPTSP-SIPATLM/IX/2026',
            'tanggal_terbit' => now(),
            'tanggal_expired' => now()->addYears(5),
            'isi_surat_terbit' => 'DRAFT',
            'ditandatangani_pada' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('openCetakModal', $permohonan->id)
            ->assertSet('isCetakModalOpen', true)
            ->assertSee('SURAT IZIN PRAKTIK')
            ->assertSee('Undang-Undang Republik Indonesia Nomor 17 Tahun 2023 Tentang Kesehatan')
            ->assertSee('Pas Photo')
            ->assertSee('Tembusan disampaikan Kepada Yth.:');
    }

    public function test_pemohon_can_edit_permohonan_data_when_diajukan(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinTanpaSurvey->id,
            'no_registrasi' => 'REG-WF-007',
            'slug' => 'reg-wf-007',
            'nama_usaha' => 'Toko Kelontong Lama',
            'alamat_usaha' => 'Jl. Pasar Lama No. 1',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('editPermohonanPemohon', $permohonan->id)
            ->assertSet('isPemohonEditMode', true)
            ->set('pemohon_nama_usaha', 'Toko Kelontong Baru Sejahtera')
            ->set('pemohon_alamat_usaha', 'Jl. Pasar Baru No. 99')
            ->set('pemohon_lokasi_izin', 'Solok Selatan Muara Labuh')
            ->call('savePemohonEdit', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Toko Kelontong Baru Sejahtera', $permohonan->nama_usaha);
        $this->assertEquals('Jl. Pasar Baru No. 99', $permohonan->alamat_usaha);
        $this->assertEquals('Solok Selatan Muara Labuh', $permohonan->lokasi_izin);
        $this->assertEquals('Diajukan', $permohonan->status);
    }

    public function test_pemohon_can_edit_and_upload_revised_documents_when_perlu_revisi(): void
    {
        Storage::fake('public');

        $syarat = SyaratDokumen::create([
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'nama' => 'KTP Pemohon Pembaruan',
            'is_required' => true,
            'urutan' => 1,
        ]);

        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-008',
            'slug' => 'reg-wf-008',
            'nama_usaha' => 'Bengkel Mobil',
            'alamat_usaha' => 'Jl. Lintas Padang Aro',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Perlu Revisi Dokumen',
            'catatan' => 'KTP tidak terbaca jelas, mohon unggah ulang.',
            'tanggal_pengajuan' => now(),
        ]);

        $file = UploadedFile::fake()->create('ktp_revisi.pdf', 300, 'application/pdf');

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('editPermohonanPemohon', $permohonan->id)
            ->assertSet('isPemohonEditMode', true)
            ->set('pemohon_nama_usaha', 'Bengkel Mobil Sejahtera')
            ->set('pemohon_alamat_usaha', 'Jl. Lintas Padang Aro Km 2')
            ->set('pemohon_lokasi_izin', 'Solok Selatan')
            ->set("pemohon_files.{$syarat->id}", $file)
            ->call('savePemohonEdit', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Bengkel Mobil Sejahtera', $permohonan->nama_usaha);
        $this->assertEquals('Diajukan', $permohonan->status); // Status reverts to Diajukan for admin review

        $this->assertDatabaseHas('dokumen_permohonan', [
            'permohonan_id' => $permohonan->id,
            'syarat_dokumen_id' => $syarat->id,
            'nama_file' => 'ktp_revisi.pdf',
        ]);

        $this->assertDatabaseHas('riwayat_permohonan', [
            'permohonan_id' => $permohonan->id,
            'status' => 'Diajukan',
        ]);
    }

    public function test_pemohon_cannot_edit_permohonan_after_admin_confirmation(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-009',
            'slug' => 'reg-wf-009',
            'nama_usaha' => 'Pabrik Pengolahan Sawit',
            'alamat_usaha' => 'Jl. Perkebunan',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Survei Lapangan', // Already confirmed and in survey stage
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('editPermohonanPemohon', $permohonan->id)
            ->assertDispatched('swal:alert')
            ->assertSet('isPemohonEditMode', false);
    }

    public function test_pemohon_can_cancel_permohonan_when_diajukan(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-010',
            'slug' => 'reg-wf-010',
            'nama_usaha' => 'Rencana Kafe Santai',
            'alamat_usaha' => 'Jl. Wisata',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('batalkanPermohonan', $permohonan->id, 'Usaha batal dilaksanakan.')
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Dibatalkan', $permohonan->status);
        $this->assertStringContainsString('Usaha batal dilaksanakan.', $permohonan->catatan);

        $this->assertDatabaseHas('riwayat_permohonan', [
            'permohonan_id' => $permohonan->id,
            'status' => 'Dibatalkan',
        ]);
    }

    public function test_pemohon_cannot_cancel_permohonan_after_admin_confirmation(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-011',
            'slug' => 'reg-wf-011',
            'nama_usaha' => 'Perusahaan Tambang Legal',
            'alamat_usaha' => 'Jl. Tambang',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Pengecekan Akhir', // Already past survey/confirmation
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->call('batalkanPermohonan', $permohonan->id)
            ->assertDispatched('swal:alert');

        $permohonan->refresh();
        $this->assertEquals('Pengecekan Akhir', $permohonan->status);
    }

    public function test_admin_can_view_surat_rekomendasi_teknis_modal(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-012',
            'slug' => 'reg-wf-012',
            'nama_usaha' => 'Pabrik Air Minum Sehat',
            'alamat_usaha' => 'Jl. Sumber Air Bersih No. 1',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Pengecekan Akhir',
            'tanggal_pengajuan' => now(),
        ]);

        RekomendasiTeknis::create([
            'permohonan_id' => $permohonan->id,
            'opd_id' => $this->opd->id,
            'nomor_rekomendasi' => '503/REK-WF/202610/0012',
            'tanggal_rekomendasi' => now(),
            'status' => 'Disetujui',
            'catatan' => 'Uji laboratorium dan debit air memenuhi standar teknis.',
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('openRekomendasiModal', $permohonan->id)
            ->assertSet('isRekomendasiModalOpen', true)
            ->assertSee('Surat Rekomendasi Teknis OPD')
            ->assertSee('503/REK-WF/202610/0012')
            ->assertSee('Pabrik Air Minum Sehat')
            ->call('closeRekomendasiModal')
            ->assertSet('isRekomendasiModalOpen', false);
    }

    public function test_admin_can_view_surat_keputusan_izin_modal(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzinSurvey->id,
            'no_registrasi' => 'REG-WF-013',
            'slug' => 'reg-wf-013',
            'nama_usaha' => 'Pusat Distribusi Beras Solsel',
            'alamat_usaha' => 'Jl. Pertanian Raya No. 7',
            'lokasi_izin' => 'Solok Selatan',
            'status' => 'Izin Terbit',
            'tanggal_pengajuan' => now(),
        ]);

        IzinTerbit::create([
            'permohonan_id' => $permohonan->id,
            'nomor_izin' => '503/DPMPTSP/SK/202610/0013',
            'tanggal_terbit' => now(),
            'tanggal_expired' => now()->addYears(5),
            'ditandatangani_pada' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(PermohonanIndex::class)
            ->call('openCetakModal', $permohonan->id)
            ->assertSet('isCetakModalOpen', true)
            ->assertSee('Surat Keputusan Izin Resmi')
            ->assertSee('503/DPMPTSP/SK/202610/0013')
            ->assertSee('Pusat Distribusi Beras Solsel')
            ->call('closeCetakModal')
            ->assertSet('isCetakModalOpen', false);
    }
}
