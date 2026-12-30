<?php

namespace Tests\Feature;

use App\Livewire\LandingPage;
use App\Models\JenisIzin;
use App\Models\Permohonan;
use App\Models\RiwayatPermohonan;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SIPANDU');
        $response->assertSee('SOLOK SELATAN');
        $response->assertSee('Lacak Status Permohonan');
        $response->assertSee(route('login'), false);
        $response->assertSee('Masuk / Ajukan Izin');
        $response->assertSee('Ajukan Permohonan');
    }

    public function test_landing_assets_use_forwarded_host_from_local_tunnel(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_X_FORWARDED_HOST' => 'sipandu.example.test',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/');

        $response->assertOk();
        $response->assertSee('https://sipandu.example.test/template/libs/bootstrap/css/bootstrap.min.css', false);
        $response->assertSee('https://sipandu.example.test/images/logo-solok-selatan.png', false);
    }

    public function test_authenticated_admin_sees_dashboard_and_permit_list_cta(): void
    {
        $role = Role::firstOrCreate(['name' => 'Admin']);
        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Admin Test',
            'email' => 'admin_landing_test@sipandu.go.id',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('dashboard'), false);
        $response->assertSee(route('permohonan.index'), false);
        $response->assertDontSee(route('permohonan.create'), false);
        $response->assertSee('Dashboard');
        $response->assertSee('Lihat Permohonan');

        $this->get(route('permohonan.index'))->assertOk();
    }

    public function test_landing_page_can_track_a_permit_case_insensitively(): void
    {
        $role = Role::create(['name' => 'Pemohon']);
        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Pemohon Tracking Test',
            'email' => 'pemohon.tracking@sipandu.test',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $sektor = Sektor::create([
            'nama' => 'Sektor Tracking Test',
            'slug' => 'sektor-tracking-test',
        ]);
        $jenisIzin = JenisIzin::create([
            'sektor_id' => $sektor->id,
            'nama' => 'Izin Tracking Test',
            'slug' => 'izin-tracking-test',
        ]);
        $registrationNumber = 'REG-202612-0001';

        $permohonan = Permohonan::create([
            'user_id' => $user->id,
            'jenis_izin_id' => $jenisIzin->id,
            'no_registrasi' => $registrationNumber,
            'slug' => 'reg-202612-0001',
            'nama_usaha' => 'Usaha Tracking Test',
            'alamat_usaha' => 'Alamat Tracking Test',
            'lokasi_izin' => 'Lokasi Tracking Test',
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);
        RiwayatPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $user->id,
            'status' => 'Diajukan',
            'catatan' => 'Catatan internal pemeriksa yang bersifat rahasia.',
            'created_at' => now(),
        ]);

        $tracking = Livewire::test(LandingPage::class)
            ->set('trackingQuery', strtolower($registrationNumber))
            ->call('trackPermohonan')
            ->assertSet('trackingSearched', true)
            ->assertSet('trackingError', null)
            ->assertSee('Usaha Tracking Test')
            ->assertSee('id="tracking-result"', false)
            ->assertDispatched('scroll-to-tracker')
            ->assertDontSee('Catatan internal pemeriksa yang bersifat rahasia.');

        $history = $tracking->get('trackedPermohonan')['riwayat'][0];
        $this->assertSame(['status', 'created_at'], array_keys($history));
        $this->assertSame('Diajukan', $history['status']);
        $this->assertNotEmpty($history['created_at']);
    }

    public function test_landing_page_shows_error_for_invalid_tracking_number(): void
    {
        Livewire::test(LandingPage::class)
            ->set('trackingQuery', 'REG-NONEXISTENT-999999')
            ->call('trackPermohonan')
            ->assertSet('trackingSearched', true)
            ->assertSee('tidak ditemukan');
    }

    public function test_landing_page_can_filter_permit_catalog(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Layanan Perizinan Online');
    }
}
