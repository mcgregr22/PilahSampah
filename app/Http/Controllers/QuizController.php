<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\QuizAttempt;
use App\Models\Waste;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kuis "buang ke mana?" untuk mengukur akurasi memilah SEBELUM dan SESUDAH memakai panduan.
 */
class QuizController extends Controller
{
    private const QUESTIONS = 5;

    public function show(Request $request, string $phase): View
    {
        $this->checkPhase($phase);
        $pid = $this->participantId($request);

        $done = QuizAttempt::where('participant_id', $pid)->where('phase', $phase)->first();
        if ($done) {
            return $this->resultView($done);
        }

        $items = $this->questionItems($request, $phase);
        $categories = Category::orderBy('sort_order')->get();

        return view('quiz.show', [
            'phase' => $phase,
            'items' => $items,
            'categories' => $categories,
        ]);
    }

    public function submit(Request $request, string $phase): View
    {
        $this->checkPhase($phase);
        $pid = $this->participantId($request);

        $done = QuizAttempt::where('participant_id', $pid)->where('phase', $phase)->first();
        if ($done) {
            return $this->resultView($done);
        }

        $categories = Category::orderBy('sort_order')->get();
        $validSlugs = $categories->pluck('slug')->all();
        $items = $this->resolveSubmittedItems($request, $phase);

        $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'string', Rule::in($validSlugs)],
        ], [
            'answers.required' => 'Silakan jawab seluruh pertanyaan kuis terlebih dahulu.',
            'answers.*.in' => 'Pilihan kategori tidak valid.',
        ]);

        $given = $request->input('answers', []);
        $score = 0;
        $rows = [];

        foreach ($items as $item) {
            $picked = $given[$item->id] ?? null;
            $ok = $picked === $item->category?->slug;
            $score += $ok ? 1 : 0;
            $rows[] = [
                'item_id' => $item->id,
                'picked' => $picked,
                'correct' => $ok,
            ];
        }

        $attempt = QuizAttempt::create([
            'participant_id' => $pid,
            'phase' => $phase,
            'score' => $score,
            'total' => $items->count(),
            'answers' => $rows,
        ]);

        return $this->resultView($attempt);
    }

    private function resultView(QuizAttempt $attempt): View
    {
        $items = Waste::with('category')
            ->whereIn('id', collect($attempt->answers)->pluck('item_id'))
            ->get()
            ->keyBy('id');

        $categories = Category::orderBy('sort_order')->get()->keyBy('slug');

        return view('quiz.result', [
            'attempt' => $attempt,
            'items' => $items,
            'categories' => $categories,
        ]);
    }

    /**
     * @return Collection<int, Waste>
     */
    private function resolveSubmittedItems(Request $request, string $phase): Collection
    {
        $key = "quiz.items.{$phase}";
        $ids = $request->session()->get($key);

        if (! is_array($ids) || $ids === []) {
            $submittedIds = array_map('intval', array_keys((array) $request->input('answers', [])));
            if ($submittedIds !== []) {
                $ids = Waste::whereIn('id', $submittedIds)->limit(self::QUESTIONS)->pluck('id')->all();
                $request->session()->put($key, $ids);
            }
        }

        return $this->questionItems($request, $phase);
    }

    /**
     * @return Collection<int, Waste>
     */
    private function questionItems(Request $request, string $phase): Collection
    {
        $key = "quiz.items.{$phase}";
        if (! $request->session()->has($key)) {
            $other = $request->session()->get('quiz.items.'.($phase === 'before' ? 'after' : 'before'), []);
            $pool = Waste::whereNotIn('id', $other)->inRandomOrder()->limit(self::QUESTIONS)->pluck('id')->all();
            if (count($pool) < self::QUESTIONS) {
                $pool = Waste::inRandomOrder()->limit(self::QUESTIONS)->pluck('id')->all();
            }
            $request->session()->put($key, $pool);
        }

        $ids = (array) $request->session()->get($key, []);

        return Waste::with('category')
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Waste $i): int|false => array_search($i->id, $ids, true))
            ->values();
    }

    private function checkPhase(string $phase): void
    {
        abort_unless(in_array($phase, ['before', 'after'], true), 404);
    }
}
