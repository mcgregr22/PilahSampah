@extends('layouts.app')
@section('title', 'Hasil Kuis')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
        Hasil Kuis {{ $attempt->phase === 'before' ? 'Sebelum' : 'Sesudah' }}
    </h1>

    <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50/70 p-6">
        <div class="text-4xl font-extrabold text-emerald-900">{{ $attempt->score }} / {{ $attempt->total }}</div>
        <p class="mt-1 text-sm font-medium text-emerald-800">jawaban benar</p>
    </div>

    <h2 class="mt-8 text-xl font-bold text-slate-900">Pembahasan Jawaban</h2>
    <div class="mt-4 space-y-4">
        @foreach ($attempt->answers as $answer)
            @php $item = $items[$answer['item_id']] ?? null; @endphp
            @if ($item)
                @php
                    $pickedCat = $categories[$answer['picked']] ?? null;
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <strong class="text-base text-slate-900">{{ $item->name }}</strong>
                        <span @class([
                            'rounded-full px-2.5 py-0.5 text-xs font-bold',
                            'bg-emerald-100 text-emerald-800' => $answer['correct'],
                            'bg-rose-100 text-rose-800' => ! $answer['correct'],
                        ])>
                            {{ $answer['correct'] ? 'Benar' : 'Salah' }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-slate-600">
                        Jawaban Anda: <strong>{{ $pickedCat?->name ?? '-' }}</strong>.
                        @unless ($answer['correct'])
                            Seharusnya: <strong>{{ $item->category?->name }}</strong> ({{ $item->bin_meta['label'] }}).
                        @endunless
                    </p>

                    <a href="{{ route('sampah.show', $item->slug) }}" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:underline">
                        Lihat detail & panduan lengkap
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            @endif
        @endforeach
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        @if ($attempt->phase === 'before')
            <a href="{{ route('kategori.index') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800">
                Pelajari Kategori & Panduan
            </a>
            <a href="{{ route('kuis', 'after') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                Lanjut ke Kuis Sesudah
            </a>
        @else
            <a href="{{ route('metrik') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800">
                Lihat Perbandingan Metrik
            </a>
            <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                Kembali ke Beranda
            </a>
        @endif
    </div>
</div>
@endsection
