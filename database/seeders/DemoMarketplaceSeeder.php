<?php

namespace Database\Seeders;

use App\Models\AdminFee;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\TransactionOrder;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserStore;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoMarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'toko', 'guard_name' => 'web']);

        $sellers = [
            'main' => $this->makeUser('shop1@gmail.com', 'Toko Ajaib', 'toko'),
            'secondhand' => $this->makeUser('demo.seller1@polythrift.test', 'Pemilik Secondhand Corner', 'toko'),
            'retro' => $this->makeUser('demo.seller2@polythrift.test', 'Pemilik Retro Rewear', 'toko'),
        ];

        $stores = [];
        foreach ([
            'main' => ['name' => 'Dummy Shop', 'description' => 'Toko demo untuk menguji katalog dan pesanan.'],
            'secondhand' => ['name' => 'Secondhand Corner', 'description' => 'Pilihan pakaian preloved pilihan.'],
            'retro' => ['name' => 'Retro Rewear', 'description' => 'Koleksi thrift kasual dan vintage.'],
        ] as $key => $details) {
            $store = UserStore::withTrashed()->firstOrNew(['user_id' => $sellers[$key]->id]);
            if ($store->trashed()) {
                $store->restore();
            }

            $store->fill([
                'name' => $details['name'],
                'address' => 'Jl. Demo No. '.($key === 'main' ? '1' : ($key === 'secondhand' ? '2' : '3')).', Bandung',
                'description' => $details['description'],
                'open' => '08:00:00',
                'close' => '20:00:00',
                'status' => $key === 'retro' ? 'offline' : 'online',
                'verified_at' => now(),
            ])->save();

            $stores[$key] = $store;
        }

        $buyers = [
            $this->makeUser('buyer@gmail.com', 'Pembeli PolyThrift', 'user'),
            $this->makeUser('demo.buyer1@polythrift.test', 'Nadia Putri', 'user'),
            $this->makeUser('demo.buyer2@polythrift.test', 'Rizky Pratama', 'user'),
            $this->makeUser('demo.buyer3@polythrift.test', 'Siti Rahma', 'user'),
            $this->makeUser('demo.buyer4@polythrift.test', 'Bima Saputra', 'user'),
            $this->makeUser('demo.buyer5@polythrift.test', 'Alya Maharani', 'user'),
        ];

        $addresses = [];
        foreach ($buyers as $index => $buyer) {
            $addressText = 'Alamat demo '.($index + 1).', Kota Bandung, Jawa Barat';
            $address = UserAddress::withTrashed()->firstOrNew([
                'user_id' => $buyer->id,
                'address' => $addressText,
            ]);
            if ($address->trashed()) {
                $address->restore();
            }
            $address->status = true;
            $address->save();
            $addresses[$index] = $address;
        }

        $brand = Brand::query()->first();
        if (! $brand) {
            $brand = Brand::create([
                'title' => 'Demo Brand',
                'logo' => $this->copyPublicAsset(
                    'asset-thrift/brand/adidas.jpg',
                    'uploads/thumbnails/demo-brand.jpg',
                ),
            ]);
        }

        $topCategory = $this->makeCategory('Atasan Demo', 'atasan', 'hoodie.png');
        $bottomCategory = $this->makeCategory('Bawahan Demo', 'bawahan', 'shortpants.png');
        $thumbnail = Product::query()->whereNotNull('thumbnail')->value('thumbnail')
            ?? $this->copyPublicAsset(
                'asset-thrift/produk/produk1/Snapinsta.app_450212961_17939780780837964_5290913863703747422_n_1080.jpg',
                'uploads/thumbnails/demo-product.jpg',
            );

        $productData = [
            ['main', 'Demo - Jaket Varsity', 185000, 'atasan', 'Hitam'],
            ['secondhand', 'Demo - Sweatshirt Vintage', 145000, 'atasan', 'Abu-abu'],
            ['retro', 'Demo - Denim Klasik', 165000, 'bawahan', 'Biru'],
            ['secondhand', 'Demo - Jaket Track', 210000, 'atasan', 'Navy'],
            ['main', 'Demo - Kaos Graphic', 85000, 'atasan', 'Putih'],
            ['main', 'Demo - Windbreaker', 195000, 'atasan', 'Hijau'],
            ['main', 'Demo - Celana Cargo', 175000, 'bawahan', 'Cokelat'],
            ['retro', 'Demo - Celana Chino', 155000, 'bawahan', 'Khaki'],
            ['main', 'Demo - Hoodie Basic', 160000, 'atasan', 'Marun'],
            ['secondhand', 'Demo - Sweater Rajut', 180000, 'atasan', 'Krem'],
            ['retro', 'Demo - Kemeja Flanel', 125000, 'atasan', 'Merah'],
            ['secondhand', 'Demo - Celana Pendek', 95000, 'bawahan', 'Hitam'],
        ];

        $products = [];
        foreach ($productData as $index => [$storeKey, $title, $price, $type, $color]) {
            $product = Product::updateOrCreate(
                ['store_id' => $stores[$storeKey]->id, 'title' => $title],
                [
                    'user_id' => $sellers[$storeKey]->id,
                    'brand_id' => $brand->id,
                    'description' => 'Produk dummy PolyThrift untuk pengujian katalog dan transaksi.',
                    'thumbnail' => $thumbnail,
                    'size' => ['M', 'L', 'XL'][$index % 3],
                    'color' => $color,
                    'price' => $price,
                    'status' => 'active',
                ],
            );
            $product->categories()->syncWithoutDetaching([
                ($type === 'atasan' ? $topCategory : $bottomCategory)->id,
            ]);
            Product::query()
                ->where('title', $title)
                ->where('id', '!=', $product->id)
                ->update(['status' => 'inactive']);
            $products[$index + 1] = $product;
        }

        $transactions = [
            [1, 0, 'PAID', 'selesai', 0, 'QRIS'],
            [2, 1, 'PAID', 'selesai', 2, 'Transfer Bank'],
            [3, 2, 'PAID', 'diterima', 1, 'Virtual Account'],
            [4, 1, 'PAID', 'diantar', 3, 'QRIS'],
            [5, 0, 'PAID', 'dikemas', 6, 'Transfer Bank'],
            [6, 5, 'PAID', 'selesaikan pesanan', 0, 'QRIS'],
            [7, 0, 'UNPAID', 'selesaikan pesanan', 1, 'Virtual Account'],
            [8, 1, 'EXPIRED', 'selesaikan pesanan', 10, 'Virtual Account'],
            [9, 2, 'REFUND', 'diterima', 12, 'Transfer Bank'],
            [10, 3, 'FAILED', 'selesaikan pesanan', 18, 'QRIS'],
            [11, 4, 'PAID', 'selesai', 25, 'QRIS'],
            [12, 5, 'PAID', 'selesai', 45, 'Transfer Bank'],
        ];
        $adminFee = (int) (AdminFee::query()->value('biaya_admin') ?? 1000);

        foreach ($transactions as [$number, $buyerIndex, $status, $deliveryStatus, $ageInDays, $paymentMethod]) {
            $product = $products[$number];
            $createdAt = Carbon::now()->subDays($ageInDays);
            $reference = sprintf('DEMO-POLY-%03d', $number);
            $productTotal = (int) $product->price;
            $transaction = TransactionOrder::updateOrCreate(
                ['reference_id' => $reference],
                [
                    'user_id' => $buyers[$buyerIndex]->id,
                    'user_address_id' => $addresses[$buyerIndex]->id,
                    'total' => $productTotal + $adminFee,
                    'transaction_id' => $reference,
                    'expired_at' => in_array($status, ['UNPAID', 'EXPIRED'], true)
                        ? $createdAt->copy()->addDay()
                        : null,
                    'paid_at' => in_array($status, ['PAID', 'REFUND'], true) ? $createdAt : null,
                    'delivery_status' => $deliveryStatus,
                    'status' => $status,
                    'payment_method' => $paymentMethod,
                    'total_harga' => (string) $productTotal,
                    'biaya_admin' => (string) $adminFee,
                    'biaya_transaction' => '0',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ],
            );

            Order::query()
                ->where('transaction_order_id', $transaction->id)
                ->where('product_id', '!=', $product->id)
                ->delete();

            Order::updateOrCreate(
                ['transaction_order_id' => $transaction->id, 'product_id' => $product->id],
                ['created_at' => $createdAt, 'updated_at' => $createdAt],
            );

            $product->update([
                'status' => $status === 'PAID' && $deliveryStatus === 'selesai' ? 'sold' : 'active',
            ]);
        }
    }

    private function makeUser(string $email, string $name, string $role): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password'),
                'phone' => '081200000000',
                'email_verified_at' => now(),
            ],
        );
        $user->syncRoles($role);

        return $user;
    }

    private function makeCategory(string $title, string $type, string $icon): ProductCategory
    {
        $category = ProductCategory::firstOrNew(['title' => $title]);
        if (! $category->exists) {
            $category->fill([
                'icon' => $this->copyPublicAsset(
                    "asset-thrift/kategori/{$icon}",
                    "uploads/thumbnails/{$icon}",
                ),
                'type' => $type,
            ])->save();
        }

        return $category;
    }

    private function copyPublicAsset(string $source, string $destination): string
    {
        $sourcePath = public_path($source);
        if (! is_file($sourcePath)) {
            throw new RuntimeException("Demo seeder asset not found: {$sourcePath}");
        }

        $contents = file_get_contents($sourcePath);
        if ($contents === false || ! Storage::disk('public')->put($destination, $contents)) {
            throw new RuntimeException("Unable to copy demo seeder asset: {$sourcePath}");
        }

        return $destination;
    }
}
