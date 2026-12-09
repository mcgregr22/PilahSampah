@extends('layouts.app')
@section('title', 'Lokasi Penyaluran Sampah')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <div class="max-w-3xl">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
            <x-icon name="map-pin" class="h-3.5 w-3.5" />
            Peta & Direktori Penyaluran
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Lokasi Penyaluran Sampah</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Cari bank sampah, tempat pengumpulan daur ulang, titik penampungan B3, atau rumah kompos secara manual berdasarkan nama atau wilayah tanpa perlu mengaktifkan GPS.
        </p>
    </div>

    {{-- Peringatan Transparan Data Demo --}}
    @if ($locations->contains(fn ($loc) => ! $loc->isVerified()))
        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            <strong>Pemberitahuan Data Demonstrasi:</strong> Sebagian atau seluruh titik lokasi yang ditampilkan berstatus <strong>DATA DEMO</strong> (contoh awal untuk demonstrasi sistem) dan belum diverifikasi sebagai lokasi operasional nyata. Pastikan mengecek pengelola fasilitas setempat sebelum menyalurkan sampah.
        </div>
    @endif

    {{-- Pencarian & Filter Manual --}}
    <form action="{{ route('lokasi.index') }}" method="get" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-12" role="search">
        <div class="relative md:col-span-5">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 h-5 w-5 text-slate-400" />
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama lokasi, alamat, kota, atau provinsi..."
                aria-label="Cari lokasi berdasarkan nama atau wilayah"
                class="w-full rounded-xl border border-slate-200 bg-stone-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 focus:border-emerald-600 focus:bg-white focus:outline-none"
            >
        </div>

        <div class="md:col-span-3">
            <select name="jenis" aria-label="Filter jenis fasilitas" class="w-full rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2.5 text-sm text-slate-800">
                <option value="">Semua Jenis Fasilitas</option>
                @foreach ($facilityTypes as $typeKey => $typeLabel)
                    <option value="{{ $typeKey }}" @selected($selectedFacilityType === $typeKey)>{{ $typeLabel }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <select name="kategori" aria-label="Filter kategori sampah yang diterima" class="w-full rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2.5 text-sm text-slate-800">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected($selectedCategory?->id === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2 md:col-span-2">
            <button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                Cari Lokasi
            </button>
        </div>
    </form>

    @if ($selectedWaste || $selectedCategory || $selectedFacilityType || $q !== '')
        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-600">
            <span>Filter aktif:</span>
            @if ($selectedWaste)
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-900">Sampah: {{ $selectedWaste->name }}</span>
            @endif
            @if ($selectedCategory)
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-900">Kategori: {{ $selectedCategory->name }}</span>
            @endif
            @if ($selectedFacilityType)
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-900">Fasilitas: {{ $facilityTypes[$selectedFacilityType] }}</span>
            @endif
            <a href="{{ route('lokasi.index') }}" class="font-semibold text-emerald-700 hover:underline">Reset semua filter</a>
        </div>
    @endif

    {{-- Peta Interaktif Leaflet + OpenStreetMap --}}
    <section class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3.5">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Peta Lokasi Penyaluran (OpenStreetMap)</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $mapLocations->count() }} titik dengan koordinat peta yang valid.</p>
            </div>
        </div>
        <div id="locations-map" class="h-80 w-full bg-stone-100 sm:h-96">
            <div id="map-fallback" class="flex h-full items-center justify-center p-6 text-center text-sm text-slate-500">
                Memuat peta interaktif OpenStreetMap...
            </div>
        </div>
    </section>

    {{-- Daftar Lokasi --}}
    <section class="mt-8">
        <h2 class="text-xl font-bold text-slate-900">Daftar Fasilitas ({{ $locations->total() }})</h2>

        @if ($locations->isEmpty())
            <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-8 text-center">
                <p class="text-sm text-slate-600">Tidak ada lokasi penyaluran yang cocok dengan pencarian atau filter Anda.</p>
                <a href="{{ route('lokasi.index') }}" class="mt-3 inline-block text-sm font-semibold text-emerald-700 hover:underline">
                    Tampilkan semua lokasi
                </a>
            </div>
        @else
            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($locations as $location)
                    <x-location-card :location="$location" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $locations->links() }}
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
    const mapContainer = document.getElementById('locations-map');
    const fallbackEl = document.getElementById('map-fallback');
    const points = @json($mapLocations);

    if (typeof window.L === 'undefined') {
        if (fallbackEl) {
            fallbackEl.textContent = 'Peta OpenStreetMap tidak dapat dimuat saat offline. Anda tetap dapat melihat daftar lokasi dan membuka tautan petunjuk arah.';
        }
        return;
    }

    if (fallbackEl) {
        fallbackEl.remove();
    }

    const defaultCenter = points.length > 0 ? [points[0].lat, points[0].lng] : [-6.914744, 107.60981];
    const map = L.map(mapContainer).setView(defaultCenter, points.length > 1 ? 6 : 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const bounds = [];

    points.forEach((loc) => {
        if (loc.lat == null || loc.lng == null) return;
        const marker = L.marker([loc.lat, loc.lng]).addTo(map);
        const statusLabel = loc.verification_status === 'verified' ? 'Terverifikasi' : 'DATA DEMO';
        marker.bindPopup(`
            <div style="min-width:190px;font-family:sans-serif">
                <div style="font-size:11px;font-weight:700;color:#047857">${loc.facility_type} · ${statusLabel}</div>
                <div style="font-size:14px;font-weight:700;margin:4px 0">${loc.name}</div>
                <div style="font-size:12px;color:#475569;margin-bottom:8px">${loc.address}, ${loc.city}</div>
                <a href="${loc.url}" style="font-size:12px;font-weight:700;color:#047857;text-decoration:underline">Lihat Detail</a>
                &nbsp;·&nbsp;
                <a href="${loc.maps_url}" target="_blank" rel="noopener" style="font-size:12px;font-weight:600;color:#0f172a;text-decoration:underline">Petunjuk Arah</a>
            </div>
        `);
        bounds.push([loc.lat, loc.lng]);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [35, 35] });
    }
})();
</script>
@endpush
