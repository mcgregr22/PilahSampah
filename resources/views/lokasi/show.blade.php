@extends('layouts.app')
@section('title', $location->name)

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('lokasi.index') }}" class="hover:text-emerald-700">Lokasi Penyaluran</a>
        <span>/</span>
        <span class="font-semibold text-slate-800">{{ $location->name }}</span>
    </nav>

    @if (! $location->isVerified())
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            <strong>Status Data: {{ $location->isDemo() ? 'DATA DEMO' : 'BELUM DIVERIFIKASI' }}.</strong>
            Informasi alamat, jam operasional, dan jenis sampah yang diterima pada entri ini digunakan untuk demonstrasi aplikasi. Verifikasi kembali dengan pengelola lokal sebelum berkunjung.
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">
                        {{ $location->facility_type_label }}
                    </span>
                    @if ($location->isVerified())
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-900">
                            Terverifikasi {{ $location->verified_at?->format('d M Y') }}
                        </span>
                    @elseif ($location->isDemo())
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900">
                            DATA DEMO
                        </span>
                    @endif
                </div>

                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $location->name }}</h1>
                @if ($location->description)
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">{{ $location->description }}</p>
                @endif

                <dl class="mt-6 space-y-3 border-t border-slate-100 pt-5 text-sm">
                    <div class="flex items-start gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                        <div>
                            <dt class="font-semibold text-slate-800">Alamat Lengkap</dt>
                            <dd class="text-slate-600">{{ $location->address }}, {{ $location->city }}, {{ $location->province }}</dd>
                        </div>
                    </div>

                    @if ($location->operating_hours)
                        <div class="flex items-start gap-3">
                            <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                            <div>
                                <dt class="font-semibold text-slate-800">Jam Operasional</dt>
                                <dd class="text-slate-600">{{ $location->operating_hours }}</dd>
                            </div>
                        </div>
                    @endif

                    @if ($location->phone)
                        <div class="flex items-start gap-3">
                            <x-icon name="phone" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                            <div>
                                <dt class="font-semibold text-slate-800">Kontak</dt>
                                <dd class="text-slate-600">{{ $location->phone }}</dd>
                            </div>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="{{ $location->mapsUrl() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"
                    >
                        <x-icon name="navigation" class="h-4 w-4" />
                        Petunjuk Arah (Google Maps)
                    </a>
                    <a
                        href="{{ $location->openStreetMapUrl() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-50"
                    >
                        Lihat di OpenStreetMap
                    </a>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-lg font-bold text-slate-900">Jenis Sampah yang Diterima</h2>
                @if ($location->wastes->isEmpty())
                    <p class="mt-2 text-sm text-slate-600">Belum ada daftar sampah spesifik yang tercatat.</p>
                @else
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($location->wastes as $waste)
                            <a href="{{ route('sampah.show', $waste->slug) }}" class="rounded-2xl border border-slate-200 p-3.5 transition hover:border-emerald-300 hover:bg-emerald-50/40">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-slate-900">{{ $waste->name }}</span>
                                    @if ($waste->category)
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-bold" style="background-color: {{ $waste->category->color }}; color: {{ $waste->category->ink }}">
                                            {{ $waste->category->name }}
                                        </span>
                                    @endif
                                </div>
                                @if ($waste->pivot?->notes)
                                    <p class="mt-1 text-xs text-slate-500">{{ $waste->pivot->notes }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-3.5">
                    <h2 class="text-sm font-bold text-slate-900">Peta Titik Lokasi</h2>
                </div>
                @if ($location->hasCoordinates())
                    <div id="location-detail-map" class="h-80 w-full bg-stone-100"></div>
                @else
                    <div class="flex h-64 items-center justify-center p-6 text-center text-sm text-slate-500">
                        Koordinat peta belum tersedia untuk lokasi ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@if ($location->hasCoordinates())
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
    if (typeof window.L === 'undefined') return;
    const lat = {{ $location->latitude }};
    const lng = {{ $location->longitude }};
    const map = L.map('location-detail-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);
    L.marker([lat, lng]).addTo(map).bindPopup(@json($location->name)).openPopup();
})();
</script>
@endpush
@endif
