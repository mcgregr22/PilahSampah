<?php

namespace Tests\Feature;

use App\Models\ScanLog;
use App\Models\Waste;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScanFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_scan_page_loads_with_camera_upload_and_demo_controls(): void
    {
        $this->get('/scan')
            ->assertOk()
            ->assertSee('Buka Kamera Perangkat')
            ->assertSee('Unggah Gambar dari Perangkat')
            ->assertSee('SIMULASI / DEMONSTRASI');
    }

    public function test_scan_single_object_returns_waste_bin_and_guide_links(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => Http::response([
                'ok' => true,
                'model_task' => 'classify',
                'predictions' => [
                    ['class' => 'plastic_bottle', 'confidence' => 0.92, 'bbox' => null],
                    ['class' => 'plastic_cup', 'confidence' => 0.05, 'bbox' => null],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('botol.jpg', 300, 300),
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('is_demo', false)
            ->assertJsonPath('item.name', 'Botol plastik (PET)')
            ->assertJsonPath('item.bin.type', 'anorganik')
            ->assertJsonPath('item.bin.label', 'Bak Kuning (Anorganik / Daur Ulang)')
            ->assertJsonCount(1, 'detections');

        $this->assertDatabaseHas('scan_logs', [
            'predicted_class' => 'plastic_bottle',
            'scan_status' => 'ok',
        ]);
    }

    public function test_scan_multi_object_detection_returns_result_per_object(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => Http::response([
                'ok' => true,
                'model_task' => 'detect',
                'predictions' => [
                    ['class' => 'plastic_bottle', 'confidence' => 0.88, 'bbox' => [10, 20, 120, 220]],
                    ['class' => 'cardboard', 'confidence' => 0.81, 'bbox' => [130, 30, 290, 250]],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('campuran.jpg', 320, 320),
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonCount(2, 'detections')
            ->assertJsonPath('detections.0.item.bin.type', 'anorganik')
            ->assertJsonPath('detections.1.item.bin.type', 'kertas');
    }

    public function test_scan_below_min_confidence_returns_low_confidence_without_guessing(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => Http::response([
                'ok' => true,
                'model_task' => 'detect',
                'predictions' => [
                    ['class' => 'plastic_bottle', 'confidence' => 0.31, 'bbox' => [10, 10, 90, 90]],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('blur.jpg'),
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'low_confidence')
            ->assertJsonPath('item', null)
            ->assertJsonPath('detections.0.status', 'low_confidence')
            ->assertJsonPath('detections.0.item', null);
    }

    public function test_scan_unmapped_class_returns_safe_message_and_records_uncovered_data(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => Http::response([
                'ok' => true,
                'model_task' => 'detect',
                'predictions' => [
                    ['class' => 'aluminium_foil_unknown', 'confidence' => 0.87, 'bbox' => [5, 5, 100, 100]],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('unknown.jpg'),
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'unmapped_class')
            ->assertJsonPath('predicted_class', 'aluminium_foil_unknown')
            ->assertJsonPath('item', null);

        $this->assertDatabaseHas('scan_logs', [
            'predicted_class' => 'aluminium_foil_unknown',
            'predicted_item_id' => null,
            'scan_status' => 'unmapped_class',
        ]);

        $this->get('/metrik')
            ->assertOk()
            ->assertSee('aluminium_foil_unknown');
    }

    public function test_scan_handles_yolo_service_down_gracefully(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => fn () => throw new ConnectionException('Connection refused'),
        ]);

        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('botol.jpg'),
        ]);

        $response->assertStatus(503)
            ->assertJsonPath('status', 'service_down');
    }

    public function test_scan_demo_simulation_returns_transparent_demo_payload(): void
    {
        $waste = Waste::where('slug', 'baterai')->firstOrFail();

        $response = $this->postJson('/scan/demo', [
            'waste_id' => $waste->id,
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'demo')
            ->assertJsonPath('is_demo', true)
            ->assertJsonPath('item.slug', 'baterai')
            ->assertJsonPath('item.bin.type', 'b3');
    }

    public function test_scan_rejects_non_image_upload(): void
    {
        $response = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('image');
    }

    public function test_scan_feedback_records_accuracy_and_manual_correction(): void
    {
        Http::fake([
            '127.0.0.1:8001/predict' => Http::response([
                'ok' => true,
                'model_task' => 'classify',
                'predictions' => [
                    ['class' => 'plastic_bottle', 'confidence' => 0.90, 'bbox' => null],
                ],
            ], 200),
        ]);

        $scanRes = $this->postJson('/scan/predict', [
            'image' => UploadedFile::fake()->image('botol.jpg'),
        ])->assertOk();

        $logId = $scanRes->json('log_id');
        $otherWaste = Waste::where('slug', 'gelas-plastik')->firstOrFail();

        $this->postJson('/scan/feedback', [
            'log_id' => $logId,
            'correct' => false,
            'item_id' => $otherWaste->id,
        ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('item.id', $otherWaste->id)
            ->assertJsonPath('item.bin.type', 'anorganik');

        $log = ScanLog::findOrFail($logId);
        $this->assertFalse($log->was_correct);
        $this->assertSame($otherWaste->id, $log->final_item_id);
    }

    public function test_quiz_and_metrics_pages_work(): void
    {
        $this->get('/kuis/before')->assertOk()->assertSee('Kuis Sebelum Memakai Panduan');
        $this->get('/metrik')->assertOk()->assertSee('Metrik Eksperimen');
    }
}
