@extends('layouts.app')
@section('title', 'Kategori Sampah')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    <div class="max-w-3xl">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
            <x-icon name="recycle" class="h-3.5 w-3.5" />
            Klasifikasi Sampah Rumah Tangga
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Kategori Sampah</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Pilih kategori sampah untuk melihat daftar contoh sampah, karakteristik, cara membersihkan, serta panduan penanganannya.
        </p>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($categories as $category)
            <x-category-card :category="$category" />
        @endforeach
    </div>

    {{-- Legenda Kode Warna Bak KLHK --}}
    <section class="mt-12 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Panduan Kode Warna Bak Sampah</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Mengacu pada pedoman umum pemilahan 5 wadah KLHK. Jika di lingkungan Anda hanya tersedia 3 warna bak, sesuaikan dengan aturan pengelola setempat.
                </p>
            </div>
            <a href="{{ route('panduan.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                Lihat Panduan Praktis
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($bins as $bin)
                <div class="flex items-start gap-3.5 rounded-2xl border border-slate-100 bg-stone-50 p-4">
                    <span
                        class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold shadow-xs"
                        style="background-color: {{ $bin['color'] }}; color: {{ $bin['ink'] }}"
                        aria-hidden="true"
                    >
                        {{ mb_substr($bin['short_label'], 0, 2) }}
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $bin['label'] }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $bin['description'] }}</p>
                        @if (! empty($bin['source_note']))
                            <p class="mt-1.5 text-[11px] text-slate-500">{{ $bin['source_note'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
