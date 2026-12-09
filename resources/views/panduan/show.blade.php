@extends('layouts.app')
@section('title', $guide->title)

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('panduan.index') }}" class="hover:text-emerald-700">Panduan Pemilahan</a>
        <span class="mx-1">/</span>
        <span class="font-semibold text-slate-800">{{ $guide->title }}</span>
    </nav>

    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex h-60 items-center justify-center bg-emerald-50/70 p-6">
            @if ($guide->image_url)
                <img src="{{ $guide->image_url }}" alt="{{ $guide->title }}" class="h-full w-full object-contain">
            @else
                <x-icon name="book-open" class="h-16 w-16 text-emerald-700" />
            @endif
        </div>

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-2">
                @if ($guide->category)
                    <a
                        href="{{ route('kategori.show', $guide->category->slug) }}"
                        class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold"
                        style="background-color: {{ $guide->category->color }}; color: {{ $guide->category->ink }}"
                    >
                        {{ $guide->category->name }}
                    </a>
                @endif
                @if ($guide->waste)
                    <a
                        href="{{ route('sampah.show', $guide->waste->slug) }}"
                        class="inline-flex items-center rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-stone-200"
                    >
                        Terkait: {{ $guide->waste->name }}
                    </a>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $guide->title }}</h1>
            <p class="mt-3 text-base leading-relaxed text-slate-600">{{ $guide->description }}</p>

            @if (! empty($guide->materials))
                <section class="mt-8 rounded-2xl border border-slate-100 bg-stone-50 p-5">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">Alat & Bahan yang Dibutuhkan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700">
                        @foreach ($guide->materials as $material)
                            <li class="flex items-start gap-2.5">
                                <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                                <span>{{ $material }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="mt-8">
                <h2 class="text-lg font-bold text-slate-900">Langkah-Langkah Pemilahan</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ($guide->steps ?? [] as $step)
                        <li class="flex items-start gap-3.5 rounded-2xl border border-slate-100 bg-white p-4 shadow-2xs">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white">
                                {{ $loop->iteration }}
                            </span>
                            <p class="text-sm leading-relaxed text-slate-700">{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            @if ($guide->safety_tips)
                <section class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <x-icon name="shield-alert" class="mt-0.5 h-5 w-5 shrink-0 text-amber-700" />
                        <div>
                            <h2 class="text-sm font-bold text-amber-900">Tips Keselamatan</h2>
                            <p class="mt-1 text-sm leading-relaxed text-amber-900/90">{{ $guide->safety_tips }}</p>
                        </div>
                    </div>
                </section>
            @endif

            @if ($guide->waste)
                <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
                    <a
                        href="{{ route('sampah.show', $guide->waste->slug) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800"
                    >
                        Lihat Detail {{ $guide->waste->name }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a
                        href="{{ route('lokasi.index', ['sampah' => $guide->waste->slug]) }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-stone-50"
                    >
                        <x-icon name="map-pin" class="h-4 w-4 text-emerald-700" />
                        Cari Lokasi Penyaluran
                    </a>
                </div>
            @endif
        </div>
    </article>

    @if ($otherGuides->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Panduan Lainnya</h2>
            <div class="mt-5 grid gap-6 sm:grid-cols-3">
                @foreach ($otherGuides as $other)
                    <x-guide-card :guide="$other" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
