<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('wastes')
            ->orderBy('sort_order')
            ->get();

        $bins = config('pilah.bins', []);

        return view('kategori.index', compact('categories', 'bins'));
    }

    public function show(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $recyclableFilter = $request->query('daur_ulang');

        $wasteQuery = $category->wastes()->with('category');
        if ($recyclableFilter === '1') {
            $wasteQuery->where('recyclable', true);
        } elseif ($recyclableFilter === '0') {
            $wasteQuery->where('recyclable', false);
        } else {
            $recyclableFilter = null;
        }

        $wastes = $wasteQuery->paginate(12)->withQueryString();
        $guides = $category->guides()->with('waste')->limit(4)->get();
        $bin = $category->bin_meta;

        return view('kategori.show', compact(
            'category',
            'wastes',
            'guides',
            'bin',
            'recyclableFilter'
        ));
    }
}
