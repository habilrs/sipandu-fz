<?php

namespace Tests\Feature;

use App\Livewire\Permohonan\PermohonanCreate;
use App\Livewire\Permohonan\PermohonanIndex;
use App\Models\DokumenPermohonan;
use App\Models\JenisIzin;
use App\Models\Opd;
use App\Models\Permohonan;
use App\Models\RiwayatPermohonan;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\SyaratDokumen;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PermohonanCreateTest extends TestCase
{
    protected User $pemohon;

    protected Role $pemohonRole;

    protected JenisIzin $jenisIzin;

    protected SyaratDokumen $syaratWajib;

    protected SyaratDokumen $syaratOpsional;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->pemohonRole = Role::firstOrCreate(['name' => 'Pemohon']);

        $this->pemohon = User::firstOrCreate(
            ['email' => 'pemohon.test@sipandu.go.id'],
            [
                'role_id' => $this->pemohonRole->id,
                'name' => 'Budi Pemohon Test',
                'nik' => '3201234567890001',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $sektor = Sektor::firstOrCreate(
            ['slug' => 'kesehatan-test'],
            ['nama' => 'Kesehatan Test', 'keterangan' => 'Sektor Kesehatan']
        );

        $opd = Opd::firstOrCreate(
            ['singkatan' => 'Dinkes-Test'],
            ['nama' => 'Dinas Kesehatan Test', 'alamat' => 'Jl. Kesehatan No. 1']
        );

        $this->jenisIzin = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'opd_id' => $opd->id,
            'nama' => 'Izin Praktik Bidan Mandiri',
            'slug' => 'izin-praktik-bidan-mandiri-test',
            'keterangan' => 'Pengujian izin praktik bidan',
            'estimasi_waktu' => '5 Hari Kerja',
            'masa_berlaku' => '5 Tahun',
            'biaya' => 0,
            'butuh_survey' => true,
            'butuh_rekomendasi' => true,
            'is_active' => true,
        ]);

        $this->syaratWajib = SyaratDokumen::create([
            'jenis_izin_id' => $this->jenisIzin->id,
            'nama' => 'Surat Tanda Registrasi (STR) Bidan',
            'keterangan' => 'Scan STR yang masih berlaku',
            'is_required' => true,
            'urutan' => 1,
        ]);

        $this->syaratOpsional = SyaratDokumen::create([
            'jenis_izin_id' => $this->jenisIzin->id,
            'nama' => 'Sertifikat Pelatihan Tambahan',
            'keterangan' => 'Jika ada',
            'is_required' => false,
            'urutan' => 2,
        ]);
    }

    /**
     * Unauthenticated user cannot access permohonan pages.
     */
    public function test_guest_is_redirected_from_permohonan(): void
    {
        $this->get(route('permohonan.index'))
            ->assertRedirect(route('login'));

        $this->get(route('permohonan.create'))
            ->assertRedirect(route('login'));
    }

    /**
     * Authenticated pemohon can view the wizard page.
     */
    public function test_pemohon_can_render_permohonan_create_page(): void
    {
        $this->actingAs($this->pemohon)
            ->get(route('permohonan.create'))
            ->assertOk()
            ->assertSeeLivewire(PermohonanCreate::class)
            ->assertSee('Permohonan Izin Baru')
            ->assertSee('Izin Praktik Bidan Mandiri');
    }

    /**
     * Step 1 validates required fields before proceeding.
     */
    public function test_step_1_validation_prevents_advancing_without_required_fields(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('currentStep', 1)
            ->set('jenis_izin_id', null)
            ->set('nama_usaha', '')
            ->set('alamat_usaha', '')
            ->call('nextStep')
            ->assertHasErrors(['jenis_izin_id', 'nama_usaha', 'alamat_usaha'])
            ->assertSet('currentStep', 1);
    }

    /**
     * Step 1 accepts applicant names containing letters and spaces.
     */
    public function test_step_1_accepts_applicant_name_with_letters_and_spaces(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_pemohon', 'Budi Santoso')
            ->set('nik_pemohon', '3201234567890001')
            ->set('telepon_pemohon', '081234567890')
            ->set('nama_usaha', 'Klinik Bidan Sehat')
            ->set('alamat_usaha', 'Jl. Merdeka No. 10')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('nama_pemohon', 'Budi Santoso')
            ->assertSet('currentStep', 2);
    }

    /**
     * Step 2 validates location details before proceeding.
     */
    public function test_step_2_validation_requires_location_and_coordinates(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_usaha', 'Klinik Bidan Sehat')
            ->set('alamat_usaha', 'Jl. Merdeka No. 10')
            ->set('currentStep', 2)
            ->set('lokasi_izin', '')
            ->set('latitude_izin', null)
            ->set('longitude_izin', null)
            ->call('nextStep')
            ->assertHasErrors(['lokasi_izin', 'latitude_izin', 'longitude_izin'])
            ->assertSet('currentStep', 2);
    }

    /**
     * Step 2 coordinate updates via map event and advances to Step 3.
     */
    public function test_step_2_updates_coordinates_and_advances_to_step_3(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_usaha', 'Klinik Bidan Sehat')
            ->set('alamat_usaha', 'Jl. Merdeka No. 10')
            ->set('currentStep', 2)
            ->set('lokasi_izin', 'Jl. Merdeka No. 10, Kel. Damai')
            ->call('updateCoordinates', -6.2088, 106.8456)
            ->assertSet('latitude_izin', -6.2088)
            ->assertSet('longitude_izin', 106.8456)
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('currentStep', 3);
    }

    /**
     * Step 2 automatically fills address when map sends reverse-geocoded address.
     */
    public function test_step_2_automatically_fills_address_when_coordinates_updated(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('currentStep', 2)
            ->call('updateCoordinates', -1.5833, 101.2500, 'Jl. Raya Padang Aro KM 3, Solok Selatan')
            ->assertSet('latitude_izin', -1.5833)
            ->assertSet('longitude_izin', 101.2500)
            ->assertSet('lokasi_izin', 'Jl. Raya Padang Aro KM 3, Solok Selatan');
    }

    /**
     * Step 2 reverse geocodes address automatically using OpenStreetMap Nominatim.
     */
    public function test_step_2_reverse_geocodes_address_via_server(): void
    {
        Http::fake([
            'https://nominatim.openstreetmap.org/reverse*' => Http::response([
                'display_name' => 'Nagari Pasir Talang, Kecamatan Sungai Pagu, Kabupaten Solok Selatan, Sumatera Barat',
            ], 200),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('currentStep', 2)
            ->set('latitude_izin', -1.5023)
            ->set('longitude_izin', 101.1234)
            ->call('reverseGeocodeLocation')
            ->assertSet('lokasi_izin', 'Nagari Pasir Talang, Kecamatan Sungai Pagu, Kabupaten Solok Selatan, Sumatera Barat');
    }

    /**
     * Lokasi izin has no default value and starts empty.
     */
    public function test_lokasi_izin_has_no_default_value(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->assertSet('lokasi_izin', '');
    }

    /**
     * Step 3 validates mandatory document uploads.
     */
    public function test_step_3_validates_mandatory_documents(): void
    {
        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_usaha', 'Klinik Bidan Sehat')
            ->set('alamat_usaha', 'Jl. Merdeka No. 10')
            ->set('lokasi_izin', 'Jl. Merdeka No. 10')
            ->set('latitude_izin', -6.2088)
            ->set('longitude_izin', 106.8456)
            ->set('currentStep', 3)
            ->call('nextStep')
            ->assertHasErrors(["uploadedFiles.{$this->syaratWajib->id}"])
            ->assertSet('currentStep', 3);
    }

    /**
     * Step 4 requires checking responsibility statement checkbox before submitting.
     */
    public function test_step_4_requires_responsibility_statement(): void
    {
        $dummyFile = UploadedFile::fake()->create('str-bidan.pdf', 300, 'application/pdf');

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_usaha', 'Klinik Bidan Sehat')
            ->set('alamat_usaha', 'Jl. Merdeka No. 10')
            ->set('lokasi_izin', 'Jl. Merdeka No. 10')
            ->set('latitude_izin', -6.2088)
            ->set('longitude_izin', 106.8456)
            ->set("uploadedFiles.{$this->syaratWajib->id}", $dummyFile)
            ->set('currentStep', 4)
            ->set('pernyataan_tanggung_jawab', false)
            ->call('submit')
            ->assertHasErrors(['pernyataan_tanggung_jawab']);
    }

    /**
     * Full flow submits successfully, creating records in DB and files in storage.
     */
    public function test_full_application_flow_submits_successfully(): void
    {
        $dummyFile = UploadedFile::fake()->create('str-bidan.pdf', 250, 'application/pdf');

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanCreate::class)
            ->set('jenis_izin_id', $this->jenisIzin->id)
            ->set('nama_usaha', 'Klinik Pratama Sehat')
            ->set('alamat_usaha', 'Jl. Diponegoro No. 45')
            ->set('lokasi_izin', 'Jl. Diponegoro No. 45, Kompleks Ruko Megah')
            ->set('latitude_izin', -6.175392)
            ->set('longitude_izin', 106.827153)
            ->set("uploadedFiles.{$this->syaratWajib->id}", $dummyFile)
            ->set('pernyataan_tanggung_jawab', true)
            ->set('currentStep', 4)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('permohonan.index'));

        // Assert Permohonan is created
        $permohonan = Permohonan::where('user_id', $this->pemohon->id)
            ->where('jenis_izin_id', $this->jenisIzin->id)
            ->first();

        $this->assertNotNull($permohonan);
        $this->assertStringStartsWith('REG-', $permohonan->no_registrasi);
        $this->assertEquals('Diajukan', $permohonan->status);
        $this->assertEquals('Klinik Pratama Sehat', $permohonan->nama_usaha);
        $this->assertEquals(-6.175392, (float) $permohonan->latitude_izin);
        $this->assertEquals(106.827153, (float) $permohonan->longitude_izin);

        // Assert DokumenPermohonan record and file exist
        $dokumen = DokumenPermohonan::where('permohonan_id', $permohonan->id)
            ->where('syarat_dokumen_id', $this->syaratWajib->id)
            ->first();

        $this->assertNotNull($dokumen);
        $this->assertEquals('str-bidan.pdf', $dokumen->nama_file);
        Storage::disk('local')->assertExists($dokumen->file_path);

        // Assert RiwayatPermohonan log exists
        $riwayat = RiwayatPermohonan::where('permohonan_id', $permohonan->id)
            ->where('user_id', $this->pemohon->id)
            ->first();

        $this->assertNotNull($riwayat);
        $this->assertEquals('Diajukan', $riwayat->status);
    }

    /**
     * PermohonanIndex displays list and allows opening detail modal.
     */
    public function test_permohonan_index_renders_and_shows_detail(): void
    {
        $permohonan = Permohonan::create([
            'user_id' => $this->pemohon->id,
            'jenis_izin_id' => $this->jenisIzin->id,
            'no_registrasi' => 'REG-20261002-0001',
            'slug' => 'reg-20261002-0001',
            'nama_usaha' => 'Usaha Indeks Test',
            'alamat_usaha' => 'Alamat Usaha Test',
            'lokasi_izin' => 'Lokasi Objek Test',
            'latitude_izin' => -6.2,
            'longitude_izin' => 106.8,
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        Livewire::actingAs($this->pemohon)
            ->test(PermohonanIndex::class)
            ->assertSee('REG-20261002-0001')
            ->assertSee('Usaha Indeks Test')
            ->call('showDetail', $permohonan->id)
            ->assertSet('isDetailModalOpen', true)
            ->assertSet('selectedPermohonanId', $permohonan->id)
            ->assertSee('Detail Permohonan Izin')
            ->call('closeDetailModal')
            ->assertSet('isDetailModalOpen', false);
    }
}
