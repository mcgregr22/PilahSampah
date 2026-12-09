@props(['category'])

<div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
    <div class="relative flex h-40 items-center justify-center bg-stone-50 p-4">
        @if ($category->image_url)
            <img
                src="{{ $category->image_url }}"
                alt="{{ $category->name }}"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
            >
        @else
            <x-icon :name="$category->icon ?? 'recycle'" class="h-14 w-14 text-emerald-700" />
        @endif
        @if (isset($category->wastes_count))
            <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-xs">
                {{ $category->wastes_count }} jenis
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-2 flex items-center gap-2">
            <span
                class="inline-flex h-7 w-7 items-center justify-center rounded-lg"
                style="background-color: {{ $category->color }}; color: {{ $category->ink }}"
            >
                <x-icon :name="$category->icon ?? 'leaf'" class="h-4 w-4" />
            </span>
            <span class="text-xs font-semibold text-slate-500">{{ $category->bin_label }}</span>
        </div>

        <h3 class="text-lg font-bold text-slate-900">{{ $category->name }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">
            {{ \Illuminate\Support\Str::limit($category->description, 115) }}
        </p>

        <div class="mt-4 pt-2">
            <a
                href="{{ route('kategori.show', $category->slug) }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
            >
                Lihat detail kategori
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</div>
