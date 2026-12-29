<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tembakau Gunung', 'slug' => 'tembakau-gunung', 'description' => 'Tembakau dataran tinggi Pamekasan dengan aroma kuat dan kadar nikotin tinggi.'],
            ['name' => 'Tembakau Tegal', 'slug' => 'tembakau-tegal', 'description' => 'Tembakau lahan tegalan khas Madura dengan warna kuning keemasan.'],
            ['name' => 'Tembakau Sawah', 'slug' => 'tembakau-sawah', 'description' => 'Tembakau lahan sawah dengan tekstur daun halus dan rasa ringan.'],
            ['name' => 'Rajangan Halus', 'slug' => 'rajangan-halus', 'description' => 'Tembakau siap olah hasil rajangan tradisional halus.'],
            ['name' => 'Krosok Kering', 'slug' => 'krosok-kering', 'description' => 'Daun tembakau utuh kering siap kirim ke gudang pabrik.'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
