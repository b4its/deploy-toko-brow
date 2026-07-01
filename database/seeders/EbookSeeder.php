<?php

namespace Database\Seeders;

use App\Models\Ebook;
use Illuminate\Database\Seeder;

class EbookSeeder extends Seeder
{
    public function run(): void
    {
        $ebooks = [
            [
                'title'          => 'Resep Brownies Klasik Toko Brow',
                'description'    => 'Kumpulan resep brownies autentik khas Toko Brow yang telah menemani pelanggan sejak 2005. Dari dapur rumah di Bandung hingga meja kafe modern.',
                'author'         => 'Timotius Lubech',
                'category'       => 'Resep',
                'pages'          => 48,
                'published_year' => 2024,
                'cover_image'    => null,
                'file_path'      => 'ebooks/placeholder.pdf',
                'is_active'      => true,
                'sort_order'     => 1,
            ],
            [
                'title'          => 'Panduan Memilih Kopi yang Tepat',
                'description'    => 'Mengenal biji kopi pilihan, metode seduh, dan cara menemukan rasa yang pas untuk menemani brownies favorit kamu.',
                'author'         => 'Timotius Lubech',
                'category'       => 'Panduan',
                'pages'          => 36,
                'published_year' => 2024,
                'cover_image'    => null,
                'file_path'      => 'ebooks/placeholder.pdf',
                'is_active'      => true,
                'sort_order'     => 2,
            ],
            [
                'title'          => 'Cerita di Balik Toko Brow',
                'description'    => 'Perjalanan Toko Brow dari Atika Brownies hingga menjadi ruang tenang di tengah kota Samarinda.',
                'author'         => 'Timotius Lubech',
                'category'       => 'Cerita',
                'pages'          => 24,
                'published_year' => 2025,
                'cover_image'    => null,
                'file_path'      => 'ebooks/placeholder.pdf',
                'is_active'      => true,
                'sort_order'     => 3,
            ],
        ];

        foreach ($ebooks as $data) {
            Ebook::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
