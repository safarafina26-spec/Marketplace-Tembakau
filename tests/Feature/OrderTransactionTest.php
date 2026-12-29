<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_creation_reserves_stock_locks_agreed_price_and_prevents_oversell(): void
    {
        $category = Category::create(['name' => 'Tembakau Tegal', 'slug' => 'tembakau-tegal']);

        $petani = User::create([
            'name' => 'Petani Order',
            'email' => 'petani.ord@example.test',
            'phone' => '081266660001',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'verified',
        ]);

        $gudang = User::create([
            'name' => 'Gudang Order',
            'email' => 'gudang.ord@example.test',
            'phone' => '081266660002',
            'password' => Hash::make('Secret1234'),
            'role' => 'gudang',
            'verification_status' => 'verified',
        ]);

        $product = Product::create([
            'user_id' => $petani->id,
            'category_id' => $category->id,
            'name' => 'Tembakau Tegal Grade A',
            'slug' => 'tembakau-tegal-grade-a',
            'tobacco_type' => 'Tembakau Tegal',
            'grade' => 'Grade A',
            'weight' => 40,
            'weight_unit' => 'kg',
            'initial_price' => 70000,
            'stock' => 100,
            'origin_kecamatan' => 'Pegantenan',
            'origin_location' => 'Pegantenan',
            'description' => 'Tembakau tegal berkualitas.',
            'status' => 'active',
        ]);

        $offer = Offer::create([
            'offer_code' => 'OFR-TEST-001',
            'product_id' => $product->id,
            'seller_id' => $petani->id,
            'buyer_id' => $gudang->id,
            'initial_price' => 70000,
            'offered_price' => 65000,
            'quantity' => 80,
            'status' => 'accepted',
            'last_offered_by' => $gudang->id,
            'offered_at' => now(),
        ]);

        // Buat pesanan dari offer accepted
        $this->actingAs($gudang)->post("/offers/{$offer->id}/orders")->assertRedirect();

        $order = Order::firstOrFail();
        $transaction = Transaction::firstOrFail();
        $product->refresh();

        // Stok berkurang dari 100 -> 20
        $this->assertSame('20.00', $product->stock);
        // Snapshot harga & total terkunci
        $this->assertSame('65000.00', $order->agreed_price);
        $this->assertSame('5200000.00', $order->total_amount);
        $this->assertSame('65000.00', $transaction->agreed_price);

        // Jika harga produk diubah penjual setelah kesepakatan, harga order & transaksi tetap tidak berubah
        $product->update(['initial_price' => 95000]);
        $order->refresh();
        $transaction->refresh();
        $this->assertSame('65000.00', $order->agreed_price);
        $this->assertSame('65000.00', $transaction->agreed_price);

        // Penawaran lain yang melebihi sisa stok (20) ditolak
        $oversellOffer = Offer::create([
            'offer_code' => 'OFR-TEST-002',
            'product_id' => $product->id,
            'seller_id' => $petani->id,
            'buyer_id' => $gudang->id,
            'initial_price' => 95000,
            'offered_price' => 90000,
            'quantity' => 50,
            'status' => 'accepted',
            'last_offered_by' => $gudang->id,
            'offered_at' => now(),
        ]);

        $this->actingAs($gudang)
            ->post("/offers/{$oversellOffer->id}/orders")
            ->assertSessionHasErrors('stock');
    }
}
