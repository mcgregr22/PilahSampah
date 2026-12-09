@extends('layouts.app')
@section('title', 'Metrik Eksperimen')

@section('content')
@php
    $pct = fn (?float $v): string => $v === null ? '-' : round($v * 100).'%';
@endphp
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Metrik Eksperimen & Penggunaan</h1>
    <p class="mt-2 text-sm text-slate-600 sm:text-base">
        Rekap data penggunaan aplikasi secara anonim (berbasis sesi browser) untuk mengevaluasi pemahaman pemilahan dan performa pencarian/scan.
    </p>

    <section class="mt-8">
        <h2 class="text-xl font-bold text-slate-900">Akurasi Memilah (Kuis Sebelum vs Sesudah)</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl font-extrabold text-slate-900">{{ $pct($quiz['before']) }}</div>
                <p class="mt-1 text-sm text-slate-600">Rata-rata skor sebelum panduan</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl font-extrabold text-emerald-700">{{ $pct($quiz['after']) }}</div>
                <p class="mt-1 text-sm text-slate-600">Rata-rata skor sesudah panduan</p>
            </div>
        </div>
        <p class="mt-3 text-sm text-slate-600">
            Peserta yang menyelesaikan kedua kuis: <strong>{{ $quiz['paired'] }}</strong> dari {{ $quiz['participants'] }} peserta.
            Target akurasi sesudah panduan: &ge; {{ round($target * 100) }}%.
            @if ($quiz['after'] !== null)
                <strong class="text-emerald-800">{{ $quiz['after'] >= $target ? 'Target tercapai.' : 'Target belum tercapai.' }}</strong>
            @endif
        </p>
    </section>

    <section class="mt-10">
        <h2 class="text-xl font-bold text-slate-900">Aktivitas Scan Gambar</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl font-extrabold text-slate-900">{{ $scan['judged'] ? $pct($scan['correct'] / $scan['judged']) : '-' }}</div>
                <p class="mt-1 text-sm text-slate-600">Dinilai tepat oleh pengguna ({{ $scan['correct'] }} dari {{ $scan['judged'] }})</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-3xl font-extrabold text-slate-900">{{ $scan['latency'] ? round($scan['latency']).' ms' : '-' }}</div>
                <p class="mt-1 text-sm text-slate-600">Rata-rata waktu respons ({{ $scan['total'] }} pemindaian)</p>
            </div>
        </div>

        @if ($scan['unmapped']->isNotEmpty())
            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-bold text-slate-900">Kelas YOLO Belum Tercakup di Database</h3>
                </div>
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Kelas</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Keyakinan Maks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($scan['unmapped'] as $u)
                            <tr>
                                <td class="px-5 py-3 font-mono text-xs">{{ $u->predicted_class }}</td>
                                <td class="px-5 py-3">{{ $u->n }}</td>
                                <td class="px-5 py-3">{{ $u->max_conf !== null ? round($u->max_conf * 100).'%' : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-10 grid gap-6 md:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-3.5">
                <h3 class="text-sm font-bold text-slate-900">Pencarian Tanpa Hasil</h3>
            </div>
            @if ($searches['missing']->isEmpty())
                <p class="p-5 text-sm text-slate-500">Belum ada pencarian tanpa hasil.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-2.5">Kata Kunci</th>
                            <th class="px-5 py-2.5">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($searches['missing'] as $s)
                            <tr>
                                <td class="px-5 py-2.5">{{ $s->query }}</td>
                                <td class="px-5 py-2.5">{{ $s->n }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-3.5">
                <h3 class="text-sm font-bold text-slate-900">Paling Sering Dicari</h3>
            </div>
            @if ($searches['top']->isEmpty())
                <p class="p-5 text-sm text-slate-500">Belum ada data pencarian.</p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-2.5">Kata Kunci</th>
                            <th class="px-5 py-2.5">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($searches['top'] as $s)
                            <tr>
                                <td class="px-5 py-2.5">{{ $s->query }}</td>
                                <td class="px-5 py-2.5">{{ $s->n }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
</div>
@endsection
