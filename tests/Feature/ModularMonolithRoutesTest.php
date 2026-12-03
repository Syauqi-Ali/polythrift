<?php

namespace Tests\Feature;

use App\Http\Middleware\NotSellerMiddleware;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminAboutUsController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminBrandController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminEventController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminFeeController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminIncomeController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminProductCategoryController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminProductController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminStoreController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminTransactionController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminUserController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminWithdrawController;
use App\Modules\Catalog\Http\Controllers\LandingPageController;
use App\Modules\Orders\Http\Controllers\CheckoutController;
use App\Modules\Payments\Http\Controllers\CallbackController;
use App\Modules\Payments\Http\Controllers\TransactionController;
use App\Modules\Store\Http\Controllers\StoreProfileController;
use Tests\TestCase;

class ModularMonolithRoutesTest extends TestCase
{
    public function test_moved_domain_controllers_are_autoloadable(): void
    {
        foreach ([
            AdminAboutUsController::class,
            AdminBrandController::class,
            AdminController::class,
            AdminEventController::class,
            AdminFeeController::class,
            AdminIncomeController::class,
            AdminProductCategoryController::class,
            AdminProductController::class,
            AdminStoreController::class,
            AdminTransactionController::class,
            AdminUserController::class,
            AdminWithdrawController::class,
            LandingPageController::class,
            CheckoutController::class,
            TransactionController::class,
            CallbackController::class,
            StoreProfileController::class,
        ] as $controller) {
            $this->assertTrue(class_exists($controller), "Controller [{$controller}] could not be autoloaded.");
        }
    }

    public function test_module_routes_keep_their_existing_names_and_uris(): void
    {
        $routes = $this->app['router']->getRoutes();
        $expectedRoutes = [
            'admin.index' => 'admin',
            'searchProduct' => 'product',
            'user.checkout' => 'user/checkout',
            'user.checkout.process' => 'user/checkout/process',
            'user.transaction.store' => 'user/transaction/store',
            'user.transaction.show' => 'user/transaction/{reference}',
            'midtrans.notification' => 'midtrans/notification',
            'store' => 'stores',
        ];

        foreach ($expectedRoutes as $name => $uri) {
            $route = $routes->getByName($name);

            $this->assertNotNull($route, "Route [{$name}] is not registered.");
            $this->assertSame($uri, $route->uri());
            $this->assertContains('web', $route->middleware());
        }

        $this->assertNotNull($routes->getByName('store.profile'));
        $this->assertNotNull($routes->getByName('store.products'));
        $this->assertNotNull($routes->getByName('store.product.detail'));
    }

    public function test_module_routes_keep_their_controller_and_access_middleware(): void
    {
        $routes = $this->app['router']->getRoutes();

        $this->assertSame(
            AdminController::class,
            $routes->getByName('admin.index')?->getControllerClass(),
        );
        $this->assertSame(
            LandingPageController::class,
            $routes->getByName('searchProduct')?->getControllerClass(),
        );
        $this->assertSame(
            CheckoutController::class,
            $routes->getByName('user.checkout')?->getControllerClass(),
        );
        $this->assertSame(
            TransactionController::class,
            $routes->getByName('user.transaction.store')?->getControllerClass(),
        );
        $this->assertSame(
            CallbackController::class,
            $routes->getByName('midtrans.notification')?->getControllerClass(),
        );
        $this->assertSame(
            StoreProfileController::class,
            $routes->getByName('store.profile')?->getControllerClass(),
        );

        foreach (['admin.index', 'user.checkout', 'user.transaction.store'] as $name) {
            $route = $routes->getByName($name);
            $this->assertNotNull($route);
            $this->assertContains('auth', $route->middleware());
        }

        $adminRoute = $routes->getByName('admin.index');
        $this->assertNotNull($adminRoute);
        $this->assertContains('role:admin|Super Admin', $adminRoute->middleware());

        $userRoute = $routes->getByName('user.checkout');
        $this->assertNotNull($userRoute);
        $this->assertContains('role:user', $userRoute->middleware());
        $this->assertContains(NotSellerMiddleware::class, $userRoute->middleware());
    }
}
