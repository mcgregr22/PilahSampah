<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sampah Organik',
                'slug' => 'organik',
                'description' => 'Sampah alami yang berasal dari sisa makhluk hidup seperti sisa makanan, kulit buah, sayuran, dan daun kering yang mudah terurai.',
                'characteristics' => 'Mudah membusuk, mengandung kadar air tinggi atau serat alami, dapat diolah menjadi kompos, pupuk cair, atau eco-enzyme.',
                'image' => 'images/categories/organik.svg',
                'icon' => 'leaf',
                'color' => '#15803d',
                'ink' => '#ffffff',
                'bin_type' => 'organik',
                'bin_label' => 'Bak Hijau (Organik)',
                'sort_order' => 1,
            ],
            [
                'name' => 'Sampah Anorganik',
                'slug' => 'anorganik',
                'description' => 'Sampah berbahan plastik, kertas, kardus, logam, dan kaca yang sulit terurai secara alami namun bernilai daur ulang tinggi.',
                'characteristics' => 'Kering atau dapat dibersihkan, tidak cepat membusuk, umumnya diterima oleh bank sampah dan fasilitas daur ulang.',
                'image' => 'images/categories/anorganik.svg',
                'icon' => 'recycle',
                'color' => '#d97706',
                'ink' => '#ffffff',
                'bin_type' => 'anorganik',
                'bin_label' => 'Bak Kuning / Biru (Anorganik & Kertas)',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sampah B3 (Bahan Berbahaya dan Beracun)',
                'slug' => 'b3',
                'description' => 'Limbah rumah tangga yang mengandung zat berbahaya atau beracun seperti baterai bekas, lampu tertentu, obat kedaluwarsa, dan limbah elektronik.',
                'characteristics' => 'Berisiko mencemari tanah dan air serta membahayakan kesehatan bila dibuang ke tempat sampah umum; wajib dikelola khusus.',
                'image' => 'images/categories/b3.svg',
                'icon' => 'alert-triangle',
                'color' => '#dc2626',
                'ink' => '#ffffff',
                'bin_type' => 'b3',
                'bin_label' => 'Bak Merah (B3 / Berbahaya)',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sampah Residu',
                'slug' => 'residu',
                'description' => 'Sampah yang belum dapat didaur ulang melalui fasilitas umum atau sudah terkontaminasi seperti popok sekali pakai, tisu kotor, styrofoam, dan sachet berlapis.',
                'characteristics' => 'Sulit diproses ulang secara konvensional, terkontaminasi minyak/cairan tubuh, sehingga dipisahkan agar tidak mencemari sampah daur ulang.',
                'image' => 'images/categories/residu.svg',
                'icon' => 'trash-2',
                'color' => '#374151',
                'ink' => '#ffffff',
                'bin_type' => 'residu',
                'bin_label' => 'Bak Abu-abu / Hitam (Residu)',
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $row) {
            Category::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
