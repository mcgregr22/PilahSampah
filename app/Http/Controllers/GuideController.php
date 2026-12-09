<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Guide;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriSlug = $request->query('kategori');

        $categories = Category::orderBy('sort_order')->get();
        $selectedCategory = is_string($kategoriSlug)
            ? $categories->firstWhere('slug', $kategoriSlug)
            : null;

        $query = Guide::with(['category', 'waste'])->orderByDesc('is_featured')->orderBy('title');

        if ($q !== '') {
            $escaped = addcslashes($q, '%_\\');
            $query->where(function ($w) use ($escaped): void {
                $w->where('title', 'like', "%{$escaped}%")
                    ->orWhere('description', 'like', "%{$escaped}%");
            });
        }

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory->id);
        }

        $guides = $query->paginate(9)->withQueryString();

        return view('panduan.index', compact('guides', 'categories', 'selectedCategory', 'q'));
    }

    public function show(string $slug): View
    {
        $guide = Guide::with(['category', 'waste.locations'])->where('slug', $slug)->firstOrFail();

        $otherGuides = Guide::with('category')
            ->where('id', '!=', $guide->id)
            ->orderByDesc('is_featured')
            ->limit(3)
            ->get();

        return view('panduan.show', compact('guide', 'otherGuides'));
    }
}
