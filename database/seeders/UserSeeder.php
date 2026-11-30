<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        User::factory()->withRole('admin')->create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
        ]);

        User::factory(1)->withRole('admin')->create();
        User::factory(10)->withRole('user')->create();

        User::factory()->withRole('user')->create([
            'name' => 'Toko Ajaib',
            'email' => 'shop1@gmail.com',
        ]);

        $teamAccount = [
            [
                'username' => 'Syauqi Ali',
                'name' => 'Ahmad Syauqi Ali Syahbana',
                'email' => 'sauqi@gmail.com'
            ]
        ];
        foreach ($teamAccount as $account) {
            User::factory()->withRole('user')->create($account);
        }
    }
}