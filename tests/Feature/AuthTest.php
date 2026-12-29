<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_role_and_phone(): void
    {
        $response = $this->post('/register', [
            'name' => 'Petani Uji',
            'business_name' => 'Tani Uji Pamekasan',
            'email' => 'petani.uji@example.test',
            'phone' => '081298765432',
            'role' => 'petani',
            'kecamatan' => 'Kadur',
            'address' => 'Desa Kadur, Pamekasan',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'petani.uji@example.test',
            'role' => 'petani',
            'verification_status' => 'pending',
        ]);
        $this->assertDatabaseHas('user_profiles', [
            'kecamatan' => 'Kadur',
        ]);
    }

    public function test_user_cannot_register_as_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Hacker Admin',
            'email' => 'hacker@example.test',
            'phone' => '081298765433',
            'role' => 'admin',
            'kecamatan' => 'Pamekasan',
            'address' => 'Jl. Test',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
    }

    public function test_role_middleware_blocks_non_admin_from_admin_dashboard(): void
    {
        $petani = User::create([
            'name' => 'Petani Biasa',
            'email' => 'biasa@example.test',
            'phone' => '081200001111',
            'password' => Hash::make('Secret1234'),
            'role' => 'petani',
            'verification_status' => 'verified',
        ]);

        $this->actingAs($petani)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin.test@example.test',
            'phone' => '081200002222',
            'password' => Hash::make('Secret1234'),
            'role' => 'admin',
            'verification_status' => 'verified',
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200);
    }
}
