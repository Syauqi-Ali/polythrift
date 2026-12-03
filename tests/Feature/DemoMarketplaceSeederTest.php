<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Role;
use App\Models\TransactionOrder;
use App\Models\User;
use App\Models\UserStore;
use Database\Seeders\DemoMarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoMarketplaceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_marketplace_seed_is_complete_and_idempotent(): void
    {
        $this->seed(DemoMarketplaceSeeder::class);

        $this->assertSame(3, UserStore::query()->count());
        $this->assertSame(12, Product::query()->where('title', 'like', 'Demo -%')->count());
        $this->assertSame(12, TransactionOrder::query()->where('reference_id', 'like', 'DEMO-POLY-%')->count());
        $this->assertDatabaseHas('transaction_orders', [
            'reference_id' => 'DEMO-POLY-007',
            'status' => 'UNPAID',
        ]);
        $this->assertDatabaseHas('transaction_orders', [
            'reference_id' => 'DEMO-POLY-001',
            'status' => 'PAID',
            'delivery_status' => 'selesai',
        ]);
        $this->assertSame(4, Product::query()->where('title', 'like', 'Demo -%')->where('status', 'sold')->count());

        $this->seed(DemoMarketplaceSeeder::class);

        $this->assertSame(3, UserStore::query()->count());
        $this->assertSame(12, Product::query()->where('title', 'like', 'Demo -%')->count());
        $this->assertSame(12, TransactionOrder::query()->where('reference_id', 'like', 'DEMO-POLY-%')->count());
        $this->assertDatabaseCount('orders', 12);

        $storeOwner = User::query()->where('email', 'shop1@gmail.com')->firstOrFail();
        $this->actingAs($storeOwner)
            ->get(route('store.dashboard'))
            ->assertOk()
            ->assertSee('Dummy Shop')
            ->assertSee('Rp186.000')
            ->assertSee('Pesanan baru')
            ->assertSee('DEMO-POLY-001')
            ->assertSee('Pembeli PolyThrift')
            ->assertDontSee('Belum ada transaksi untuk toko ini.');

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Ringkasan platform')
            ->assertSee('Transaksi dibayar')
            ->assertSee('Rp1.213.000')
            ->assertSee('Rp4.000')
            ->assertSee('DEMO-POLY-001')
            ->assertSee('Pembeli PolyThrift')
            ->assertSee('Lihat riwayat');

        $this->get(route('admin.transaction.index'))
            ->assertOk()
            ->assertSee('DEMO-POLY-001')
            ->assertSee('Dummy Shop')
            ->assertSee('Nadia Putri');
    }
}
