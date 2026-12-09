@props(['guide'])

<article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
    <div class="flex h-40 items-center justify-center bg-emerald-50/60 p-4">
        @if ($guide->image_url)
            <img
                src="{{ $guide->image_url }}"
                alt="{{ $guide->title }}"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
            >
        @else
            <x-icon name="book-open" class="h-12 w-12 text-emerald-700" />
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        @if ($guide->category)
            <span
                class="mb-2 inline-flex w-fit items-center rounded-full px-2.5 py-0.5 text-xs font-bold"
                style="background-color: {{ $guide->category->color }}; color: {{ $guide->category->ink }}"
            >
                {{ $guide->category->name }}
            </span>
        @endif

        <h3 class="text-base font-bold text-slate-900 leading-snug">
            <a href="{{ route('panduan.show', $guide->slug) }}" class="hover:text-emerald-700">
                {{ $guide->title }}
            </a>
        </h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">
            {{ \Illuminate\Support\Str::limit($guide->description, 110) }}
        </p>

        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
            <span class="text-xs font-medium text-slate-500">{{ count($guide->steps ?? []) }} langkah</span>
            <a
                href="{{ route('panduan.show', $guide->slug) }}"
                class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900"
            >
                Baca panduan
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</article>
