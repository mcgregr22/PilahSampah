<?php

namespace Tests\Feature;

use App\Models\SearchLog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndGuideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_displays_hero_categories_guides_and_locations(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Kenali Sampahmu, Mulai Pilah dari Sekarang.');
        $response->assertSee('Sampah Organik');
        $response->assertSee('Sampah Anorganik');
        $response->assertSee('Sampah B3 (Bahan Berbahaya dan Beracun)');
        $response->assertSee('Sampah Residu');
        $response->assertSee('Cara Memilah Botol Plastik agar Bernilai Daur Ulang');
    }

    public function test_search_returns_matching_wastes_and_logs_participant(): void
    {
        $response = $this->get('/pencarian?q=botol');

        $response->assertOk();
        $response->assertSee('Botol plastik (PET)');
        $response->assertSee('Botol & toples kaca');

        $log = SearchLog::first();
        $this->assertNotNull($log);
        $this->assertSame('botol', $log->query);
        $this->assertGreaterThan(0, $log->results_count);
        $this->assertNotNull($log->participant_id);
    }

    public function test_home_query_parameter_redirects_to_search_results(): void
    {
        $response = $this->get('/?q=kardus');

        $response->assertOk();
        $response->assertSee('Kardus bersih & kering');
    }

    public function test_missing_search_shows_helpful_empty_state_and_logs_zero(): void
    {
        $response = $this->get('/pencarian?q=baranglangka123');

        $response->assertOk();
        $response->assertSee('Jenis sampah “baranglangka123” belum ditemukan');
        $response->assertSee('Jelajahi Kategori Sampah');

        $this->assertDatabaseHas('search_logs', [
            'query' => 'baranglangka123',
            'results_count' => 0,
        ]);
    }

    public function test_category_list_filter_and_waste_detail_pages_work(): void
    {
        $this->get('/kategori')
            ->assertOk()
            ->assertSee('Panduan Kode Warna Bak Sampah');

        $this->get('/kategori/organik')
            ->assertOk()
            ->assertSee('Sisa makanan')
            ->assertSee('Bak Hijau (Organik)');

        $this->get('/kategori/anorganik?daur_ulang=1')
            ->assertOk()
            ->assertSee('Botol plastik (PET)');

        $this->get('/sampah/botol-plastik')
            ->assertOk()
            ->assertSee('Botol plastik (PET)')
            ->assertSee('Karakteristik Sampah')
            ->assertSee('Cara Mempersiapkan, Memilah & Menyimpan', false)
            ->assertSee('Bank Sampah Hijau Lestari (DEMO)');
    }

    public function test_guides_index_and_detail_connect_to_related_waste(): void
    {
        $this->get('/panduan')
            ->assertOk()
            ->assertSee('Cara Memilah Botol Plastik agar Bernilai Daur Ulang');

        $this->get('/panduan/cara-menangani-baterai-bekas')
            ->assertOk()
            ->assertSee('Tips Keselamatan')
            ->assertSee('Lihat Detail Baterai bekas');
    }
}
