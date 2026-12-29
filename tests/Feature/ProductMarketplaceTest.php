<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_petani_can_create_and_filter_product_and_other_seller_cannot_edit(): void
    {
        $category = Category::create(['name' => 'Tembakau Gunung', 'slug' => 'tembakau-gunung']);

        $petaniA = User::create([
            'name' => 'Petani A',
            'email' => 'petani.a@example.test',
            'phone' => '081211110001',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'verified',
        ]);
        $petaniA->profile()->create(['kecamatan' => 'Kadur', 'kabupaten' => 'Kabupaten Pamekasan', 'address' => 'Kadur']);

        $petaniB = User::create([
            'name' => 'Petani B',
            'email' => 'petani.b@example.test',
            'phone' => '081211110002',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'verified',
        ]);
        $petaniB->profile()->create(['kecamatan' => 'Pakong', 'kabupaten' => 'Kabupaten Pamekasan', 'address' => 'Pakong']);

        $this->actingAs($petaniA)->post('/products', [
            'name' => 'Tembakau Gunung Super Test',
            'category_id' => $category->id,
            'tobacco_type' => 'Tembakau Gunung',
            'variety' => 'Prancak 95',
            'grade' => 'Super',
            'weight' => 50,
            'weight_unit' => 'kg',
            'initial_price' => 90000,
            'stock' => 200,
            'origin_kecamatan' => 'Kadur',
            'origin_location' => 'Desa Kadur',
            'description' => 'Produk tembakau gunung kualitas super untuk pengujian.',
            'status' => 'active',
        ])->assertRedirect('/products');

        $product = Product::firstOrFail();

        // Petani B cannot edit or delete Petani A's product
        $this->actingAs($petaniB)->get("/products/{$product->id}/edit")->assertStatus(403);
        $this->actingAs($petaniB)->delete("/products/{$product->id}")->assertStatus(403);

        // Marketplace search & filter works
        $this->get('/marketplace?q=Prancak&kecamatan=Kadur&grade=Super')
            ->assertStatus(200)
            ->assertSee('Tembakau Gunung Super Test');
    }
}
