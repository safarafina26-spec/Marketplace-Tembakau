<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OfferNegotiationTest extends TestCase
{
    use RefreshDatabase;

    public function test_offer_counter_accept_and_conversation_isolation(): void
    {
        $category = Category::create(['name' => 'Tembakau Gunung', 'slug' => 'tembakau-gunung']);

        $petani = User::create([
            'name' => 'Petani Penjual',
            'email' => 'penjual@example.test',
            'phone' => '081255550001',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'verified',
        ]);

        $gudang = User::create([
            'name' => 'Gudang Pembeli',
            'email' => 'pembeli@example.test',
            'phone' => '081255550002',
            'password' => Hash::make('Secret1234'),
            'role' => 'gudang',
            'verification_status' => 'verified',
        ]);

        $intruder = User::create([
            'name' => 'Pihak Ketiga',
            'email' => 'intruder@example.test',
            'phone' => '081255550003',
            'password' => Hash::make('Secret1234'),
            'role' => 'pedagang',
            'verification_status' => 'verified',
        ]);

        $product = Product::create([
            'user_id' => $petani->id,
            'category_id' => $category->id,
            'name' => 'Tembakau Prancak Super',
            'slug' => 'tembakau-prancak-super',
            'tobacco_type' => 'Tembakau Gunung',
            'grade' => 'Super',
            'weight' => 50,
            'weight_unit' => 'kg',
            'initial_price' => 85000,
            'stock' => 300,
            'origin_kecamatan' => 'Kadur',
            'origin_location' => 'Desa Kadur',
            'description' => 'Tembakau kualitas super.',
            'status' => 'active',
        ]);

        // Gudang mengajukan penawaran
        $this->actingAs($gudang)->post("/marketplace/{$product->id}/offers", [
            'quantity' => 100,
            'offered_price' => 78000,
            'notes' => 'Ambil di lokasi.',
        ])->assertRedirect();

        $offer = Offer::firstOrFail();
        $conversation = Conversation::firstOrFail();

        // Petani mengajukan counter offer
        $this->actingAs($petani)->post("/offers/{$offer->id}/counter", [
            'offered_price' => 82000,
            'notes' => 'Pas 82rb/kg.',
        ])->assertRedirect();

        $offer->refresh();
        $this->assertSame('counter_offer', $offer->status);
        $this->assertSame('82000.00', $offer->offered_price);

        // Gudang mengirim pesan chat dan menerima penawaran
        $this->actingAs($gudang)->post("/negotiations/{$conversation->id}/messages", [
            'body' => 'Baik Pak, kami setuju 82rb/kg.',
        ])->assertRedirect();

        $this->actingAs($gudang)->post("/offers/{$offer->id}/accept")->assertRedirect();
        $offer->refresh();
        $this->assertSame('accepted', $offer->status);

        // Pihak ketiga tidak boleh membaca offer maupun chat milik orang lain
        $this->actingAs($intruder)->get("/offers/{$offer->id}")->assertStatus(403);
        $this->actingAs($intruder)->get("/negotiations/{$conversation->id}")->assertStatus(403);
        $this->actingAs($intruder)->get("/negotiations/{$conversation->id}/poll")->assertStatus(403);
    }
}
