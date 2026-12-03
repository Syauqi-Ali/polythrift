<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            ProductCategorySeeder::class,
            BrandSeeder::class,
            EventSeeder::class,
            AboutSeeder::class,
            AdminFeeSeeder::class,
            BankSeeder::class,
            UserStoreSeeder::class,
            ProductSeeder::class,
            ProductGallerySeeder::class,
            ProductCategoryPivotSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call(DemoMarketplaceSeeder::class);
        }
    }
}
