<?php

namespace App\Modules\Orders;

use App\Modules\ModuleServiceProvider;

final class OrdersServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'orders';
    }
}
