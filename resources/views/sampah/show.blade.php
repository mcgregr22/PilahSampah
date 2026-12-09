@extends('layouts.app')
@section('title', $waste->name)

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
        <span>/</span>
        @if ($waste->category)
            <a href="{{ route('kategori.show', $waste->category->slug) }}" class="hover:text-emerald-700">{{ $waste->category->name }}</a>
            <span>/</span>
        @endif
        <span class="font-semibold text-slate-800">{{ $waste->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Kolom Kiri: Gambar & Status --}}
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-64 items-center justify-center rounded-2xl bg-stone-50 p-4">
                    @if ($waste->image_url)
                        <img src="{{ $waste->image_url }}" alt="{{ $waste->name }}" class="h-full w-full object-contain">
                    @else
                        <x-icon name="recycle" class="h-20 w-20 text-emerald-700" />
                    @endif
                </div>

                {{-- Bak Tujuan --}}
                <div
                    class="mt-5 rounded-2xl p-5"
                    style="background-color: {{ $bin['color'] }}; color: {{ $bin['ink'] }}"
                >
                    <p class="text-xs font-bold uppercase tracking-wider opacity-85">Harus Dibuang / Disalurkan Ke</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $bin['label'] }}</p>
                    <p class="mt-1 text-xs font-semibold opacity-90">Warna Bak: {{ $bin['color_name'] }}</p>
                    @if (! empty($bin['note']))
                        <p class="mt-2 text-xs leading-relaxed opacity-90">{{ $bin['note'] }}</p>
                    @endif
                </div>

                {{-- Tombol Aksi Utama --}}
                <div class="mt-5 grid gap-2.5">
                    @if ($waste->guides->isNotEmpty())
                        <a
                            href="{{ route('panduan.show', $waste->guides->first()->slug) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800"
                        >
                            <x-icon name="book-open" class="h-4 w-4" />
                            Lihat Panduan Pemilahan Lengkap
                        </a>
                    @else
                        <a
                            href="{{ route('panduan.index', ['kategori' => $waste->category?->slug]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800"
                        >
                            <x-icon name="book-open" class="h-4 w-4" />
                            Lihat Panduan Kategori Ini
                        </a>
                    @endif

                    <a
                        href="{{ route('lokasi.index', ['sampah' => $waste->slug]) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-700 bg-white px-4 py-3 text-sm font-bold text-emerald-800 hover:bg-emerald-50"
                    >
                        <x-icon name="map-pin" class="h-4 w-4" />
                        Cari Lokasi Penyaluran
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Lengkap --}}
        <div class="space-y-6 lg:col-span-7">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($waste->category)
                        <a
                            href="{{ route('kategori.show', $waste->category->slug) }}"
                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold"
                            style="background-color: {{ $waste->category->color }}; color: {{ $waste->category->ink }}"
                        >
                            {{ $waste->category->name }}
                        </a>
                    @endif

                    <span @class([
                        'inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-bold',
                        'bg-emerald-100 text-emerald-900' => $waste->recyclable,
                        'bg-slate-100 text-slate-700' => ! $waste->recyclable,
                    ])>
                        <x-icon :name="$waste->recyclable ? 'check-circle' : 'alert-triangle'" class="h-3.5 w-3.5" />
                        {{ $waste->recyclable ? 'Dapat Didaur Ulang' : 'Tidak Didaur Ulang Secara Umum' }}
                    </span>

                    <span @class([
                        'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-sky-50 text-sky-800' => $waste->needs_washing,
                        'bg-stone-100 text-slate-600' => ! $waste->needs_washing,
                    ])>
                        {{ $waste->needs_washing ? 'Perlu Dibilas Sebelum Disimpan' : 'Tidak Perlu Dicuci' }}
                    </span>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ $waste->name }}</h1>
                <p class="mt-3 text-base leading-relaxed text-slate-600">{{ $waste->description }}</p>

                <div class="mt-6 space-y-5">
                    <div class="rounded-2xl border border-slate-100 bg-stone-50 p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">Karakteristik Sampah</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $waste->characteristics }}</p>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-emerald-900">
                            Cara Mempersiapkan, Memilah & Menyimpan
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $waste->preparation_guide }}</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-slate-800">
                            Cara Pengolahan atau Penyaluran
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $waste->processing_guide }}</p>
                    </div>

                    @if ($waste->note)
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <strong>Catatan Penting:</strong> {{ $waste->note }}
                        </div>
                    @endif

                    @if ($waste->source)
                        <p class="text-xs text-slate-500">
                            Sumber acuan edukasi: {{ $waste->source }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- Rekomendasi Lokasi Penyaluran --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-xl font-bold text-slate-900">Rekomendasi Lokasi Penyaluran</h2>
                    <a href="{{ route('lokasi.index', ['sampah' => $waste->slug]) }}" class="text-sm font-semibold text-emerald-700 hover:underline">
                        Lihat di peta interaktif
                    </a>
                </div>

                @if ($waste->locations->isEmpty())
                    <p class="mt-3 text-sm text-slate-600">
                        Belum ada titik penyaluran khusus yang tercatat untuk jenis sampah ini. Perhatikan panduan bak tujuan di atas agar tidak mencemari sampah daur ulang lain.
                    </p>
                @else
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs text-amber-900">
                        Lokasi bertanda <strong>DATA DEMO</strong> merupakan contoh demonstrasi dan bukan rekomendasi lokasi nyata.
                    </div>

                    <div class="mt-4 grid gap-4">
                        @foreach ($waste->locations as $location)
                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 p-4 sm:flex-row sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('lokasi.show', $location->slug) }}" class="font-bold text-slate-900 hover:text-emerald-700">
                                            {{ $location->name }}
                                        </a>
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-900">
                                            {{ $location->isVerified() ? 'Terverifikasi' : ($location->isDemo() ? 'DATA DEMO' : 'Belum Diverifikasi') }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-600">{{ $location->address }}, {{ $location->city }}</p>
                                    @if ($location->operating_hours)
                                        <p class="mt-0.5 text-xs text-slate-500">Jam: {{ $location->operating_hours }}</p>
                                    @endif
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <a href="{{ route('lokasi.show', $location->slug) }}" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-800">
                                        Detail
                                    </a>
                                    <a href="{{ $location->mapsUrl() }}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-stone-50">
                                        Arah
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    @if ($relatedWastes->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-xl font-bold text-slate-900">Jenis Sampah Lain di Kategori {{ $waste->category?->name }}</h2>
            <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedWastes as $related)
                    <x-waste-card :waste="$related" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
