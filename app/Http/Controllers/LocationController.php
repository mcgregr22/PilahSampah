<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Location;
use App\Models\Waste;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $facilityType = $request->query('jenis');
        $kategoriSlug = $request->query('kategori');
        $wasteSlug = $request->query('sampah');

        $facilityTypes = config('pilah.facility_types', Location::FACILITY_TYPES);
        $categories = Category::orderBy('sort_order')->get();

        $selectedFacilityType = is_string($facilityType) && isset($facilityTypes[$facilityType]) ? $facilityType : null;
        $selectedCategory = is_string($kategoriSlug) ? $categories->firstWhere('slug', $kategoriSlug) : null;
        $selectedWaste = is_string($wasteSlug) ? Waste::where('slug', $wasteSlug)->first() : null;

        $query = Location::with('wastes.category')
            ->orderByRaw("CASE WHEN verification_status = 'verified' THEN 0 ELSE 1 END")
            ->orderBy('name');

        if ($q !== '') {
            $query->search($q);
        }

        if ($selectedFacilityType) {
            $query->where('facility_type', $selectedFacilityType);
        }

        if ($selectedWaste) {
            $query->whereHas('wastes', function ($w) use ($selectedWaste): void {
                $w->where('wastes.id', $selectedWaste->id);
            });
        } elseif ($selectedCategory) {
            $query->whereHas('wastes', function ($w) use ($selectedCategory): void {
                $w->where('wastes.category_id', $selectedCategory->id);
            });
        }

        $locations = $query->paginate(9)->withQueryString();

        $mapLocations = (clone $query)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn (Location $loc): array => [
                'id' => $loc->id,
                'name' => $loc->name,
                'slug' => $loc->slug,
                'facility_type' => $loc->facility_type_label,
                'address' => $loc->address,
                'city' => $loc->city,
                'province' => $loc->province,
                'lat' => $loc->latitude,
                'lng' => $loc->longitude,
                'operating_hours' => $loc->operating_hours,
                'verification_status' => $loc->verification_status,
                'url' => route('lokasi.show', $loc->slug),
                'maps_url' => $loc->mapsUrl(),
            ])
            ->values();

        return view('lokasi.index', [
            'locations' => $locations,
            'mapLocations' => $mapLocations,
            'facilityTypes' => $facilityTypes,
            'categories' => $categories,
            'q' => $q,
            'selectedFacilityType' => $selectedFacilityType,
            'selectedCategory' => $selectedCategory,
            'selectedWaste' => $selectedWaste,
        ]);
    }

    public function show(string $slug): View
    {
        $location = Location::with('wastes.category')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('lokasi.show', [
            'location' => $location,
        ]);
    }
}
