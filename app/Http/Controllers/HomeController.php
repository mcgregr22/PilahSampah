<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Guide;
use App\Models\Location;
use App\Models\SearchLog;
use App\Models\Waste;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            return $this->search($request);
        }

        $categories = Category::withCount('wastes')
            ->orderBy('sort_order')
            ->get();

        $featuredGuides = Guide::with(['waste', 'category'])
            ->where('is_featured', true)
            ->latest()
            ->limit(4)
            ->get();

        $featuredLocations = Location::with('wastes')
            ->orderByRaw("CASE WHEN verification_status = 'verified' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->limit(3)
            ->get();

        $sampleWastes = Waste::with('category')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $bins = config('pilah.bins', []);

        return view('home', compact(
            'categories',
            'featuredGuides',
            'featuredLocations',
            'sampleWastes',
            'bins'
        ));
    }

    public function search(Request $request): View
    {
        $participantId = $this->participantId($request);
        $q = trim((string) $request->query('q', ''));
        $kategoriSlug = $request->query('kategori');

        $categories = Category::orderBy('sort_order')->get();
        $selectedCategory = is_string($kategoriSlug)
            ? $categories->firstWhere('slug', $kategoriSlug)
            : null;

        $query = Waste::with('category')->orderBy('name');

        if ($q !== '') {
            $query->search($q);
        }

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory->id);
        }

        $wastes = $query->paginate(12)->withQueryString();

        if ($q !== '') {
            SearchLog::create([
                'participant_id' => $participantId,
                'query' => mb_strtolower(mb_substr($q, 0, 100)),
                'results_count' => $wastes->total(),
            ]);
        }

        $suggestedKeywords = ['Botol plastik', 'Kardus', 'Kaleng minuman', 'Kulit pisang', 'Baterai'];

        return view('search', [
            'wastes' => $wastes,
            'q' => $q,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'suggestedKeywords' => $suggestedKeywords,
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'categoryCount' => Category::count(),
            'wasteCount' => Waste::count(),
            'guideCount' => Guide::count(),
            'locationCount' => Location::count(),
        ]);
    }
}
