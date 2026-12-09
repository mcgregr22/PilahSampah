@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <nav class="mb-6 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('kategori.index') }}" class="hover:text-emerald-700">Kategori Sampah</a>
        <span class="mx-2">/</span>
        <span class="font-semibold text-slate-800">{{ $category->name }}</span>
    </nav>

    {{-- Header Kategori --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="grid items-center gap-6 p-6 sm:p-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold"
                    style="background-color: {{ $category->color }}; color: {{ $category->ink }}"
                >
                    <x-icon :name="$category->icon ?? 'leaf'" class="h-3.5 w-3.5" />
                    {{ $category->bin_label }}
                </span>

                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $category->name }}</h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">{{ $category->description }}</p>

                @if ($category->characteristics)
                    <div class="mt-5 rounded-2xl bg-stone-50 p-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Karakteristik Umum</h2>
                        <p class="mt-1 text-sm text-slate-700">{{ $category->characteristics }}</p>
                    </div>
                @endif

                @if ($bin)
                    <div
                        class="mt-4 rounded-2xl p-4"
                        style="background-color: {{ $bin['color'] }}; color: {{ $bin['ink'] }}"
                    >
                        <p class="text-xs font-bold uppercase tracking-wider opacity-85">Bak Tujuan Utama</p>
                        <p class="mt-0.5 text-lg font-bold">{{ $bin['label'] }}</p>
                        <p class="mt-1 text-xs opacity-90">{{ $bin['description'] ?? '' }}</p>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-center rounded-2xl bg-stone-50 p-6 lg:col-span-4">
                @if ($category->image_url)
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-44 w-full object-contain">
                @endif
            </div>
        </div>
    </div>

    {{-- Daftar Sampah dalam Kategori --}}
    <div class="mt-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Jenis Sampah ({{ $wastes->total() }})</h2>
            <p class="mt-1 text-sm text-slate-600">Pilih jenis sampah untuk mempelajari langkah pembersihan, penyimpanan, dan penyaluran.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('kategori.show', $category->slug) }}"
                @class([
                    'rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                    'bg-emerald-700 text-white' => $recyclableFilter === null,
                    'border border-slate-200 bg-white text-slate-700 hover:bg-stone-50' => $recyclableFilter !== null,
                ])
            >
                Semua
            </a>
            <a
                href="{{ route('kategori.show', [$category->slug, 'daur_ulang' => '1']) }}"
                @class([
                    'rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                    'bg-emerald-700 text-white' => $recyclableFilter === '1',
                    'border border-slate-200 bg-white text-slate-700 hover:bg-stone-50' => $recyclableFilter !== '1',
                ])
            >
                Dapat Didaur Ulang
            </a>
            <a
                href="{{ route('kategori.show', [$category->slug, 'daur_ulang' => '0']) }}"
                @class([
                    'rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                    'bg-emerald-700 text-white' => $recyclableFilter === '0',
                    'border border-slate-200 bg-white text-slate-700 hover:bg-stone-50' => $recyclableFilter !== '0',
                ])
            >
                Penanganan Khusus / Residu
            </a>
        </div>
    </div>

    @if ($wastes->isEmpty())
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-8 text-center">
            <p class="text-sm text-slate-600">Belum ada jenis sampah yang sesuai dengan filter ini.</p>
            <a href="{{ route('kategori.show', $category->slug) }}" class="mt-3 inline-block text-sm font-semibold text-emerald-700 hover:underline">
                Tampilkan semua di kategori {{ $category->name }}
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($wastes as $waste)
                <x-waste-card :waste="$waste" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $wastes->links() }}
        </div>
    @endif

    @if ($guides->isNotEmpty())
        <section class="mt-14">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900">Panduan Pemilahan Terkait</h2>
                <a href="{{ route('panduan.index', ['kategori' => $category->slug]) }}" class="text-sm font-semibold text-emerald-700 hover:underline">
                    Lihat semua panduan
                </a>
            </div>
            <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($guides as $guide)
                    <x-guide-card :guide="$guide" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
