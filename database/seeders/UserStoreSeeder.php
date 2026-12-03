<?php

namespace Database\Seeders;

use App\Models\UserStore;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserStoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::where('email', 'shop1@gmail.com')->firstOrFail();
        $logoPath = 'uploads/thumbnails/logo.jpg';
        $sourcePath = public_path('asset-thrift/brand/adidas.jpg');

        if (is_file($sourcePath)) {
            Storage::disk('public')->put($logoPath, file_get_contents($sourcePath));
        }

        $store = UserStore::withTrashed()
            ->where('name', 'Dummy Shop')
            ->first();

        $store ??= UserStore::withTrashed()->firstOrNew(['user_id' => $owner->id]);

        if ($store->trashed()) {
            $store->restore();
        }

        $store->user_id = $owner->id;
        $store->fill([
            'name' => 'Dummy Shop',
            'store_logo' => is_file($sourcePath) ? $logoPath : null,
            'nic_owner' => '0099887766',
            'address' => '123 Main St',
            'description' => 'This is store 1',
            'open' => '08:00:00',
            'close' => '20:00:00',
            'status' => 'online',
        ])->save();

        $store->products()
            ->where('user_id', '!=', $owner->id)
            ->update(['user_id' => $owner->id]);
    }
}