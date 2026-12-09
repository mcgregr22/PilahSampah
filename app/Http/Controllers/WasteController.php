<?php

namespace App\Http\Controllers;

use App\Models\Waste;
use Illuminate\View\View;

class WasteController extends Controller
{
    public function show(string $slug): View
    {
        $waste = Waste::with([
            'category',
            'guides',
            'locations' => fn ($query) => $query
                ->orderByRaw("CASE WHEN verification_status = 'verified' THEN 0 ELSE 1 END")
                ->orderBy('name'),
        ])->where('slug', $slug)->firstOrFail();

        $relatedWastes = Waste::with('category')
            ->where('category_id', $waste->category_id)
            ->where('id', '!=', $waste->id)
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('sampah.show', [
            'waste' => $waste,
            'bin' => $waste->bin_meta,
            'relatedWastes' => $relatedWastes,
        ]);
    }
}
