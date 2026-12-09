<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationAndAboutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_locations_page_lists_demo_locations_and_map_coordinates(): void
    {
        $response = $this->get('/lokasi');

        $response->assertOk();
        $response->assertSee('Lokasi Penyaluran Sampah');
        $response->assertSee('DATA DEMO');
        $response->assertSee('Bank Sampah Hijau Lestari (DEMO)');
        $response->assertSee('Peta Lokasi Penyaluran (OpenStreetMap)');
    }

    public function test_locations_can_be_filtered_by_city_and_facility_type(): void
    {
        $response = $this->get('/lokasi?q=Bandung&jenis=bank_sampah');

        $response->assertOk();
        $response->assertSee('Bank Sampah Hijau Lestari (DEMO)');
        $response->assertDontSee('Rumah Kompos & TPS 3R Warga (DEMO)', false);
    }

    public function test_location_detail_page_displays_accepted_wastes_and_directions(): void
    {
        $response = $this->get('/lokasi/bank-sampah-hijau-lestari-demo');

        $response->assertOk();
        $response->assertSee('Bank Sampah Hijau Lestari (DEMO)');
        $response->assertSee('Botol plastik (PET)');
        $response->assertSee('Petunjuk Arah (Google Maps)');
    }

    public function test_about_page_is_accessible_and_displays_key_information(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertOk();
        $response->assertSee('Membantu Masyarakat Memilah Sampah Tanpa Bingung');
        $response->assertSee('Latar Belakang Pengembangan');
        $response->assertSee('Sumber Informasi Edukasi');
    }
}
