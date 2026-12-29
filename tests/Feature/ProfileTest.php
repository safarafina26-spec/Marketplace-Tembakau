<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_dashboard_and_update_profile(): void
    {
        $user = User::create([
            'name' => 'Petani Profil',
            'email' => 'profil@example.test',
            'phone' => '081233334444',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'can_sell' => true,
            'verification_status' => 'verified',
        ]);
        $user->profile()->create([
            'business_name' => 'Tani Lama',
            'kecamatan' => 'Kadur',
            'kabupaten' => 'Kabupaten Pamekasan',
            'address' => 'Alamat Lama',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard Petani');

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Petani Profil Baru',
                'business_name' => 'Kelompok Tani Baru',
                'email' => 'profil@example.test',
                'phone' => '081233334444',
                'whatsapp_number' => '081233334444',
                'kecamatan' => 'Pakong',
                'kabupaten' => 'Kabupaten Pamekasan',
                'address' => 'Alamat Baru Pamekasan',
                'business_description' => 'Tembakau kualitas super.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('user_profiles', [
            'user_id' => $user->id,
            'business_name' => 'Kelompok Tani Baru',
            'kecamatan' => 'Pakong',
        ]);
    }
}
