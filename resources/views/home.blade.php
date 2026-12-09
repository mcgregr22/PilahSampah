@extends('layouts.app')
@section('title', 'Beranda — Edukasi & Panduan Pemilahan Sampah')

@section('content')
{{-- Hero Section --}}
<section class="relative overflow-hidden border-b border-emerald-100 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-800 text-white">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-emerald-100 ring-1 ring-white/20">
                    <x-icon name="leaf" class="h-3.5 w-3.5" />
                    Platform Edukasi Pemilahan Sampah Indonesia
                </span>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl leading-tight">
                    Kenali Sampahmu, Mulai Pilah dari Sekarang.
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-emerald-50/90 sm:text-lg">
                    Temukan jenis sampah, pelajari cara memilah dan mengolahnya, serta temukan tempat penyaluran yang tepat melalui PilahSampah.
                </p>

                {{-- Kolom Pencarian Cepat --}}
                <form action="{{ route('search') }}" method="get" class="mt-7 flex flex-col gap-2.5 sm:flex-row" role="search">
                    <div class="relative flex-1">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3.5 h-5 w-5 text-slate-400" />
                        <input
                            type="search"
                            name="q"
                            placeholder="Cari jenis sampah (mis. botol plastik, kardus, kulit pisang, baterai)..."
                            aria-label="Cari jenis sampah"
                            class="w-full rounded-xl border-0 bg-white py-3.5 pl-11 pr-4 text-sm text-slate-900 shadow-lg placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-300"
                        >
                    </div>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 text-sm font-bold text-slate-900 shadow-lg transition hover:bg-amber-300"
                    >
                        Cari Sampah
                    </button>
                </form>

                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-emerald-100/90">
                    <span>Populer:</span>
                    @foreach (['Botol plastik', 'Kardus', 'Kaleng minuman', 'Kulit pisang', 'Baterai'] as $kw)
                        <a
                            href="{{ route('search', ['q' => $kw]) }}"
                            class="rounded-full bg-white/10 px-2.5 py-1 hover:bg-white/20"
                        >
                            {{ $kw }}
                        </a>
                    @endforeach
                </div>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a
                        href="{{ route('kategori.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-900 shadow-sm transition hover:bg-emerald-50"
                    >
                        Mulai Pilah Sampah
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a
                        href="{{ route('scan') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20"
                    >
                        <x-icon name="camera" class="h-4 w-4" />
                        Scan Sampah
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur-sm">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-200">Alur Pilah 4 Langkah</h2>
                    <div class="mt-4 space-y-3.5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-500 text-xs font-bold text-white">1</span>
                            <div>
                                <p class="text-sm font-semibold text-white">Kenali Jenis & Kategorinya</p>
                                <p class="text-xs text-emerald-100/80">Organik, Anorganik, B3, atau Residu.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-500 text-xs font-bold text-white">2</span>
                            <div>
                                <p class="text-sm font-semibold text-white">Bersihkan & Pisahkan</p>
                                <p class="text-xs text-emerald-100/80">Bilas kemasan minuman agar bebas bau & layak daur ulang.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-500 text-xs font-bold text-white">3</span>
                            <div>
                                <p class="text-sm font-semibold text-white">Simpan atau Buang ke Bak Tepat</p>
                                <p class="text-xs text-emerald-100/80">Sesuaikan dengan kode warna bak sampah.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-500 text-xs font-bold text-white">4</span>
                            <div>
                                <p class="text-sm font-semibold text-white">Salurkan ke Lokasi yang Tepat</p>
                                <p class="text-xs text-emerald-100/80">Setor ke bank sampah, rumah kompos, atau titik B3.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Kategori Sampah --}}
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Kategori Sampah Utama</h2>
            <p class="mt-1 text-sm text-slate-600">Pelajari karakteristik tiap kategori untuk mengetahui cara pemilahan dan pengolahan yang tepat.</p>
        </div>
        <a href="{{ route('kategori.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
            Lihat semua kategori
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($categories as $category)
            <x-category-card :category="$category" />
        @endforeach
    </div>
</section>

{{-- Sampah Populer / Mudah Ditemukan --}}
<section class="border-y border-slate-200/80 bg-white py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Kenali Contoh Sampah Sehari-hari</h2>
                <p class="mt-1 text-sm text-slate-600">Pilih jenis sampah untuk melihat deskripsi, karakteristik, serta cara menyiapkan dan menyalurkannya.</p>
            </div>
            <a href="{{ route('search') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                Jelajahi semua jenis sampah
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($sampleWastes as $waste)
                <x-waste-card :waste="$waste" />
            @endforeach
        </div>
    </div>
</section>

{{-- Rekomendasi Panduan Pemilahan --}}
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Rekomendasi Panduan Pemilahan</h2>
            <p class="mt-1 text-sm text-slate-600">Langkah praktis untuk rumah tangga, mahasiswa, dan penghuni kos agar pemilahan jadi kebiasaan ringan.</p>
        </div>
        <a href="{{ route('panduan.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
            Semua panduan
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($featuredGuides as $guide)
            <x-guide-card :guide="$guide" />
        @endforeach
    </div>
</section>

{{-- Rekomendasi Lokasi Penyaluran --}}
<section class="border-t border-slate-200/80 bg-emerald-50/40 py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Rekomendasi Lokasi Penyaluran</h2>
                <p class="mt-1 text-sm text-slate-600">Temukan bank sampah, titik daur ulang, rumah kompos, dan penampungan B3 pada peta interaktif.</p>
            </div>
            <a href="{{ route('lokasi.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                Buka peta & daftar lokasi
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs text-amber-900">
            <strong>Catatan Data:</strong> Lokasi yang ditampilkan di bawah merupakan data contoh demonstrasi (DEMO) hingga diverifikasi langsung oleh pengelola setempat.
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @foreach ($featuredLocations as $location)
                <x-location-card :location="$location" />
            @endforeach
        </div>
    </div>
</section>

{{-- Manfaat Memilah Sampah --}}
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm sm:p-10">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-slate-900">Mengapa Memilah Sampah dari Rumah Itu Penting?</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Pemilahan sederhana sejak dari kamar kos atau dapur rumah memberikan dampak nyata bagi lingkungan, kebersihan kota, dan keselamatan petugas kebersihan.
            </p>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            <div class="rounded-2xl bg-emerald-50/70 p-5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <x-icon name="recycle" class="h-5 w-5" />
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Menjaga Nilai Daur Ulang</h3>
                <p class="mt-1.5 text-sm text-slate-600">Kertas, kardus, dan botol plastik yang terpisah dari sisa makanan tetap bersih sehingga layak didaur ulang oleh bank sampah.</p>
            </div>
            <div class="rounded-2xl bg-emerald-50/70 p-5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <x-icon name="leaf" class="h-5 w-5" />
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Mengurangi Beban TPA</h3>
                <p class="mt-1.5 text-sm text-slate-600">Sampah organik dapat diolah menjadi kompos, sehingga volume sampah yang berakhir di TPA dan emisi gas metana berkurang.</p>
            </div>
            <div class="rounded-2xl bg-emerald-50/70 p-5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <x-icon name="shield-alert" class="h-5 w-5" />
                </span>
                <h3 class="mt-4 text-base font-bold text-slate-900">Mencegah Pencemaran B3</h3>
                <p class="mt-1.5 text-sm text-slate-600">Memisahkan baterai, lampu, dan limbah elektronik mencegah kebocoran logam berat ke tanah dan sumber air masyarakat.</p>
            </div>
        </div>
    </div>
</section>
@endsection
