<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SEED ADMIN
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'address' => 'Jl. Besimahan no5, Kalimade, Kesesi, Pekalongan',
            'whatsapp' => '6287828713886',
            'otp_whatsapp' => '123456',
            'whatsapp_verified_at' => now()
        ]);

        $admin->assignRole('admin');

        // SEED ORGANISASI
        $organization = User::create([
            'name' => 'HIMATIF',
            'email' => 'himatif.itsnu@gmail.com',
            'password' => Hash::make('12345678'),
            'address' => 'Pekalongan',
            'whatsapp' => '6287828713886',
            'otp_whatsapp' => '123456',
            'whatsapp_verified_at' => now()
        ]);

        $organization->assignRole('organization'); // SPATIE ROLE PERMISSION

        $organization->organization()->create([
            'admin_id' => $organization->id,
            'user_id' => $organization->id,
            'status' => 'active'
        ]); // MEMBUAT ORGANISASI, DAN MENDAFTARKAN ADMIN ORGANISASI

        // SEED USER BIASA
        $user = User::create([
            'name' => 'GHUFRON',
            'email' => 'ghufron@gmail.com',
            'password' => Hash::make('12345678'),
            'address' => 'Pekalongan',
            'whatsapp' => '6287828713886',
            'otp_whatsapp' => '123456',
            'whatsapp_verified_at' => now()
        ]);

        $user->assignRole('user'); // SPATIE ROLE PERMISSION
    }
}
