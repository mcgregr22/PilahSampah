@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
    <div class="rounded-3xl border border-emerald-100 bg-gradient-to-br from-emerald-900 to-emerald-800 p-8 text-white sm:p-12">
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-emerald-100">
            Tentang PilahSampah
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
            Membantu Masyarakat Memilah Sampah Tanpa Bingung
        </h1>
        <p class="mt-4 max-w-3xl text-sm leading-relaxed text-emerald-50/90 sm:text-base">
            PilahSampah adalah platform digital edukasi dan panduan pemilahan sampah berbasis web yang dirancang agar mahasiswa, pelajar, penghuni kos, dan masyarakat perkotaan dapat mengenali jenis sampah, menyiapkan limbah dengan benar, serta menyalurkannya ke fasilitas yang sesuai.
        </p>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-2xl font-extrabold">{{ $categoryCount }}</div>
                <div class="text-xs text-emerald-100">Kategori Utama</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-2xl font-extrabold">{{ $wasteCount }}</div>
                <div class="text-xs text-emerald-100">Jenis Sampah</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-2xl font-extrabold">{{ $guideCount }}</div>
                <div class="text-xs text-emerald-100">Panduan Praktis</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-2xl font-extrabold">{{ $locationCount }}</div>
                <div class="text-xs text-emerald-100">Titik Lokasi Demo</div>
            </div>
        </div>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Latar Belakang Pengembangan</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Banyak masyarakat sebenarnya ingin mulai memilah sampah, tetapi sering ragu menentukan jenis bak tujuan, apakah kemasan harus dicuci lebih dulu, atau ke mana baterai dan limbah elektronik harus disalurkan.
            </p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Untuk penghuni kos dan rumah tangga perkotaan dengan ruang terbatas, panduan yang ringkas, cepat diakses tanpa perlu login, dan terhubung ke titik penyaluran menjadi kunci terbentuknya kebiasaan pilah sampah.
            </p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Tujuan dan Manfaat</h2>
            <ul class="mt-3 space-y-2.5 text-sm text-slate-600">
                <li class="flex items-start gap-2">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                    <span>Membantu mengidentifikasi jenis sampah secara cepat lewat pencarian manual maupun scan.</span>
                </li>
                <li class="flex items-start gap-2">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                    <span>Menyediakan informasi kategori, karakteristik, dan status daur ulang tiap jenis sampah.</span>
                </li>
                <li class="flex items-start gap-2">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                    <span>Menunjukkan langkah membersihkan, menyimpan, dan menangani limbah B3 secara aman.</span>
                </li>
                <li class="flex items-start gap-2">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                    <span>Menghubungkan pengguna dengan bank sampah dan fasilitas penyaluran yang relevan.</span>
                </li>
            </ul>
        </section>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Tim Pengembang & Arsitektur</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                PilahSampah dikembangkan sebagai aplikasi web edukasi berbasis Laravel, Blade, Tailwind CSS, MySQL/SQLite, dan Leaflet.js (OpenStreetMap), dengan integrasi opsional layanan deteksi gambar YOLO pada modul Scan Sampah.
            </p>
            <div class="mt-4 rounded-xl bg-stone-50 p-4 text-xs text-slate-600">
                <p class="font-semibold text-slate-800">Transparansi Implementasi:</p>
                <p class="mt-1">Saat layanan model machine learning tidak aktif, halaman Scan Sampah secara terbuka menampilkan status offline dan menyediakan mode simulasi demonstrasi tanpa mengklaim prediksi AI palsu. Data lokasi awal juga diberi label DEMO sampai terverifikasi.</p>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Sumber Informasi Edukasi</h2>
            <ul class="mt-3 space-y-2.5 text-sm text-slate-600">
                <li>• Pedoman Umum Pemilahan Sampah Rumah Tangga Kementerian Lingkungan Hidup dan Kehutanan (KLHK).</li>
                <li>• Standar umum pengelolaan limbah B3 rumah tangga (baterai, lampu merkuri/CFL, dan e-waste).</li>
                <li>• Praktik standar penerimaan material bersih pada Bank Sampah dan TPS 3R di Indonesia.</li>
            </ul>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('kategori.index') }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                    Mulai Jelajahi Kategori
                </a>
                <a href="{{ route('panduan.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                    Lihat Panduan
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
