<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $petani = User::where('email', 'petani@tembakaumadura.test')->first();
        $pengepul = User::where('email', 'pengepul@tembakaumadura.test')->first();
        $gunung = Category::where('slug', 'tembakau-gunung')->first();
        $tegal = Category::where('slug', 'tembakau-tegal')->first();
        $rajangan = Category::where('slug', 'rajangan-halus')->first();

        if (! $petani || ! $gunung) {
            return;
        }

        $samples = [
            [
                'user_id' => $petani->id,
                'category_id' => $gunung->id,
                'name' => '[Contoh] Tembakau Gunung Prancak 95 Super Kadur',
                'slug' => 'contoh-tembakau-gunung-prancak-95-super-kadur',
                'tobacco_type' => 'Tembakau Gunung',
                'variety' => 'Prancak 95',
                'grade' => 'Super',
                'weight' => 50,
                'weight_unit' => 'kg',
                'initial_price' => 85000,
                'stock' => 600,
                'origin_kecamatan' => 'Kadur',
                'origin_location' => 'Desa Kertagena Tengah, Kec. Kadur, Pamekasan',
                'description' => 'Data contoh: Hasil panen tembakau gunung varietas Prancak 95 petikan tengah, warna kuning keemasan, aroma wangi kuat.',
                'status' => 'active',
                'views_count' => 42,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $petani->id,
                'category_id' => ($tegal ?? $gunung)->id,
                'name' => '[Contoh] Tembakau Tegal Grade A Pegantenan',
                'slug' => 'contoh-tembakau-tegal-grade-a-pegantenan',
                'tobacco_type' => 'Tembakau Tegal',
                'variety' => 'Cangkring',
                'grade' => 'Grade A',
                'weight' => 40,
                'weight_unit' => 'kg',
                'initial_price' => 68000,
                'stock' => 450,
                'origin_kecamatan' => 'Pegantenan',
                'origin_location' => 'Kec. Pegantenan, Kabupaten Pamekasan',
                'description' => 'Data contoh: Tembakau tegal kering matahari, kadar air terjaga, siap untuk pengepul dan gudang.',
                'status' => 'active',
                'views_count' => 29,
                'published_at' => now()->subDay(),
            ],
            [
                'user_id' => ($pengepul ?? $petani)->id,
                'category_id' => ($rajangan ?? $gunung)->id,
                'name' => '[Contoh] Rajangan Halus Pakong Grade B',
                'slug' => 'contoh-rajangan-halus-pakong-grade-b',
                'tobacco_type' => 'Rajangan Halus',
                'variety' => 'Prancak N1',
                'grade' => 'Grade B',
                'weight' => 25,
                'weight_unit' => 'kg',
                'initial_price' => 54000,
                'stock' => 300,
                'origin_kecamatan' => 'Pakong',
                'origin_location' => 'Jl. Raya Pakong, Kabupaten Pamekasan',
                'description' => 'Data contoh: Tembakau rajangan halus seragam, cocok untuk kebutuhan pedagang maupun mitra pabrik.',
                'status' => 'active',
                'views_count' => 18,
                'published_at' => now()->subHours(10),
            ],
        ];

        foreach ($samples as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
