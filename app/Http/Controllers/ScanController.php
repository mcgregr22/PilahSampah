<?php

namespace App\Http\Controllers;

use App\Models\ScanLog;
use App\Models\Waste;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class ScanController extends Controller
{
    public function index(Request $request): View
    {
        $this->participantId($request);

        $wastes = Waste::with('category')
            ->orderBy('name')
            ->get();

        $demoSamples = Waste::with('category')
            ->whereIn('slug', ['botol-plastik', 'kardus-bersih', 'kaleng-minuman', 'kulit-buah-sayur', 'baterai', 'pembalut-popok'])
            ->orderBy('name')
            ->get();

        return view('scan', [
            'wastes' => $wastes,
            'demoSamples' => $demoSamples,
            'bins' => config('pilah.bins', []),
            'minConfidence' => (float) config('pilah.min_confidence', 0.5),
        ]);
    }

    public function health(): JsonResponse
    {
        $url = rtrim((string) config('pilah.yolo_url'), '/').'/health';
        $timeout = (int) config('pilah.yolo_health_timeout', 2);

        try {
            $res = Http::timeout($timeout)->get($url);
            if ($res->successful() && $res->json('ok') === true) {
                return response()->json([
                    'online' => true,
                    'task' => $res->json('task'),
                    'fallback' => (bool) $res->json('fallback', false),
                    'classes' => $res->json('classes', []),
                ]);
            }
        } catch (Throwable) {
            // Layanan belum aktif; kembalikan status offline secara transparan.
        }

        return response()->json([
            'online' => false,
            'message' => 'Model AI (YOLO) belum aktif saat ini. Anda dapat mencoba Mode Simulasi Demo atau mencari jenis sampah secara manual.',
        ]);
    }

    public function predict(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,bmp', 'max:5120'],
        ], [
            'image.required' => 'Silakan ambil foto atau unggah gambar terlebih dahulu.',
            'image.image' => 'File yang dipilih harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus JPG, PNG, WEBP, atau BMP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $file = $request->file('image');
        $realPath = $file?->getRealPath();
        if (! $file || ! $realPath || ! is_readable($realPath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'File gambar tidak dapat dibaca. Silakan ulangi pemilihan foto.',
            ], 422);
        }

        $started = microtime(true);
        $stream = fopen($realPath, 'r');

        try {
            $res = Http::timeout((int) config('pilah.yolo_timeout', 20))
                ->attach('file', $stream, $file->getClientOriginalName() ?: 'scan.jpg')
                ->post(rtrim((string) config('pilah.yolo_url'), '/').'/predict');
        } catch (ConnectionException) {
            return response()->json([
                'status' => 'service_down',
                'message' => 'Model klasifikasi AI belum tersedia/aktif di server lokal. Silakan gunakan Mode Simulasi Demo di bawah atau cari jenis sampah secara manual.',
            ], 503);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if ($res->failed()) {
            $detail = $res->json('detail');

            return response()->json([
                'status' => 'error',
                'message' => is_string($detail) && $detail !== ''
                    ? $detail
                    : 'Gambar gagal diproses oleh layanan klasifikasi. Silakan coba lagi atau cari jenis sampah secara manual.',
            ], 502);
        }

        $rawPredictions = $res->json('predictions');
        if (! is_array($rawPredictions)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Respons dari layanan klasifikasi tidak valid. Silakan cari secara manual.',
            ], 502);
        }

        $latency = (int) round((microtime(true) - $started) * 1000);
        $minConfidence = (float) config('pilah.min_confidence', 0.5);
        $modelTask = (string) $res->json('model_task', 'unknown');
        $isFallbackModel = (bool) $res->json('fallback', false);

        $isDetectionModel = $modelTask === 'detect'
            || collect($rawPredictions)->contains(fn (mixed $p): bool => is_array($p) && is_array($p['bbox'] ?? null));

        $activePredictions = $isDetectionModel ? $rawPredictions : array_slice($rawPredictions, 0, 1);

        $classes = collect($activePredictions)
            ->pluck('class')
            ->filter(fn (mixed $c): bool => is_string($c) && $c !== '')
            ->unique()
            ->values()
            ->all();

        $wastesByClass = $classes !== []
            ? Waste::with(['category', 'guides'])->whereIn('yolo_class', $classes)->get()->keyBy('yolo_class')
            : collect();

        $detections = [];
        $firstOkWaste = null;

        foreach ($activePredictions as $pred) {
            if (! is_array($pred)) {
                continue;
            }

            $class = isset($pred['class']) ? (string) $pred['class'] : null;
            $conf = isset($pred['confidence']) ? (float) $pred['confidence'] : null;
            $bbox = is_array($pred['bbox'] ?? null) ? $pred['bbox'] : null;

            $matchedWaste = $class !== null ? $wastesByClass->get($class) : null;

            if ($conf === null || $conf < $minConfidence) {
                $detStatus = 'low_confidence';
                $itemData = null;
            } elseif (! $matchedWaste) {
                $detStatus = 'unmapped_class';
                $itemData = null;
            } else {
                $detStatus = 'ok';
                $itemData = $this->wastePayload($matchedWaste);
                if (! $firstOkWaste) {
                    $firstOkWaste = $matchedWaste;
                }
            }

            $detections[] = [
                'class' => $class,
                'confidence' => $conf,
                'confidence_pct' => $conf !== null ? (int) round($conf * 100) : null,
                'bbox' => $bbox,
                'status' => $detStatus,
                'item' => $itemData,
            ];
        }

        $top = $detections[0] ?? null;
        $status = 'nothing_found';

        if ($detections !== []) {
            $hasOk = collect($detections)->contains(fn (array $d): bool => $d['status'] === 'ok');
            $hasUnmapped = collect($detections)->contains(fn (array $d): bool => $d['status'] === 'unmapped_class');

            if ($hasOk) {
                $status = 'ok';
            } elseif ($top && $top['status'] === 'low_confidence') {
                $status = 'low_confidence';
            } elseif ($hasUnmapped) {
                $status = 'unmapped_class';
            }
        }

        $logSummary = collect($detections)->map(fn (array $d): array => [
            'class' => $d['class'],
            'confidence' => $d['confidence'],
            'status' => $d['status'],
            'bbox' => $d['bbox'],
            'item_id' => $d['item']['id'] ?? null,
        ])->values()->all();

        $log = ScanLog::create([
            'participant_id' => $this->participantId($request),
            'predicted_class' => $top['class'] ?? null,
            'confidence' => $top['confidence'] ?? null,
            'predicted_item_id' => $firstOkWaste?->id,
            'scan_status' => $status,
            'detections' => $logSummary,
            'latency_ms' => $latency,
        ]);

        return response()->json([
            'status' => $status,
            'is_demo' => false,
            'is_fallback_model' => $isFallbackModel,
            'log_id' => $log->id,
            'confidence' => $top['confidence'] ?? null,
            'predicted_class' => $top['class'] ?? null,
            'min_confidence' => $minConfidence,
            'model_task' => $modelTask,
            'latency_ms' => $latency,
            'message' => $this->statusMessage($status, $top['class'] ?? null, count($detections)),
            'item' => $firstOkWaste ? $this->wastePayload($firstOkWaste) : null,
            'detections' => $detections,
        ]);
    }

    /**
     * Simulasi demonstrasi alur scan ketika model ML belum tersedia atau saat uji coba UI.
     * Tidak menghasilkan skor keyakinan AI palsu dan selalu diberi tanda is_demo=true.
     */
    public function simulateDemo(Request $request): JsonResponse
    {
        $data = $request->validate([
            'waste_id' => ['required', 'integer', 'exists:wastes,id'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,bmp', 'max:5120'],
        ], [
            'waste_id.required' => 'Pilih contoh jenis sampah untuk simulasi demo.',
            'waste_id.exists' => 'Contoh sampah yang dipilih tidak ditemukan.',
        ]);

        $waste = Waste::with(['category', 'guides'])->findOrFail($data['waste_id']);

        return response()->json([
            'status' => 'demo',
            'is_demo' => true,
            'message' => 'Hasil di bawah adalah SIMULASI DEMONSTRASI (bukan prediksi model AI nyata).',
            'item' => $this->wastePayload($waste),
        ]);
    }

    public function feedback(Request $request): JsonResponse
    {
        $data = $request->validate([
            'log_id' => ['required', 'integer', 'exists:scan_logs,id'],
            'correct' => ['required', 'boolean'],
            'item_id' => ['nullable', 'integer', 'exists:wastes,id'],
        ], [
            'log_id.required' => 'ID log scan wajib disertakan.',
            'correct.required' => 'Status kebenaran hasil scan wajib dipilih.',
            'item_id.exists' => 'Jenis sampah pilihan tidak ditemukan di database.',
        ]);

        $log = ScanLog::findOrFail($data['log_id']);
        abort_unless($log->participant_id === $this->participantId($request), 403);

        if (! $data['correct'] && empty($data['item_id'])) {
            return response()->json([
                'ok' => false,
                'message' => 'Pilih jenis sampah yang benar dari daftar terlebih dahulu.',
            ], 422);
        }

        $log->update([
            'was_correct' => (bool) $data['correct'],
            'final_item_id' => $data['correct'] ? $log->predicted_item_id : (int) $data['item_id'],
        ]);

        $final = $log->final_item_id ? Waste::with(['category', 'guides'])->find($log->final_item_id) : null;

        return response()->json([
            'ok' => true,
            'item' => $final ? $this->wastePayload($final) : null,
        ]);
    }

    private function statusMessage(string $status, ?string $predictedClass, int $detectionCount): string
    {
        return match ($status) {
            'ok' => $detectionCount > 1
                ? "Terdeteksi {$detectionCount} objek pada foto. Periksa kategori dan bak tujuan masing-masing."
                : 'Sampah berhasil dikenali. Periksa kategori, cara pemilahan, dan lokasi penyalurannya.',
            'low_confidence' => 'Model belum cukup yakin mengenali objek ini. Silakan cari jenis sampah secara manual.',
            'unmapped_class' => "Objek terdeteksi sebagai '{$predictedClass}', namun belum tersedia di basis data panduan. Silakan cari secara manual.",
            default => 'Identifikasi belum dapat dilakukan dengan jelas. Silakan foto ulang lebih dekat/terang atau cari jenis sampah secara manual.',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function wastePayload(Waste $waste): array
    {
        $category = $waste->category;
        $bin = $waste->bin_meta;
        $guide = $waste->guides->first();

        return [
            'id' => $waste->id,
            'slug' => $waste->slug,
            'name' => $waste->name,
            'description' => $waste->description,
            'category_slug' => $category?->slug ?? 'residu',
            'category_label' => $category?->name ?? 'Kategori',
            'color' => $category?->color ?? '#374151',
            'ink' => $category?->ink ?? '#ffffff',
            'recyclable' => $waste->recyclable,
            'needs_washing' => $waste->needs_washing,
            'instruction' => $waste->preparation_guide,
            'processing_guide' => $waste->processing_guide,
            'note' => $waste->note,
            'source' => $waste->source,
            'bin' => $bin,
            'url' => route('sampah.show', $waste->slug),
            'guide_url' => $guide ? route('panduan.show', $guide->slug) : route('panduan.index', ['kategori' => $category?->slug]),
            'location_url' => route('lokasi.index', ['sampah' => $waste->slug]),
        ];
    }
}
