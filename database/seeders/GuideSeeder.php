<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Guide;
use App\Models\Waste;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        $wastes = Waste::all()->keyBy('slug');

        $guides = [
            [
                'waste_slug' => 'botol-plastik',
                'category_slug' => 'anorganik',
                'title' => 'Cara Memilah Botol Plastik agar Bernilai Daur Ulang',
                'slug' => 'cara-memilah-botol-plastik',
                'description' => 'Panduan praktis menyiapkan botol minum plastik PET sebelum dimasukkan ke bak anorganik atau disetor ke bank sampah.',
                'materials' => [
                    'Air bersih secukupnya untuk membilas',
                    'Wadah atau kantong khusus sampah plastik kering',
                    'Opsional: kotak kecil untuk mengumpulkan tutup botol',
                ],
                'steps' => [
                    'Pastikan isi minuman di dalam botol benar-benar habis agar tidak mencemari sampah lain.',
                    'Bilas bagian dalam botol dengan sedikit air, lalu tiriskan hingga kering.',
                    'Lepaskan label plastik tipis dan pisahkan tutup botol jika bank sampah tujuan memisahkan jenis plastiknya.',
                    'Remukkan atau pipihkan botol memanjang agar menghemat ruang penyimpanan di kamar kos atau dapur.',
                    'Simpan di wadah kering khusus anorganik sampai siap disetor ke bank sampah atau dibuang ke bak kuning.',
                ],
                'safety_tips' => 'Hindari mencampur botol bekas minuman manis dengan kertas atau kardus karena cairan yang menetes dapat merusak bahan daur ulang lainnya.',
                'image' => 'images/wastes/botol-plastik.svg',
                'is_featured' => true,
            ],
            [
                'waste_slug' => 'gelas-plastik',
                'category_slug' => 'anorganik',
                'title' => 'Cara Membersihkan Kemasan Sebelum Didaur Ulang',
                'slug' => 'cara-membersihkan-kemasan-sebelum-didaur-ulang',
                'description' => 'Langkah cepat membersihkan gelas plastik, botol kaca, dan kaleng makanan agar bebas bau, tidak mengundang semut, dan diterima fasilitas daur ulang.',
                'materials' => [
                    'Air bilasan (bisa menggunakan air bekas cucian piring pertama)',
                    'Sedikit sabun cuci piring untuk kemasan berminyak',
                    'Kain lap atau rak peniris sederhana',
                ],
                'steps' => [
                    'Kosongkan sisa makanan, saus, atau minuman ke wadah sampah organik atau saluran yang sesuai (untuk cairan non-minyak).',
                    'Bilas kemasan plastik atau kaleng sekali hingga dua kali sampai tidak terasa lengket.',
                    'Untuk kaleng makanan bersaus atau berminyak, gunakan sedikit sabun dan bilas bersih.',
                    'Tiriskan kemasan terbalik hingga kering sebelum dimasukkan ke wadah sampah anorganik.',
                ],
                'safety_tips' => 'Berhati-hatilah terhadap tepi tajam pada kaleng makanan yang baru dibuka; tekuk tutup kaleng ke arah dalam sebelum mencucinya.',
                'image' => 'images/guides/cuci-kemasan.svg',
                'is_featured' => true,
            ],
            [
                'waste_slug' => 'sisa-makanan',
                'category_slug' => 'organik',
                'title' => 'Cara Memisahkan Sampah Organik di Rumah & Kos',
                'slug' => 'cara-memisahkan-sampah-organik',
                'description' => 'Cara mudah memisahkan sisa makanan, kulit buah, dan potongan sayur agar tidak menimbulkan bau menyengat di dapur maupun kamar kos.',
                'materials' => [
                    'Wadah kecil bertutup rapat (misalnya ember atau toples bekas)',
                    'Saringan kecil atau tisu dapur untuk meniriskan kuah',
                    'Opsional: daun kering atau serbuk kayu untuk menyerap lembap',
                ],
                'steps' => [
                    'Siapkan satu wadah kecil bertutup khusus untuk sampah dapur harian.',
                    'Selalu pisahkan plastik pembungkus, tusuk sate, dan karet gelang sebelum membuang sisa makanan.',
                    'Tiriskan kuah atau air berlebih sebelum memasukkan sisa makanan ke wadah organik.',
                    'Kosongkan wadah organik setiap 1–2 hari ke bak hijau, lubang biopori, atau rumah kompos terdekat.',
                ],
                'safety_tips' => 'Pastikan makanan panas sudah dingin sebelum dimasukkan ke wadah tertutup agar tidak memicu pengembunan berlebih dan bau cepat muncul.',
                'image' => 'images/guides/pisah-organik.svg',
                'is_featured' => true,
            ],
            [
                'waste_slug' => 'kardus-bersih',
                'category_slug' => 'anorganik',
                'title' => 'Cara Menyimpan Sampah Daur Ulang di Ruang Terbatas',
                'slug' => 'cara-menyimpan-sampah-daur-ulang',
                'description' => 'Tips menata dan menyimpan kardus, kertas, botol plastik, dan kaleng secara rapi di kamar kos atau rumah minimalis hingga waktu penyetoran.',
                'materials' => [
                    '2 tas belanja guna ulang atau kardus besar sebagai penyimpan',
                    'Tali rafia atau selotip kertas untuk mengikat tumpukan kardus',
                ],
                'steps' => [
                    'Kelompokkan sampah bersih menjadi dua kelompok besar: kertas/kardus dan botol/kaleng.',
                    'Lipat semua kardus menjadi lembaran datar lalu ikat atau selipkan di celah lemari/dinding.',
                    'Pipihkan botol plastik dan kaleng yang sudah kering, lalu simpan dalam tas kain atau karung terpisah.',
                    'Letakkan wadah penyimpanan di area kering yang tidak terkena tampias air hujan.',
                    'Jadwalkan penyetoran ke bank sampah atau tempat pengumpulan daur ulang setiap 2–4 minggu.',
                ],
                'safety_tips' => 'Jangan menyimpan botol atau toples kaca di tempat tinggi atau mudah tersenggol agar tidak pecah.',
                'image' => 'images/guides/simpan-daur-ulang.svg',
                'is_featured' => true,
            ],
            [
                'waste_slug' => 'baterai',
                'category_slug' => 'b3',
                'title' => 'Cara Menangani Baterai Bekas dengan Aman',
                'slug' => 'cara-menangani-baterai-bekas',
                'description' => 'Prosedur keselamatan rumah tangga untuk menyimpan dan menyalurkan baterai bekas agar tidak bocor, korslet, atau mencemari lingkungan.',
                'materials' => [
                    'Selotip listrik atau selotip bening',
                    'Toples plastik kering atau kotak berpenutup rapat',
                    'Label bertuliskan "Limbah B3 - Baterai Bekas"',
                ],
                'steps' => [
                    'Keluarkan baterai habis pakai dari perangkat elektronik segera setelah daya habis untuk mencegah kebocoran cairan.',
                    'Tutup kedua ujung kutub positif (+) dan negatif (-) baterai dengan selotip agar tidak saling bersentuhan dan memicu korsleting.',
                    'Masukkan baterai ke wadah plastik atau kotak kering berpenutup yang jauh dari sumber panas.',
                    'Berikan label jelas pada wadah dan jauhkan dari jangkauan anak-anak.',
                    'Serahkan ke bak merah (B3) atau titik penampungan sampah khusus B3 / e-waste.',
                ],
                'safety_tips' => 'Jangan pernah membakar baterai, membongkarnya, atau membuangnya ke tempat sampah umum. Jika baterai bocor, gunakan sarung tangan atau tisu tebal saat memegangnya lalu cuci tangan dengan sabun.',
                'image' => 'images/guides/aman-baterai.svg',
                'is_featured' => true,
            ],
        ];

        foreach ($guides as $row) {
            $waste = $wastes->get($row['waste_slug']);
            $category = $categories->get($row['category_slug']);

            Guide::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'waste_id' => $waste?->id,
                    'category_id' => $category?->id,
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'materials' => $row['materials'],
                    'steps' => $row['steps'],
                    'safety_tips' => $row['safety_tips'],
                    'image' => $row['image'],
                    'is_featured' => $row['is_featured'],
                ]
            );
        }
    }
}
