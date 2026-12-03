<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Super Admin', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['name' => 'Pembeli PolyThrift', 'email' => 'buyer@gmail.com', 'role' => 'user'],
            ['name' => 'Toko Ajaib', 'email' => 'shop1@gmail.com', 'role' => 'toko'],
            ['name' => 'Ahmad Syauqi Ali Syahbana', 'email' => 'sauqi@gmail.com', 'role' => 'user'],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles($account['role']);
        }
    }
}