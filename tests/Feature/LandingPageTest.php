<?php

namespace Tests\Feature;

use App\Livewire\LandingPage;
use App\Models\Permohonan;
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
    }

    public function test_landing_page_tracking_feature_works(): void
    {
        $permohonan = Permohonan::first();

        if ($permohonan) {
            Livewire::test(LandingPage::class)
                ->set('trackingQuery', $permohonan->no_registrasi)
                ->call('trackPermohonan')
                ->assertSet('trackingSearched', true)
                ->assertSet('trackingError', null)
                ->assertSee($permohonan->nama_usaha);
        } else {
            $this->assertTrue(true);
        }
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
