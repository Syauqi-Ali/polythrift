<?php

namespace App\Modules\Store;

use App\Modules\ModuleServiceProvider;

final class StoreServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'store';
    }
}
