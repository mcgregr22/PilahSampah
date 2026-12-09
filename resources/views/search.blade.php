@extends('layouts.app')
@section('title', 'Cari Jenis Sampah')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <div class="max-w-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Pencarian Jenis Sampah</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Ketik nama sampah yang ingin Anda pilah untuk melihat kategori, karakteristik, cara membersihkan, dan lokasi penyalurannya.
        </p>
    </div>

    <form action="{{ route('search') }}" method="get" class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row" role="search">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 h-5 w-5 text-slate-400" />
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Contoh: botol plastik, kardus, kaleng minuman, kulit pisang, baterai..."
                aria-label="Kata kunci jenis sampah"
                class="w-full rounded-xl border border-slate-200 bg-stone-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-100"
            >
        </div>

        <select
            name="kategori"
            aria-label="Filter kategori sampah"
            class="rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none"
        >
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($selectedCategory?->id === $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
            Cari
        </button>
    </form>

    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-600">
        <span class="font-semibold">Kata kunci cepat:</span>
        @foreach ($suggestedKeywords as $kw)
            <a
                href="{{ route('search', ['q' => $kw]) }}"
                class="rounded-full border border-slate-200 bg-white px-3 py-1 hover:border-emerald-400 hover:text-emerald-800"
            >
                {{ $kw }}
            </a>
        @endforeach
        @if ($q !== '' || $selectedCategory)
            <a href="{{ route('search') }}" class="ml-auto font-semibold text-emerald-700 hover:underline">
                Reset pencarian
            </a>
        @endif
    </div>

    @if ($q !== '')
        <p class="mt-6 text-sm text-slate-600">
            Menampilkan <strong>{{ $wastes->total() }}</strong> hasil untuk kata kunci
            <span class="font-semibold text-slate-900">“{{ $q }}”</span>
            @if ($selectedCategory)
                di kategori <strong>{{ $selectedCategory->name }}</strong>
            @endif.
        </p>
    @endif

    @if ($wastes->isEmpty())
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                <x-icon name="search" class="h-6 w-6" />
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">
                Jenis sampah “{{ $q }}” belum ditemukan
            </h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                Coba gunakan kata kunci yang lebih umum (misalnya “botol”, “kertas”, “kaleng”, “baterai”), jelajahi kategori utama, atau coba fitur Scan Sampah.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('kategori.index') }}" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                    Jelajahi Kategori Sampah
                </a>
                <a href="{{ route('scan') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                    Coba Scan Sampah
                </a>
            </div>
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
</div>
@endsection
