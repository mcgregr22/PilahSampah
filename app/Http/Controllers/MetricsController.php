<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use App\Models\ScanLog;
use App\Models\SearchLog;
use Illuminate\View\View;

class MetricsController extends Controller
{
    public function index(): View
    {
        $attempts = QuizAttempt::all()->groupBy('participant_id');

        // Hanya peserta yang menyelesaikan KEDUA kuis yang dibandingkan.
        $pairs = $attempts->filter(fn ($g): bool => $g->contains('phase', 'before') && $g->contains('phase', 'after'));
        $acc = fn (QuizAttempt $a): float => $a->total ? $a->score / $a->total : 0.0;
        $before = $pairs->map(fn ($g): float => $acc($g->firstWhere('phase', 'before')));
        $after = $pairs->map(fn ($g): float => $acc($g->firstWhere('phase', 'after')));

        $quiz = [
            'participants' => $attempts->count(),
            'paired' => $pairs->count(),
            'before' => $before->count() ? $before->avg() : null,
            'after' => $after->count() ? $after->avg() : null,
        ];

        $judged = ScanLog::whereNotNull('was_correct');
        $scan = [
            'total' => ScanLog::count(),
            'judged' => (clone $judged)->count(),
            'correct' => (clone $judged)->where('was_correct', true)->count(),
            'latency' => ScanLog::avg('latency_ms'),
            'failures' => ScanLog::where('was_correct', false)->orderByDesc('id')->limit(10)->get(),
            'unmapped' => ScanLog::where('scan_status', 'unmapped_class')
                ->whereNotNull('predicted_class')
                ->selectRaw('predicted_class, count(*) as n, max(confidence) as max_conf')
                ->groupBy('predicted_class')
                ->orderByDesc('n')
                ->limit(10)
                ->get(),
        ];

        $searches = [
            'total' => SearchLog::count(),
            'missing' => SearchLog::where('results_count', 0)
                ->selectRaw('query, count(*) as n')
                ->groupBy('query')
                ->orderByDesc('n')
                ->limit(10)
                ->get(),
            'top' => SearchLog::where('results_count', '>', 0)
                ->selectRaw('query, count(*) as n')
                ->groupBy('query')
                ->orderByDesc('n')
                ->limit(10)
                ->get(),
        ];

        return view('metrik', compact('quiz', 'scan', 'searches') + ['target' => config('pilah.target_accuracy')]);
    }
}
