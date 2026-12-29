<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_verification_export_and_completed_order_review(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.p7@example.test',
            'phone' => '081277770001',
            'password' => Hash::make('Secret1234'),
            'role' => 'admin',
            'verification_status' => 'verified',
        ]);

        $petani = User::create([
            'name' => 'Petani P7',
            'email' => 'petani.p7@example.test',
            'phone' => '081277770002',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'pending',
        ]);

        $gudang = User::create([
            'name' => 'Gudang P7',
            'email' => 'gudang.p7@example.test',
            'phone' => '081277770003',
            'password' => Hash::make('Secret1234'),
            'role' => 'gudang',
            'verification_status' => 'verified',
        ]);

        // Admin dashboard & verify user
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->assertSee('Dashboard Admin TEMBAKAU MADURA');
        $this->actingAs($admin)->post("/admin/users/{$petani->id}/verify", [
            'verification_status' => 'verified',
        ])->assertRedirect();
        $this->assertSame('verified', $petani->fresh()->verification_status);

        // Admin category & export
        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Krosok Super'])->assertRedirect();
        $this->actingAs($admin)->get('/admin/export/transactions')->assertStatus(200);

        // Review hanya boleh jika order selesai
        $category = Category::firstOrFail();
        $product = Product::create([
            'user_id' => $petani->id,
            'category_id' => $category->id,
            'name' => 'Tembakau Review',
            'slug' => 'tembakau-review',
            'tobacco_type' => 'Gunung',
            'grade' => 'Super',
            'weight' => 50,
            'weight_unit' => 'kg',
            'initial_price' => 80000,
            'stock' => 100,
            'origin_kecamatan' => 'Kadur',
            'origin_location' => 'Kadur',
            'description' => 'Produk untuk uji review.',
            'status' => 'active',
        ]);

        $offer = Offer::create([
            'offer_code' => 'OFR-REV-1',
            'product_id' => $product->id,
            'seller_id' => $petani->id,
            'buyer_id' => $gudang->id,
            'initial_price' => 80000,
            'offered_price' => 75000,
            'quantity' => 50,
            'status' => 'accepted',
            'last_offered_by' => $gudang->id,
            'offered_at' => now(),
        ]);

        $order = Order::create([
            'order_code' => 'ORD-REV-1',
            'offer_id' => $offer->id,
            'product_id' => $product->id,
            'seller_id' => $petani->id,
            'buyer_id' => $gudang->id,
            'agreed_price' => 75000,
            'quantity' => 50,
            'total_amount' => 3750000,
            'status' => 'menunggu_konfirmasi',
        ]);

        // Belum selesai -> ditolak dengan error
        $this->actingAs($gudang)->post("/orders/{$order->id}/reviews", [
            'rating' => 5,
            'comment' => 'Bagus',
        ])->assertSessionHasErrors('review');

        // Selesai -> berhasil
        $order->update(['status' => 'selesai']);
        $this->actingAs($gudang)->post("/orders/{$order->id}/reviews", [
            'rating' => 5,
            'comment' => 'Kualitas sesuai kesepakatan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'reviewer_id' => $gudang->id,
            'reviewee_id' => $petani->id,
            'rating' => 5,
        ]);
    }
}
