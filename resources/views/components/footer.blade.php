<footer class="mt-16 border-t border-emerald-100 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="grid gap-8 md:grid-cols-4">
            <div class="md:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-emerald-800">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-700 text-white">
                        <x-icon name="recycle" class="h-4 w-4" />
                    </span>
                    <span class="text-base font-bold">PilahSampah</span>
                </a>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-600">
                    Platform digital edukasi dan panduan pemilahan sampah untuk membantu masyarakat mengenali jenis sampah, menyiapkan limbah dengan benar, dan menemukan titik penyaluran yang sesuai.
                </p>
                <p class="mt-3 text-xs text-slate-500">
                    Acuan kategori mengikuti pedoman umum pemilahan sampah rumah tangga KLHK. Selalu sesuaikan dengan kebijakan bank sampah atau pengelola kebersihan di wilayah Anda.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-900">Fitur Utama</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a></li>
                    <li><a href="{{ route('kategori.index') }}" class="hover:text-emerald-700">Kategori Sampah</a></li>
                    <li><a href="{{ route('panduan.index') }}" class="hover:text-emerald-700">Panduan Pemilahan</a></li>
                    <li><a href="{{ route('scan') }}" class="hover:text-emerald-700">Scan Sampah</a></li>
                    <li><a href="{{ route('lokasi.index') }}" class="hover:text-emerald-700">Lokasi Penyaluran</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-900">Informasi & Evaluasi</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('search') }}" class="hover:text-emerald-700">Pencarian Sampah</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-emerald-700">Tentang Kami</a></li>
                    <li><a href="{{ route('kuis', 'before') }}" class="hover:text-emerald-700">Kuis Pemilahan</a></li>
                    <li><a href="{{ route('metrik') }}" class="hover:text-emerald-700">Metrik Edukasi</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-slate-100 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} PilahSampah. Platform Edukasi Pemilahan Sampah Indonesia.</p>
            <p>Tanpa login · Fokus edukasi masyarakat, mahasiswa, dan penghuni kos.</p>
        </div>
    </div>
</footer>
