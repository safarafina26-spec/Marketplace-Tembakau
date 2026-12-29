<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $demoUsers = [
            [
                'name' => 'Administrator Tembakau Madura',
                'email' => 'admin@tembakaumadura.test',
                'phone' => '081234000001',
                'role' => User::ROLE_ADMIN,
                'can_sell' => false,
                'verification_status' => 'verified',
                'business_name' => 'Pengelola Platform TEMBAKAU MADURA',
                'kecamatan' => 'Pamekasan',
                'address' => 'Jl. Kabupaten No. 1, Pamekasan',
                'business_description' => 'Administrator resmi platform digital jual beli Tembakau Madura.',
            ],
            [
                'name' => 'H. Ahmad Busiri',
                'email' => 'petani@tembakaumadura.test',
                'phone' => '081234000002',
                'role' => User::ROLE_PETANI,
                'can_sell' => true,
                'verification_status' => 'verified',
                'business_name' => 'Kelompok Tani Sumber Makmur',
                'kecamatan' => 'Kadur',
                'address' => 'Desa Kertagena Tengah, Kec. Kadur, Pamekasan',
                'business_description' => 'Petani tembakau gunung dan tegal varietas Prancak 95 kualitas super.',
            ],
            [
                'name' => 'Moh. Syafi\'i',
                'email' => 'pengepul@tembakaumadura.test',
                'phone' => '081234000003',
                'role' => User::ROLE_PENGEPUL,
                'can_sell' => true,
                'verification_status' => 'verified',
                'business_name' => 'UD. Pengepul Jaya Madura',
                'kecamatan' => 'Pakong',
                'address' => 'Jl. Raya Pakong No. 18, Pamekasan',
                'business_description' => 'Pengepul hasil panen tembakau petani wilayah utara Pamekasan.',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'pedagang@tembakaumadura.test',
                'phone' => '081234000004',
                'role' => User::ROLE_PEDAGANG,
                'can_sell' => true,
                'verification_status' => 'verified',
                'business_name' => 'Toko Tembakau Harum Jaya',
                'kecamatan' => 'Pademawu',
                'address' => 'Pasar Kolpajung Blok B-12, Pamekasan',
                'business_description' => 'Pedagang grosir dan eceran tembakau rajangan khas Madura.',
            ],
            [
                'name' => 'PT. Gudang Tembakau Nusantara',
                'email' => 'gudang@tembakaumadura.test',
                'phone' => '081234000005',
                'role' => User::ROLE_GUDANG,
                'can_sell' => false,
                'verification_status' => 'verified',
                'business_name' => 'Gudang Induk Tembakau Pamekasan',
                'kecamatan' => 'Tlanakan',
                'address' => 'Jl. Raya Tlanakan KM 6, Pamekasan',
                'business_description' => 'Gudang penyerap tembakau kualitas Grade A dan Grade B skala besar.',
            ],
        ];

        foreach ($demoUsers as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('Madura#2026!'),
                    'role' => $data['role'],
                    'can_sell' => $data['can_sell'],
                    'verification_status' => $data['verification_status'],
                    'email_verified_at' => now(),
                ]
            );

            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $data['business_name'],
                    'whatsapp_number' => $data['phone'],
                    'kecamatan' => $data['kecamatan'],
                    'kabupaten' => 'Kabupaten Pamekasan',
                    'address' => $data['address'],
                    'business_description' => $data['business_description'],
                    'verified_at' => now(),
                ]
            );
        }
    }
}
