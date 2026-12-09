<?php

return [
    // Alamat layanan Python (YOLO). Jalankan di PowerShell: uvicorn app:app --host 127.0.0.1 --port 8001
    'yolo_url' => env('YOLO_URL', 'http://127.0.0.1:8001'),

    // Batas waktu tunggu request prediksi (detik) dan pengecekan /health.
    'yolo_timeout' => (int) env('YOLO_TIMEOUT', 20),
    'yolo_health_timeout' => (int) env('YOLO_HEALTH_TIMEOUT', 2),

    // Di bawah nilai ini, hasil scan dianggap "tidak yakin" dan pengguna diarahkan mencari manual.
    'min_confidence' => (float) env('YOLO_MIN_CONFIDENCE', 0.5),

    // Target akurasi kuis sesudah panduan (dipakai di halaman metrik).
    'target_accuracy' => 0.8,

    // Jenis fasilitas penyaluran sampah.
    'facility_types' => [
        'bank_sampah' => 'Bank Sampah',
        'daur_ulang' => 'Tempat Pengumpulan Daur Ulang',
        'sampah_khusus' => 'Penampungan Sampah Khusus (B3)',
        'pengolahan' => 'Fasilitas Pengolahan / Rumah Kompos',
    ],

    /**
     * Konfigurasi jenis dan warna BAK SAMPAH (mudah diubah sesuai aturan daerah / bank sampah).
     * Mengacu pada pedoman umum pemilahan sampah 5 wadah (Permen LHK / standar KLHK):
     * - Hijau: Organik (mudah terurai)
     * - Kuning: Anorganik / Guna Ulang & Daur Ulang (plastik, logam, kaca)
     * - Biru: Kertas & kardus kering
     * - Merah: Bahan Berbahaya dan Beracun (B3)
     * - Abu-abu/Hitam: Residu
     *
     * CATATAN VERIFIKASI: Pembagian warna bak (mis. 3 warna vs 5 warna) berbeda di tiap daerah/kampus.
     * Sesuaikan entri di bawah ini dengan fasilitas tempat sampah di lokasi penelitian Anda.
     */
    'bins' => [
        'organik' => [
            'label' => 'Bak Hijau (Organik)',
            'short_label' => 'Organik',
            'color_name' => 'Hijau',
            'color' => '#15803d',
            'ink' => '#ffffff',
            'description' => 'Untuk sampah alami yang mudah terurai seperti sisa makanan, buah, sayur, dan daun.',
            'source_note' => 'Pedoman umum KLHK (verifikasi aturan kompos/bank sampah setempat).',
        ],
        'anorganik' => [
            'label' => 'Bak Kuning (Anorganik / Daur Ulang)',
            'short_label' => 'Anorganik',
            'color_name' => 'Kuning',
            'color' => '#eab308',
            'ink' => '#1f1a00',
            'description' => 'Untuk kemasan plastik bersih, kaleng/logam, dan kaca agar dapat didaur ulang atau disetor ke bank sampah.',
            'source_note' => 'Pedoman umum KLHK (sebagian daerah menggabungkan kertas ke bak kuning).',
        ],
        'kertas' => [
            'label' => 'Bak Biru (Kertas & Kardus)',
            'short_label' => 'Kertas',
            'color_name' => 'Biru',
            'color' => '#2563eb',
            'ink' => '#ffffff',
            'description' => 'Untuk kertas HVS, koran, majalah, dan kardus kering yang tidak berminyak.',
            'source_note' => 'Pedoman umum 5 wadah KLHK (jika hanya tersedia 3 warna bak, masukkan ke bak kuning/anorganik).',
        ],
        'b3' => [
            'label' => 'Bak Merah (B3 / Berbahaya)',
            'short_label' => 'B3',
            'color_name' => 'Merah',
            'color' => '#dc2626',
            'ink' => '#ffffff',
            'description' => 'Untuk limbah berbahaya dan beracun seperti baterai bekas, lampu, obat kedaluwarsa, dan elektronik kecil.',
            'source_note' => 'Pedoman pengelolaan limbah B3 rumah tangga KLHK (wajib dipisah dari sampah umum).',
        ],
        'residu' => [
            'label' => 'Bak Abu-abu / Hitam (Residu)',
            'short_label' => 'Residu',
            'color_name' => 'Abu-abu / Hitam',
            'color' => '#374151',
            'ink' => '#ffffff',
            'description' => 'Untuk sampah yang sulit didaur ulang atau terkontaminasi seperti popok, tisu kotor, styrofoam, dan sachet berlapis.',
            'source_note' => 'Pedoman umum KLHK (diangkut menuju TPA).',
        ],
    ],

    /**
     * Kategori jenis material sampah untuk filter panduan, detail kategori, dan kuis.
     */
    'categories' => [
        'organik' => [
            'label' => 'Organik',
            'color' => '#15803d',
            'ink' => '#ffffff',
            'bin_type' => 'organik',
            'bin' => 'Bak Hijau (Organik) / wadah kompos',
            'description' => 'Sampah yang berasal dari sisa makhluk hidup (sisa makanan, buah, sayur, dan daun) yang mudah terurai secara alami.',
            'steps' => [
                'Pisahkan sampah organik dari plastik, karet, dan kemasan pembungkus.',
                'Tiriskan cairan atau kuah berlebih agar wadah tidak cepat berbau.',
                'Masukkan ke tempat sampah hijau khusus organik atau wadah komposter.',
            ],
            'tips' => [
                'Sisa sayur dan kulit buah dapat diolah menjadi kompos atau eco-enzyme.',
                'Pastikan sisa makanan sudah tidak panas sebelum masuk wadah tertutup.',
            ],
        ],
        'plastik' => [
            'label' => 'Plastik daur ulang',
            'color' => '#eab308',
            'ink' => '#1f1a00',
            'bin_type' => 'anorganik',
            'bin' => 'Bak Kuning (Anorganik) / setor ke bank sampah',
            'description' => 'Botol minum PET, gelas plastik, botol HDPE, dan kantong plastik bersih yang masih bernilai daur ulang.',
            'steps' => [
                'Kosongkan sisa cairan atau minuman di dalam wadah plastik.',
                'Bilas ringan dengan air bila masih lengket atau manis, lalu tiriskan.',
                'Remukkan botol agar hemat ruang dan buang ke bak kuning (anorganik).',
            ],
            'tips' => [
                'Plastik yang berminyak berat dan sulit dibersihkan sebaiknya masuk kategori residu.',
                'Lepas tutup botol bila bank sampah setempat memisahkan jenis plastiknya.',
            ],
        ],
        'kertas' => [
            'label' => 'Kertas & kardus',
            'color' => '#2563eb',
            'ink' => '#ffffff',
            'bin_type' => 'kertas',
            'bin' => 'Bak Biru (Kertas) / setor ke bank sampah',
            'description' => 'Kardus paket, koran, kertas HVS, dan majalah dalam kondisi kering serta bebas minyak.',
            'steps' => [
                'Lepaskan lakban, stiker plastik, atau klip logam bila memungkinkan.',
                'Lipat atau ratakan kardus agar tidak memakan tempat.',
                'Simpan di tempat kering dan masukkan ke bak biru khusus kertas.',
            ],
            'tips' => [
                'Kertas/kardus yang terkena minyak makanan (mis. kotak pizza berminyak) tidak bisa didaur ulang dan masuk bak residu.',
                'Kertas struk belanja (termal) umumnya tidak ikut didaur ulang bersama HVS.',
            ],
        ],
        'kaca' => [
            'label' => 'Kaca',
            'color' => '#0d9488',
            'ink' => '#ffffff',
            'bin_type' => 'anorganik',
            'bin' => 'Bak Kuning / wadah khusus kaca (hati-hati pecah)',
            'description' => 'Botol kaca, toples/jar kaca, maupun pecahan kaca yang perlu ditangani aman agar tidak melukai petugas.',
            'steps' => [
                'Bilas botol atau toples kaca dari sisa makanan/minuman dan lepas tutupnya.',
                'Jika kaca pecah, bungkus rapat dengan kardus/kertas tebal dan beri label "PECAHAN KACA".',
                'Letakkan di wadah anorganik terpisah atau serahkan ke bank sampah.',
            ],
            'tips' => [
                'Jangan mencampur pecahan kaca langsung dengan plastik atau sampah lain tanpa pelindung.',
            ],
        ],
        'logam' => [
            'label' => 'Logam & kaleng',
            'color' => '#64748b',
            'ink' => '#ffffff',
            'bin_type' => 'anorganik',
            'bin' => 'Bak Kuning (Anorganik) / setor ke pengepul atau bank sampah',
            'description' => 'Kaleng minuman aluminium dan kaleng makanan berbahan logam yang dapat dilebur dan didaur ulang.',
            'steps' => [
                'Kosongkan dan bilas kaleng dari sisa minuman atau makanan.',
                'Tekuk tepi tutup kaleng makanan ke dalam agar tidak melukai tangan.',
                'Pipihkan kaleng minuman bila perlu, lalu masukkan ke bak kuning.',
            ],
            'tips' => [
                'Kaleng aerosol bertekanan atau bekas cat beracun perlu dicek aturan B3 setempat.',
            ],
        ],
        'b3' => [
            'label' => 'B3 / berbahaya',
            'color' => '#dc2626',
            'ink' => '#ffffff',
            'bin_type' => 'b3',
            'bin' => 'Bak Merah (B3) / serahkan ke titik drop-off B3',
            'description' => 'Bahan Berbahaya dan Beracun rumah tangga seperti baterai, lampu TL/LED, dan komponen elektronik kecil.',
            'steps' => [
                'Jangan pernah mencampur limbah B3 ke tempat sampah organik maupun umum.',
                'Simpan dalam wadah tertutup atau kemasan aslinya agar tidak pecah/bocor.',
                'Masukkan ke bak merah khusus B3 atau antar ke titik pengumpulan B3/e-waste.',
            ],
            'tips' => [
                'Tutup kutub baterai bekas dengan selotip bila dikumpulkan bersama untuk mencegah korsleting.',
            ],
        ],
        'residu' => [
            'label' => 'Residu',
            'color' => '#374151',
            'ink' => '#ffffff',
            'bin_type' => 'residu',
            'bin' => 'Bak Abu-abu / Hitam (Residu, diangkut ke TPA)',
            'description' => 'Sampah yang belum dapat didaur ulang secara umum atau sudah terkontaminasi kotoran/minyak (sachet berlapis, styrofoam, tisu, popok).',
            'steps' => [
                'Kosongkan sisa cairan atau isi sebelum dibuang.',
                'Untuk sampah higienis (masker, tisu, popok), bungkus rapat sebelum masuk tempat sampah.',
                'Buang ke bak residu (abu-abu/hitam) agar tidak mencemari sampah daur ulang.',
            ],
            'tips' => [
                'Beberapa bank sampah menerima sachet bersih untuk ecobrick atau kerajinan — cek aturan titik penyaluran terdekat.',
            ],
        ],
    ],
];
