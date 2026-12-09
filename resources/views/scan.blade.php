@extends('layouts.app')
@section('title', 'Scan Sampah')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <div class="max-w-3xl">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
            <x-icon name="camera" class="h-3.5 w-3.5" />
            Identifikasi Gambar & Mode Simulasi
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Scan Sampah</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Ambil foto menggunakan kamera perangkat atau unggah gambar sampah untuk mengidentifikasi jenisnya dan melihat panduan pemilahan yang tepat.
        </p>
    </div>

    {{-- Banner Status Layanan Klasifikasi --}}
    <div id="service-status-banner" class="mt-6 hidden rounded-2xl border p-4 text-sm"></div>

    {{-- Panel Kamera / Unggah Gambar --}}
    <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        {{-- Area Live Kamera (tersembunyi hingga pengguna mengizinkan) --}}
        <div id="camera-panel" class="mb-6 hidden overflow-hidden rounded-2xl border border-emerald-200 bg-slate-900 p-4 text-center">
            <video id="camera-video" autoplay playsinline class="mx-auto max-h-80 w-full rounded-xl object-contain"></video>
            <canvas id="camera-canvas" class="hidden"></canvas>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <button type="button" id="btn-capture" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-500">
                    <x-icon name="camera" class="h-4 w-4" />
                    Ambil Foto Sekarang
                </button>
                <button type="button" id="btn-close-camera" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/25">
                    Tutup Kamera
                </button>
            </div>
        </div>

        {{-- Area Preview / Dropzone --}}
        <div class="rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50/40 p-6 text-center">
            <div id="placeholder-box">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                    <x-icon name="camera" class="h-6 w-6" />
                </div>
                <h2 class="mt-3 text-base font-bold text-slate-900">Pilih Sumber Gambar Sampah</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-600">
                    Format yang didukung: JPG, PNG, WEBP, atau BMP (maksimal 5 MB). Pastikan objek terlihat jelas dengan pencahayaan cukup.
                </p>
            </div>

            <div id="preview-box" class="hidden">
                <img id="preview-img" src="" alt="Pratinjau gambar sampah" class="mx-auto max-h-72 rounded-xl object-contain shadow-sm">
                <p id="preview-filename" class="mt-2 text-xs font-medium text-slate-500"></p>
            </div>
        </div>

        {{-- Tombol Pilih Kamera / Upload / Hapus / Identifikasi --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <button
                type="button"
                id="btn-open-camera"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-800"
            >
                <x-icon name="camera" class="h-4 w-4" />
                Buka Kamera Perangkat
            </button>

            <label
                for="file-upload"
                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-emerald-700 bg-white px-4 py-3 text-sm font-bold text-emerald-800 transition hover:bg-emerald-50"
            >
                <x-icon name="upload" class="h-4 w-4" />
                Unggah Gambar dari Perangkat
            </label>
        </div>

        <input id="file-upload" type="file" accept="image/jpeg,image/png,image/webp,image/bmp" class="hidden">
        <input id="file-camera-fallback" type="file" accept="image/*" capture="environment" class="hidden">

        <div id="action-controls" class="mt-4 hidden flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
            <button
                type="button"
                id="btn-identify"
                class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-900 shadow-xs hover:bg-amber-300"
            >
                Identifikasi Sampah
            </button>
            <button
                type="button"
                id="btn-replace"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-50"
            >
                Ganti Gambar
            </button>
            <button
                type="button"
                id="btn-clear"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-100"
            >
                <x-icon name="x" class="h-4 w-4" />
                Hapus
            </button>
        </div>

        <p id="scan-status" role="status" aria-live="polite" class="mt-4 hidden rounded-xl bg-stone-50 px-4 py-2.5 text-sm font-medium text-slate-700"></p>

        <p class="mt-4 text-xs text-slate-500">
            <strong>Privasi:</strong> Gambar yang Anda pilih hanya diproses sementara untuk identifikasi dan tidak disimpan secara permanen di server. Anda tetap dapat menggunakan <a href="{{ route('search') }}" class="font-semibold text-emerald-700 underline">pencarian manual</a> atau <a href="{{ route('kategori.index') }}" class="font-semibold text-emerald-700 underline">daftar kategori</a> kapan saja.
        </p>
    </div>

    {{-- Area Hasil Identifikasi --}}
    <div id="results-area" class="mt-6 hidden space-y-5">
        <div id="results-list" class="space-y-4"></div>

        {{-- Evaluasi Akurasi (muncul untuk prediksi model nyata) --}}
        <div id="feedback-box" class="hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900">Evaluasi Hasil Identifikasi</h3>
            <p id="feedback-prompt" class="mt-1 text-sm text-slate-600">Apakah hasil identifikasi di atas sudah sesuai?</p>

            <div id="feedback-actions" class="mt-4 flex flex-wrap gap-3">
                <button type="button" id="btn-ok" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                    Ya, Sudah Tepat
                </button>
                <button type="button" id="btn-bad" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                    Kurang Tepat, Pilih Manual
                </button>
            </div>

            <div id="manual-select-box" class="mt-4 hidden space-y-3">
                <label for="manual-waste-id" class="block text-sm font-semibold text-slate-700">Pilih jenis sampah yang sebenarnya:</label>
                <select id="manual-waste-id" class="w-full rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2.5 text-sm text-slate-800">
                    <option value="">-- Pilih jenis sampah --</option>
                    @foreach ($wastes as $w)
                        <option value="{{ $w->id }}">{{ $w->name }} ({{ $w->category?->name }})</option>
                    @endforeach
                </select>
                <div class="flex flex-wrap gap-2">
                    <button type="button" id="btn-save-manual" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                        Simpan Koreksi
                    </button>
                    <a href="{{ route('search') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-stone-50">
                        Cari Secara Manual
                    </a>
                </div>
            </div>

            <p id="feedback-msg" class="mt-3 hidden text-sm font-semibold"></p>
        </div>
    </div>

    {{-- Mode Simulasi / Demonstrasi (Transparan ketika model ML belum tersedia) --}}
    <section class="mt-8 rounded-3xl border border-amber-200 bg-amber-50/70 p-6 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-amber-200 px-2.5 py-0.5 text-xs font-extrabold text-amber-950">SIMULASI / DEMONSTRASI</span>
            <h2 class="text-lg font-bold text-slate-900">Coba Alur Hasil Scan (Mode Demo)</h2>
        </div>
        <p class="mt-2 text-sm text-slate-700">
            Jika layanan model AI lokal belum aktif atau Anda hanya ingin menguji alur navigasi setelah scan, pilih salah satu contoh sampah di bawah ini. Mode ini merupakan <strong>simulasi demonstrasi</strong> dan tidak menampilkan prediksi AI palsu.
        </p>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
            <select id="demo-sample-select" aria-label="Pilih contoh sampah untuk simulasi demo" class="flex-1 rounded-xl border border-amber-300 bg-white px-3.5 py-2.5 text-sm text-slate-800">
                <option value="">-- Pilih contoh sampah untuk simulasi --</option>
                @foreach ($demoSamples as $sample)
                    <option value="{{ $sample->id }}">{{ $sample->name }} ({{ $sample->category?->name }})</option>
                @endforeach
            </select>
            <button type="button" id="btn-run-demo" class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-400">
                Jalankan Simulasi Demo
            </button>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const $ = (id) => document.getElementById(id);

    const routes = {
        health: @json(route('scan.health')),
        predict: @json(route('scan.predict')),
        demo: @json(route('scan.demo')),
        feedback: @json(route('scan.feedback')),
        search: @json(route('search')),
        categories: @json(route('kategori.index')),
    };
    const minConfPct = Math.round({{ $minConfidence }} * 100);

    let selectedFile = null;
    let previewUrl = null;
    let cameraStream = null;
    let currentLogId = null;
    let busy = false;

    function esc(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function setStatus(message, tone = 'neutral') {
        const el = $('scan-status');
        el.textContent = message;
        el.classList.remove('hidden', 'bg-stone-50', 'text-slate-700', 'bg-rose-50', 'text-rose-700', 'bg-emerald-50', 'text-emerald-800');
        if (tone === 'error') {
            el.classList.add('bg-rose-50', 'text-rose-700');
        } else if (tone === 'success') {
            el.classList.add('bg-emerald-50', 'text-emerald-800');
        } else {
            el.classList.add('bg-stone-50', 'text-slate-700');
        }
    }

    function setPreviewFile(file, labelName) {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
        selectedFile = file;
        previewUrl = URL.createObjectURL(file);
        $('preview-img').src = previewUrl;
        $('preview-filename').textContent = labelName || file.name || 'foto-kamera.jpg';
        $('placeholder-box').classList.add('hidden');
        $('preview-box').classList.remove('hidden');
        $('action-controls').classList.remove('hidden');
        $('action-controls').classList.add('flex');
        $('results-area').classList.add('hidden');
        $('results-list').innerHTML = '';
        $('feedback-box').classList.add('hidden');
        $('scan-status').classList.add('hidden');
        currentLogId = null;
    }

    function clearSelectedImage() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
        selectedFile = null;
        $('file-upload').value = '';
        $('file-camera-fallback').value = '';
        $('preview-img').src = '';
        $('preview-box').classList.add('hidden');
        $('placeholder-box').classList.remove('hidden');
        $('action-controls').classList.add('hidden');
        $('action-controls').classList.remove('flex');
        $('results-area').classList.add('hidden');
        $('results-list').innerHTML = '';
        $('feedback-box').classList.add('hidden');
        $('scan-status').classList.add('hidden');
        currentLogId = null;
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach((track) => track.stop());
            cameraStream = null;
        }
        $('camera-video').srcObject = null;
        $('camera-panel').classList.add('hidden');
    }

    function renderResultCard(item, options = {}) {
        const bin = item.bin || {};
        const isDemo = Boolean(options.isDemo);
        const confidencePct = options.confidencePct;
        const prefix = options.totalObjects > 1 ? `Objek #${options.index + 1} · ` : '';

        let badgeHtml = '';
        if (isDemo) {
            badgeHtml = `<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-900">SIMULASI DEMO</span>`;
        } else if (confidencePct != null) {
            badgeHtml = `<span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">Keyakinan Model: ${esc(confidencePct)}%</span>`;
        } else {
            badgeHtml = `<span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Pilihan Manual</span>`;
        }

        return `
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        ${prefix ? `<span class="text-xs font-semibold text-slate-500">${esc(prefix)}</span>` : ''}
                        <span class="rounded-full px-3 py-1 text-xs font-bold" style="background-color:${esc(item.color)};color:${esc(item.ink)}">
                            ${esc(item.category_label)}
                        </span>
                    </div>
                    ${badgeHtml}
                </div>

                <h3 class="mt-3 text-2xl font-extrabold text-slate-900">${esc(item.name)}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">${esc(item.description || item.instruction)}</p>

                <div class="mt-4 rounded-2xl p-4" style="background-color:${esc(bin.color || '#374151')};color:${esc(bin.ink || '#ffffff')}">
                    <p class="text-xs font-bold uppercase tracking-wider opacity-85">Bak Tujuan yang Disarankan</p>
                    <p class="mt-0.5 text-lg font-bold">${esc(bin.label || 'Bak Sampah')}</p>
                    ${bin.note ? `<p class="mt-1 text-xs opacity-90">${esc(bin.note)}</p>` : ''}
                </div>

                <div class="mt-4 rounded-2xl bg-stone-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Cara Memilah & Menyiapkan</p>
                    <p class="mt-1 text-sm text-slate-700">${esc(item.instruction)}</p>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="${esc(item.url)}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                        Lihat Panduan
                    </a>
                    <a href="${esc(item.location_url)}" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-700 bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 hover:bg-emerald-50">
                        Cari Lokasi Penyaluran
                    </a>
                </div>
            </div>
        `;
    }

    function renderFallbackMessageCard(title, message) {
        return `
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6">
                <h3 class="text-lg font-bold text-amber-950">${esc(title)}</h3>
                <p class="mt-2 text-sm text-amber-900">${esc(message)}</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="${esc(routes.search)}" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                        Cari Jenis Sampah Secara Manual
                    </a>
                    <a href="${esc(routes.categories)}" class="rounded-xl border border-amber-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 hover:bg-amber-100">
                        Jelajahi Kategori
                    </a>
                </div>
            </div>
        `;
    }

    async function checkHealth() {
        const banner = $('service-status-banner');
        try {
            const res = await fetch(routes.health, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            banner.classList.remove('hidden');
            if (data.online && !data.fallback) {
                banner.className = 'mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900';
                banner.innerHTML = '<strong>Layanan Model Klasifikasi/Deteksi Aktif:</strong> Anda dapat memindai foto sampah secara langsung.';
            } else if (data.online && data.fallback) {
                banner.className = 'mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900';
                banner.innerHTML = '<strong>Mode Fallback Demonstrasi Aktif:</strong> Layanan YOLO berjalan dengan model COCO dasar untuk demonstrasi terbatas. Untuk akurasi penuh, gunakan pencarian manual.';
            } else {
                banner.className = 'mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950';
                banner.innerHTML = `<strong>Status Model AI: Belum Aktif (Offline).</strong> ${esc(data.message)} Anda tetap dapat menguji alur melalui <strong>Mode Simulasi Demo</strong> di bawah atau memakai <a href="${esc(routes.search)}" class="font-bold underline">Pencarian Manual</a>.`;
            }
        } catch (_) {}
    }

    $('btn-open-camera').addEventListener('click', async function () {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            $('file-camera-fallback').click();
            return;
        }
        try {
            cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            $('camera-video').srcObject = cameraStream;
            $('camera-panel').classList.remove('hidden');
            setStatus('Kamera aktif. Posisikan sampah di depan kamera lalu tekan Ambil Foto Sekarang.');
        } catch (_) {
            setStatus('Izin kamera tidak diberikan atau kamera tidak tersedia. Anda dapat mengunggah gambar dari perangkat.', 'error');
            $('file-camera-fallback').click();
        }
    });

    $('btn-close-camera').addEventListener('click', stopCamera);

    $('btn-capture').addEventListener('click', function () {
        const video = $('camera-video');
        const canvas = $('camera-canvas');
        if (!video.videoWidth || !video.videoHeight) return;

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function (blob) {
            if (!blob) return;
            const capturedFile = new File([blob], 'kamera-sampah.jpg', { type: 'image/jpeg' });
            setPreviewFile(capturedFile, 'Foto dari kamera perangkat');
            stopCamera();
        }, 'image/jpeg', 0.9);
    });

    function onFileInputChange(e) {
        const file = e.target.files[0];
        if (!file) return;
        stopCamera();
        setPreviewFile(file, file.name);
    }

    $('file-upload').addEventListener('change', onFileInputChange);
    $('file-camera-fallback').addEventListener('change', onFileInputChange);
    $('btn-replace').addEventListener('click', () => $('file-upload').click());
    $('btn-clear').addEventListener('click', clearSelectedImage);

    $('btn-identify').addEventListener('click', async function () {
        if (!selectedFile || busy) return;
        busy = true;
        $('btn-identify').disabled = true;
        setStatus('Mengirim gambar untuk proses identifikasi...');

        const fd = new FormData();
        fd.append('image', selectedFile);

        try {
            const res = await fetch(routes.predict, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await res.json().catch(() => ({}));

            $('results-area').classList.remove('hidden');

            if (!res.ok) {
                const msg = data.message || (data.errors && data.errors.image && data.errors.image[0]) || 'Identifikasi gagal diproses.';
                setStatus(msg, 'error');
                $('results-list').innerHTML = renderFallbackMessageCard(
                    data.status === 'service_down' ? 'Layanan Model AI Belum Aktif' : 'Identifikasi Tidak Dapat Dilakukan',
                    msg
                );
                $('feedback-box').classList.add('hidden');
                return;
            }

            currentLogId = data.log_id;
            const detections = Array.isArray(data.detections) ? data.detections : [];
            let html = '';

            if (detections.length === 0 || data.status === 'nothing_found') {
                html = renderFallbackMessageCard('Objek Sampah Belum Terdeteksi', data.message);
            } else {
                detections.forEach((det, idx) => {
                    if (det.status === 'ok' && det.item) {
                        html += renderResultCard(det.item, {
                            confidencePct: det.confidence_pct,
                            index: idx,
                            totalObjects: detections.length,
                        });
                    } else if (det.status === 'low_confidence') {
                        html += renderFallbackMessageCard(
                            `Tingkat Keyakinan Rendah (${det.confidence_pct ?? '-'}% < ${minConfPct}%)`,
                            'Model belum cukup yakin mengenali gambar ini. Silakan cari jenis sampah secara manual atau pilih dari daftar di bawah.'
                        );
                    } else {
                        html += renderFallbackMessageCard(
                            'Jenis Sampah Belum Tercakup di Panduan',
                            `Label terdeteksi: "${det.class}". Silakan gunakan pencarian manual untuk menemukan panduan terdekat.`
                        );
                    }
                });
            }

            $('results-list').innerHTML = html;
            setStatus(data.message || 'Identifikasi selesai.', data.status === 'ok' ? 'success' : 'neutral');

            $('feedback-box').classList.remove('hidden');
            $('feedback-msg').classList.add('hidden');
            if (data.status === 'ok') {
                $('feedback-actions').classList.remove('hidden');
                $('manual-select-box').classList.add('hidden');
            } else {
                $('feedback-actions').classList.add('hidden');
                $('manual-select-box').classList.remove('hidden');
            }
        } catch (_) {
            setStatus('Gagal terhubung ke server aplikasi. Silakan coba lagi.', 'error');
        } finally {
            busy = false;
            $('btn-identify').disabled = false;
        }
    });

    $('btn-run-demo').addEventListener('click', async function () {
        const wasteId = $('demo-sample-select').value;
        if (!wasteId || busy) {
            setStatus('Pilih salah satu contoh sampah pada bagian Mode Simulasi Demo terlebih dahulu.', 'error');
            return;
        }
        busy = true;
        try {
            const res = await fetch(routes.demo, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ waste_id: Number(wasteId) }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.item) {
                setStatus(data.message || 'Gagal menjalankan simulasi demo.', 'error');
                return;
            }
            $('results-area').classList.remove('hidden');
            $('results-list').innerHTML = renderResultCard(data.item, { isDemo: true, index: 0, totalObjects: 1 });
            $('feedback-box').classList.add('hidden');
            setStatus(data.message, 'neutral');
            $('results-area').scrollIntoView({ behavior: 'smooth', block: 'start' });
        } finally {
            busy = false;
        }
    });

    $('btn-ok').addEventListener('click', async function () {
        if (!currentLogId || busy) return;
        busy = true;
        try {
            const res = await fetch(routes.feedback, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ log_id: currentLogId, correct: 1 }),
            });
            if (res.ok) {
                $('feedback-actions').classList.add('hidden');
                $('feedback-msg').textContent = 'Terima kasih! Konfirmasi akurasi berhasil dicatat.';
                $('feedback-msg').className = 'mt-3 text-sm font-semibold text-emerald-700';
            }
        } finally {
            busy = false;
        }
    });

    $('btn-bad').addEventListener('click', function () {
        $('manual-select-box').classList.remove('hidden');
    });

    $('btn-save-manual').addEventListener('click', async function () {
        const wasteId = $('manual-waste-id').value;
        if (!currentLogId || !wasteId || busy) return;
        busy = true;
        try {
            const res = await fetch(routes.feedback, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ log_id: currentLogId, correct: 0, item_id: wasteId }),
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.item) {
                $('results-list').innerHTML = renderResultCard(data.item, { index: 0, totalObjects: 1 });
                $('feedback-actions').classList.add('hidden');
                $('manual-select-box').classList.add('hidden');
                $('feedback-msg').textContent = 'Koreksi jenis sampah disimpan dan panduan diperbarui.';
                $('feedback-msg').className = 'mt-3 text-sm font-semibold text-emerald-700';
            }
        } finally {
            busy = false;
        }
    });

    checkHealth();
})();
</script>
@endpush
