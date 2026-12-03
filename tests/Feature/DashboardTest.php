<?php

namespace Tests\Feature;

use App\Enums\UserLevelEnum;
use App\Models\Role;
use App\Models\User;
use App\Models\UserStore;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\UserStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_is_sent_to_the_admin_dashboard(): void
    {
        $this->createRole('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.index'));

        $this->get(route('admin.index'))
            ->assertOk()
            ->assertSee('poly-admin-dashboard')
            ->assertSee('#b68b43');
    }

    public function test_super_admin_can_open_the_admin_dashboard(): void
    {
        $this->createRole('Super Admin');
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.index'));

        $this->get(route('admin.index'))
            ->assertOk()
            ->assertSee('poly-admin-dashboard');

        $this->assertSame(
            UserLevelEnum::ADMIN,
            $superAdmin->getUserRoleInstance(),
        );
    }

    public function test_regular_user_is_still_blocked_from_the_admin_dashboard(): void
    {
        $this->createRole('user');
        $user = User::factory()->create();
        $user->assignRole('user');

        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_admin_navigation_pages_share_the_brand_theme(): void
    {
        $this->createRole('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.user.index'))
            ->assertOk()
            ->assertSee('class="poly-admin ', false)
            ->assertSee('body.poly-admin .menu-item.active', false)
            ->assertSee('#1c3879', false)
            ->assertSee('#b68b43', false);
    }

    public function test_seeded_admin_can_sign_in_and_open_the_admin_dashboard(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);

        $this->post(route('login'), [
            'email' => 'admin@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs(User::where('email', 'admin@gmail.com')->firstOrFail());
        $this->get(route('dashboard'))->assertRedirect(route('admin.index'));
        $this->get(route('admin.index'))
            ->assertOk()
            ->assertSee('poly-admin-dashboard')
            ->assertSee('#b68b43');
    }

    public function test_buyer_is_sent_to_the_marketplace(): void
    {
        $this->createRole('user');
        $buyer = User::factory()->create();
        $buyer->assignRole('user');

        $this->actingAs($buyer)
            ->get(route('dashboard'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))->assertOk();
    }

    public function test_store_manager_is_sent_to_their_store_dashboard(): void
    {
        $this->createRole('toko');
        $owner = User::factory()->create();
        $owner->assignRole('toko');
        UserStore::create([
            'user_id' => $owner->id,
            'name' => 'Toko Uji',
            'status' => 'online',
        ]);

        $this->actingAs($owner)
            ->get(route('dashboard'))
            ->assertRedirect(route('store.dashboard'));

        $this->get(route('store.dashboard'))->assertOk()->assertSee('Toko Uji');
    }

    public function test_seeded_accounts_have_the_expected_roles_and_store_owner(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        Storage::fake('public');
        $legacyOwner = User::where('email', 'buyer@gmail.com')->firstOrFail();
        UserStore::create([
            'user_id' => $legacyOwner->id,
            'name' => 'Dummy Shop',
            'status' => 'online',
        ]);
        $this->seed(UserStoreSeeder::class);
        $this->seed(UserStoreSeeder::class);

        $this->assertSame(
            ['admin', 'toko', 'user'],
            Role::query()->orderBy('name')->pluck('name')->all(),
        );
        $this->assertDatabaseHas('users', ['email' => 'admin@gmail.com']);
        $this->assertTrue(User::where('email', 'admin@gmail.com')->firstOrFail()->hasRole('admin'));
        $this->assertTrue(User::where('email', 'buyer@gmail.com')->firstOrFail()->hasRole('user'));

        $shopOwner = User::where('email', 'shop1@gmail.com')->firstOrFail();
        $this->assertTrue($shopOwner->hasRole('toko'));
        $this->assertDatabaseHas('user_stores', [
            'user_id' => $shopOwner->id,
            'name' => 'Dummy Shop',
        ]);
        $this->assertSame(
            1,
            UserStore::query()->where('name', 'Dummy Shop')->count(),
        );
        $this->assertFalse($legacyOwner->store()->exists());
    }

    private function createRole(string $name): void
    {
        Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
    }
}
