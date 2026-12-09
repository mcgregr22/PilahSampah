<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Waste;
use Illuminate\Database\Seeder;

/**
 * DATA DEMONSTRASI (DEMO).
 * Lokasi di bawah ini merupakan data contoh untuk demonstrasi aplikasi PilahSampah,
 * bukan rekomendasi lokasi nyata yang telah diverifikasi di lapangan.
 */
class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $wastes = Waste::all()->keyBy('slug');

        $locations = [
            [
                'name' => 'Bank Sampah Hijau Lestari (DEMO)',
                'slug' => 'bank-sampah-hijau-lestari-demo',
                'facility_type' => 'bank_sampah',
                'address' => 'Jl. Pendidikan No. 12 (Contoh Lokasi Demo)',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'latitude' => -6.9147440,
                'longitude' => 107.6098100,
                'phone' => null,
                'operating_hours' => 'Sabtu 08.00–12.00 WIB (Contoh Demo)',
                'description' => 'Data contoh demonstrasi untuk layanan bank sampah yang menerima sampah anorganik terpilah dan bersih.',
                'verification_status' => 'demo',
                'wastes' => ['botol-plastik', 'gelas-plastik', 'kardus-bersih', 'kertas', 'kaleng-minuman', 'botol-kaca'],
            ],
            [
                'name' => 'Sentra Pengumpulan Daur Ulang Kampus (DEMO)',
                'slug' => 'sentra-daur-ulang-kampus-demo',
                'facility_type' => 'daur_ulang',
                'address' => 'Area Parkir Timur Sektor Edukasi (Contoh Lokasi Demo)',
                'city' => 'Sleman',
                'province' => 'DI Yogyakarta',
                'latitude' => -7.7713850,
                'longitude' => 110.3774990,
                'phone' => null,
                'operating_hours' => 'Senin–Jumat 09.00–16.00 WIB (Contoh Demo)',
                'description' => 'Data contoh titik pengumpulan sampah daur ulang untuk mahasiswa dan penghuni kos di sekitar kawasan pendidikan.',
                'verification_status' => 'demo',
                'wastes' => ['botol-plastik', 'gelas-plastik', 'kantong-plastik', 'kardus-bersih', 'kertas', 'kaleng-minuman', 'kaleng-makanan'],
            ],
            [
                'name' => 'Titik Penampungan Limbah B3 & E-Waste (DEMO)',
                'slug' => 'titik-penampungan-b3-ewaste-demo',
                'facility_type' => 'sampah_khusus',
                'address' => 'Jl. Lingkungan Terpadu No. 5 (Contoh Lokasi Demo)',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'latitude' => -6.2614930,
                'longitude' => 106.8106000,
                'phone' => null,
                'operating_hours' => 'Senin–Sabtu 08.30–15.30 WIB (Contoh Demo)',
                'description' => 'Data contoh fasilitas penampungan sampah khusus rumah tangga seperti baterai bekas, lampu, dan perangkat elektronik kecil.',
                'verification_status' => 'demo',
                'wastes' => ['baterai', 'lampu-bekas', 'elektronik-kecil', 'obat-kedaluwarsa'],
            ],
            [
                'name' => 'Rumah Kompos & TPS 3R Warga (DEMO)',
                'slug' => 'rumah-kompos-tps-3r-warga-demo',
                'facility_type' => 'pengolahan',
                'address' => 'Jl. Taman Asri Blok C (Contoh Lokasi Demo)',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'latitude' => -7.2574720,
                'longitude' => 112.7520880,
                'phone' => null,
                'operating_hours' => 'Senin–Sabtu 07.30–14.00 WIB (Contoh Demo)',
                'description' => 'Data contoh fasilitas pengolahan sampah organik rumah tangga menjadi pupuk kompos dan budidaya maggot.',
                'verification_status' => 'demo',
                'wastes' => ['sisa-makanan', 'kulit-buah-sayur', 'daun-kering', 'ampas-kopi-teh'],
            ],
            [
                'name' => 'Bank Sampah Pelita Kos (DEMO)',
                'slug' => 'bank-sampah-pelita-kos-demo',
                'facility_type' => 'bank_sampah',
                'address' => 'Jl. Melati Raya No. 21 (Contoh Lokasi Demo)',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'latitude' => -6.9932000,
                'longitude' => 110.4203000,
                'phone' => null,
                'operating_hours' => 'Minggu 08.00–11.30 WIB (Contoh Demo)',
                'description' => 'Data contoh bank sampah lingkungan yang membantu penghuni kos menyalurkan plastik, kertas, kaleng, dan kaca.',
                'verification_status' => 'demo',
                'wastes' => ['botol-plastik', 'kardus-bersih', 'kertas', 'kaleng-makanan', 'botol-kaca'],
            ],
            [
                'name' => 'Drop-off Daur Ulang & B3 Terpadu (DEMO)',
                'slug' => 'dropoff-daur-ulang-b3-terpadu-demo',
                'facility_type' => 'sampah_khusus',
                'address' => 'Jl. Raya Margonda Sektor 3 (Contoh Lokasi Demo)',
                'city' => 'Depok',
                'province' => 'Jawa Barat',
                'latitude' => -6.3855890,
                'longitude' => 106.8307110,
                'phone' => null,
                'operating_hours' => 'Selasa–Minggu 09.00–17.00 WIB (Contoh Demo)',
                'description' => 'Data contoh titik penyaluran terpadu untuk sampah anorganik bersih sekaligus limbah elektronik kecil.',
                'verification_status' => 'demo',
                'wastes' => ['botol-plastik', 'kaleng-minuman', 'kardus-bersih', 'baterai', 'elektronik-kecil'],
            ],
        ];

        foreach ($locations as $row) {
            $wasteSlugs = $row['wastes'];
            unset($row['wastes']);

            $location = Location::updateOrCreate(['slug' => $row['slug']], $row);

            $syncIds = [];
            foreach ($wasteSlugs as $slug) {
                if ($waste = $wastes->get($slug)) {
                    $syncIds[$waste->id] = ['notes' => 'Kondisi bersih dan terpilah (data demo)'];
                }
            }

            $location->wastes()->sync($syncIds);
        }
    }
}
