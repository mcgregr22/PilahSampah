@props(['location'])

<div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
    <div>
        <div class="flex flex-wrap items-start justify-between gap-2">
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                {{ $location->facility_type_label }}
            </span>

            @if ($location->isVerified())
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-900">
                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                    Terverifikasi
                </span>
            @elseif ($location->isDemo())
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">
                    DATA DEMO
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                    Belum Diverifikasi
                </span>
            @endif
        </div>

        <h3 class="mt-3 text-lg font-bold text-slate-900">
            <a href="{{ route('lokasi.show', $location->slug) }}" class="hover:text-emerald-700">
                {{ $location->name }}
            </a>
        </h3>

        <div class="mt-2 space-y-1.5 text-sm text-slate-600">
            <p class="flex items-start gap-2">
                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                <span>{{ $location->address }}, {{ $location->city }}, {{ $location->province }}</span>
            </p>
            @if ($location->operating_hours)
                <p class="flex items-center gap-2">
                    <x-icon name="clock" class="h-4 w-4 shrink-0 text-slate-400" />
                    <span>{{ $location->operating_hours }}</span>
                </p>
            @endif
            @if ($location->phone)
                <p class="flex items-center gap-2">
                    <x-icon name="phone" class="h-4 w-4 shrink-0 text-slate-400" />
                    <span>{{ $location->phone }}</span>
                </p>
            @endif
        </div>

        @if ($location->wastes->isNotEmpty())
            <div class="mt-4">
                <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">Menerima Sampah:</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($location->wastes->take(4) as $waste)
                        <span class="rounded-lg bg-stone-100 px-2 py-1 text-xs font-medium text-slate-700">
                            {{ $waste->name }}
                        </span>
                    @endforeach
                    @if ($location->wastes->count() > 4)
                        <span class="rounded-lg bg-stone-100 px-2 py-1 text-xs font-medium text-slate-500">
                            +{{ $location->wastes->count() - 4 }} lainnya
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <a
            href="{{ route('lokasi.show', $location->slug) }}"
            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-emerald-700 px-3.5 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
        >
            Detail Lokasi
        </a>
        <a
            href="{{ $location->mapsUrl() }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50"
        >
            <x-icon name="navigation" class="h-4 w-4 text-emerald-700" />
            Petunjuk Arah
        </a>
    </div>
</div>
