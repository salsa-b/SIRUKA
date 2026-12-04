<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@siruka.test'],
            [
                'name' => 'Administrator SIRUKA',
                'nim_nip' => '198501012010011001',
                'no_hp' => '081234567890',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

 feat/master-rooms
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            RoomSeeder::class,
            RoomScheduleSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'peminjam@siruka.test'],
            [
                'name' => 'Budi Peminjam',
                'nim_nip' => '2317051001',
                'no_hp' => '082345678901',
                'role' => User::ROLE_PEMINJAM,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
 main
    }
}