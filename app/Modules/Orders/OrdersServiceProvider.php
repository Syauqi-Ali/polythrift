<?php

namespace App\Modules\Orders;

use App\Modules\ModuleServiceProvider;
use App\Modules\Orders\Events\OrderCompleted;
use App\Modules\Orders\Listeners\ProcessRevenueSharing;
use Illuminate\Support\Facades\Event;

final class OrdersServiceProvider extends ModuleServiceProvider
{
    public function boot(): void
    {
        parent::boot();

        Event::listen(
            OrderCompleted::class,
            ProcessRevenueSharing::class,
        );
    }

    protected function moduleAlias(): string
    {
        return 'orders';
    }
}
