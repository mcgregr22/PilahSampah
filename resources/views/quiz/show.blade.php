@extends('layouts.app')
@section('title', 'Kuis '.($phase === 'before' ? 'Sebelum' : 'Sesudah'))

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <div class="mb-6 flex flex-wrap gap-2">
        <a
            href="{{ route('kuis', 'before') }}"
            @class([
                'rounded-xl px-4 py-2 text-sm font-semibold',
                'bg-emerald-700 text-white' => $phase === 'before',
                'border border-slate-200 bg-white text-slate-700 hover:bg-stone-50' => $phase !== 'before',
            ])
        >
            1. Kuis Sebelum
        </a>
        <a
            href="{{ route('kuis', 'after') }}"
            @class([
                'rounded-xl px-4 py-2 text-sm font-semibold',
                'bg-emerald-700 text-white' => $phase === 'after',
                'border border-slate-200 bg-white text-slate-700 hover:bg-stone-50' => $phase !== 'after',
            ])
        >
            2. Kuis Sesudah
        </a>
        <a href="{{ route('metrik') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50">
            Lihat Metrik
        </a>
    </div>

    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
        Kuis {{ $phase === 'before' ? 'Sebelum Memakai Panduan' : 'Sesudah Memakai Panduan' }}
    </h1>
    <p class="mt-2 text-sm text-slate-600 sm:text-base">
        @if ($phase === 'before')
            Jawab dari pengetahuan Anda saat ini tanpa melihat panduan terlebih dahulu untuk mengukur pemahaman awal.
        @else
            Soal ini berbeda dari kuis pertama. Jawab setelah Anda membaca kategori, detail sampah, atau panduan pemilahan.
        @endif
    </p>

    @if ($errors->any())
        <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="post" action="{{ route('kuis.submit', $phase) }}" class="mt-6 space-y-5">
        @csrf
        @foreach ($items as $item)
            <fieldset class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <legend class="px-1 text-base font-bold text-slate-900">
                    {{ $loop->iteration }}. {{ $item->name }} termasuk kategori mana?
                </legend>
                <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                    @foreach ($categories as $category)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:border-emerald-400 has-[:checked]:border-emerald-700 has-[:checked]:bg-emerald-50">
                            <input
                                type="radio"
                                name="answers[{{ $item->id }}]"
                                value="{{ $category->slug }}"
                                @checked(old("answers.{$item->id}") === $category->slug)
                                required
                                class="h-4 w-4 accent-emerald-700"
                            >
                            <span class="h-3 w-3 shrink-0 rounded-sm" style="background-color: {{ $category->color }}"></span>
                            <span class="text-sm font-medium text-slate-800">{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <button type="submit" class="rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white hover:bg-emerald-800">
            Kirim Jawaban
        </button>
    </form>
</div>
@endsection
