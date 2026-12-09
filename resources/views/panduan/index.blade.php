@extends('layouts.app')
@section('title', 'Panduan Pemilahan Sampah')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <div class="max-w-3xl">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
            <x-icon name="book-open" class="h-3.5 w-3.5" />
            Panduan Praktis Sehari-hari
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Panduan Pemilahan Sampah</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Kumpulan langkah praktis membersihkan, memisahkan, menyimpan, dan menangani berbagai jenis sampah rumah tangga maupun anak kos dengan aman.
        </p>
    </div>

    <form action="{{ route('panduan.index') }}" method="get" class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 h-5 w-5 text-slate-400" />
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Cari panduan (mis. botol plastik, baterai, organik)..."
                aria-label="Cari panduan"
                class="w-full rounded-xl border border-slate-200 bg-stone-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 focus:border-emerald-600 focus:bg-white focus:outline-none"
            >
        </div>

        <select
            name="kategori"
            aria-label="Filter kategori panduan"
            class="rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none"
        >
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($selectedCategory?->id === $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-xl bg-emerald-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
            Terapkan
        </button>
    </form>

    @if ($guides->isEmpty())
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-8 text-center">
            <p class="text-sm text-slate-600">Belum ada panduan yang sesuai dengan pencarian Anda.</p>
            <a href="{{ route('panduan.index') }}" class="mt-3 inline-block text-sm font-semibold text-emerald-700 hover:underline">
                Tampilkan semua panduan
            </a>
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($guides as $guide)
                <x-guide-card :guide="$guide" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $guides->links() }}
        </div>
    @endif
</div>
@endsection
