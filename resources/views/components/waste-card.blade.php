@props(['waste'])
@php
    $bin = $waste->bin_meta;
    $category = $waste->category;
@endphp

<div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
    <div class="relative flex h-36 items-center justify-center bg-stone-50 p-3">
        @if ($waste->image_url)
            <img
                src="{{ $waste->image_url }}"
                alt="{{ $waste->name }}"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
            >
        @else
            <x-icon name="recycle" class="h-12 w-12 text-emerald-700" />
        @endif
        <span
            class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-xs font-bold shadow-xs"
            style="background-color: {{ $category?->color ?? '#374151' }}; color: {{ $category?->ink ?? '#ffffff' }}"
        >
            {{ $category?->name ?? 'Kategori' }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-2 flex flex-wrap items-center gap-2">
            <span
                class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold"
                style="background-color: {{ $bin['color'] }}; color: {{ $bin['ink'] }}"
            >
                {{ $bin['label'] }}
            </span>
            <span @class([
                'inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold',
                'bg-emerald-50 text-emerald-800' => $waste->recyclable,
                'bg-slate-100 text-slate-600' => ! $waste->recyclable,
            ])>
                {{ $waste->recyclable ? 'Dapat Didaur Ulang' : 'Tidak Didaur Ulang Umum' }}
            </span>
        </div>

        <h3 class="text-base font-bold text-slate-900">
            <a href="{{ route('sampah.show', $waste->slug) }}" class="hover:text-emerald-700">
                {{ $waste->name }}
            </a>
        </h3>
        <p class="mt-1.5 flex-1 text-sm leading-relaxed text-slate-600">
            {{ \Illuminate\Support\Str::limit($waste->description, 100) }}
        </p>

        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
            <a
                href="{{ route('sampah.show', $waste->slug) }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
            >
                Pelajari cara pilah
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</div>
